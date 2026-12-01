<?php

namespace App\Console\Commands;

use App\Models\Academic\CourseSession;
use App\Services\NotificationService;
use App\Support\AttendanceWindow;
use App\Support\BranchContext;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AttendanceReminders extends Command
{
    protected $signature = 'attendance:reminders';

    protected $description = 'Remind teachers and student care to take attendance, and alert admins when it is late or missed';

    private const REMINDER_MARKS = [0, 10, 20];

    private const ADMIN_MARKS = [20, 30];

    public function handle(): int
    {
        $now = now();

        $sessions = CourseSession::with([
                'courseInstance.courseTemplate',
                'courseInstance.teacher.employee',
            ])
            ->whereDate('session_date', $now->toDateString())
            ->where('status', 'Scheduled')
            ->where('start_time', '<=', $now->format('H:i:s'))
            ->where('start_time', '>=', $now->copy()->subHours(3)->isSameDay($now) ? $now->copy()->subHours(3)->format('H:i:s') : '00:00:00')
            ->whereHas('courseInstance', fn($q) => $q->withoutGlobalScopes()
                ->whereIn('status', ['Active', 'Upcoming'])
                ->whereNotExists(fn($b) => $b->selectRaw('1')->from('branch')
                    ->whereColumn('branch.branch_id', 'course_instance.branch_id')
                    ->where('branch.is_active', false)))
            ->whereDoesntHave('attendances')
            ->get();

        $sent = 0;

        foreach ($sessions as $session) {
            $instance = $session->courseInstance;
            if (!$instance) {
                continue;
            }

            $hasStudents = DB::table('enrollment')
                ->where('course_instance_id', $instance->course_instance_id)
                ->whereIn('status', ['Active', 'Restricted'])
                ->exists();
            if (!$hasStudents) {
                continue;
            }

            $teacher = $session->teacher_id && (int) $session->teacher_id !== (int) $instance->teacher_id
                ? \App\Models\HR\Teacher::with('employee')->find($session->teacher_id)
                : $instance->teacher;

            $start     = AttendanceWindow::start($session);
            $since     = (int) floor($start->diffInSeconds($now) / 60);
            $deadline  = AttendanceWindow::deadline($session);
            $isPrivate = $instance->type === 'Private';
            $course    = trim(($instance->courseTemplate?->name ?? 'Course') . ' #' . $instance->course_instance_id);
            $startLbl  = $start->format('g:i A');
            $closeLbl  = $deadline->format('g:i A');

            $mark = $this->latestMark(self::REMINDER_MARKS, $since);
            if ($mark !== null && $since < AttendanceWindow::MINUTES) {
                $left = AttendanceWindow::MINUTES - $mark;
                [$title, $message, $priority] = match ($mark) {
                    0  => ["Don't forget to take attendance", "{$course} started at {$startLbl}. Attendance closes at {$closeLbl}.", 'normal'],
                    10 => ['Reminder: take attendance', "{$course} — {$left} minutes left to take attendance (closes at {$closeLbl}).", 'normal'],
                    default => ["Last alert — {$left} minutes left", "Attendance for {$course} closes at {$closeLbl}. Take it now.", 'high'],
                };

                $recipients = $isPrivate
                    ? $this->studentCareFor($instance->branch_id)
                    : array_filter([$teacher?->employee_id]);

                foreach ($recipients as $employeeId) {
                    $sent += $this->sendOnce((int) $employeeId, "attendance_reminder_{$mark}", $session->course_session_id, $title, $message, $priority);
                }
            }

            $adminMark = $this->latestMark(self::ADMIN_MARKS, $since);
            if ($adminMark !== null) {
                $who = $isPrivate ? 'Student Care' : ($teacher?->employee?->full_name ?? 'The teacher');
                [$title, $message, $priority] = $adminMark >= AttendanceWindow::MINUTES
                    ? ['Attendance window closed — not taken', "{$course} ({$startLbl}) — {$who} didn't take attendance. Take action.", 'high']
                    : ['Attendance not taken yet', "{$course} ({$startLbl}) — {$since} min since start and {$who} hasn't taken attendance.", 'normal'];

                foreach ($this->adminsFor($instance->branch_id) as $employeeId) {
                    $sent += $this->sendOnce((int) $employeeId, "attendance_alert_{$adminMark}", $session->course_session_id, $title, $message, $priority);
                }
            }
        }

        $this->info("Attendance notifications sent: {$sent}");

        return self::SUCCESS;
    }

    private function latestMark(array $marks, int $since): ?int
    {
        $due = array_filter($marks, fn($m) => $since >= $m);
        return $due ? max($due) : null;
    }

    private function sendOnce(int $employeeId, string $type, int $sessionId, string $title, string $message, string $priority): int
    {
        $exists = DB::table('user_notification')
            ->where('employee_id', $employeeId)
            ->where('related_entity_type', $type)
            ->where('related_entity_id', $sessionId)
            ->exists();

        if ($exists) {
            return 0;
        }

        NotificationService::send($employeeId, $title, $message, $type, $sessionId, [], $priority);

        return 1;
    }

    private function studentCareFor(?int $branchId): array
    {
        return DB::table('employee')
            ->join('users', 'users.id', '=', 'employee.user_id')
            ->join('role', 'role.role_id', '=', 'users.role_id')
            ->where('role.role_name', 'Student Care')
            ->where('users.is_active', true)
            ->when($branchId, fn($q) => $q->where('employee.branch_id', $branchId))
            ->pluck('employee.employee_id')
            ->all();
    }

    private function adminsFor(?int $branchId): array
    {
        $ids = BranchContext::adminEmployeeIdsForBranch($branchId);

        $global = DB::table('employee')
            ->join('users', 'users.id', '=', 'employee.user_id')
            ->join('role', 'role.role_id', '=', 'users.role_id')
            ->where('role.role_name', 'Admin')
            ->where('users.is_active', true)
            ->whereNull('employee.branch_id')
            ->pluck('employee.employee_id')
            ->all();

        return array_values(array_unique(array_merge($ids, $global)));
    }
}
