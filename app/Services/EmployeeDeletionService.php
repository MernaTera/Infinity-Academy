<?php

namespace App\Services;

use App\Models\Academic\CourseInstance;
use App\Models\Academic\CourseSession;
use App\Models\Enrollment\Enrollment;
use App\Models\HR\Employee;
use App\Models\HR\Teacher;
use App\Models\Leads\Lead;
use App\Support\RevenueCredit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EmployeeDeletionService
{
    private const LIVE_ENROLLMENT = ['Active', 'Restricted', 'Waiting'];
    private const OPEN_COURSE     = ['Active', 'Upcoming', 'Pending_Approval'];

    public function impact(Employee $employee, ?int $actorUserId = null): array
    {
        $employee->loadMissing(['user.role', 'branch']);
        $role       = $employee->user?->role?->role_name;
        $branchName = $employee->branch?->name ?? 'this branch';
        $blockers   = [];
        $notes      = [];

        if ($employee->status === 'Deleted') {
            $blockers[] = ['text' => 'This employee was already deleted.', 'items' => []];
            return $this->result($employee, $role, $blockers, $notes);
        }

        if ($actorUserId && (int) $employee->user_id === (int) $actorUserId) {
            $blockers[] = ['text' => "You can't delete your own account.", 'items' => []];
        }

        if ($role === 'Admin' && $employee->status === 'Active') {
            $otherAdmins = Employee::withoutGlobalScopes()
                ->where('branch_id', $employee->branch_id)
                ->where('status', 'Active')
                ->where('employee_id', '!=', $employee->employee_id)
                ->whereHas('user.role', fn($q) => $q->where('role_name', 'Admin'))
                ->exists();
            if (!$otherAdmins) {
                $blockers[] = ['text' => "{$employee->full_name} is the only active admin of {$branchName}. Add another admin to this branch first.", 'items' => []];
            }
        }

        $teacher = Teacher::where('employee_id', $employee->employee_id)->first();
        if ($teacher) {
            $this->teacherImpact($teacher, $blockers, $notes);
        }

        if (in_array($role, ['Customer Service', 'CS Leader'], true)) {
            $this->csImpact($employee, $branchName, $notes);
        }

        if ($role === 'Student Care' && $employee->status === 'Active' && !$this->hasOtherActive($employee, ['Student Care'])) {
            $notes[] = ['text' => "This is the only active Student Care in {$branchName}. Private attendance and Student Care reminders will go to the admins only until a new one is added.", 'items' => []];
        }

        $email = $employee->user?->email;
        $notes[] = ['text' => 'Everything already done stays in the history under this name (registrations, payments, revenue, attendance, reports and logs). The account will not be able to log in'
            . ($email ? " and the email {$email} can be used again for a new employee." : '.'), 'items' => []];

        return $this->result($employee, $role, $blockers, $notes);
    }

    public function archive(Employee $employee, ?int $actorUserId = null): void
    {
        $impact = $this->impact($employee, $actorUserId);
        if (!$impact['can_delete']) {
            throw new \RuntimeException($impact['blockers'][0]['text']);
        }

        DB::transaction(function () use ($employee) {
            $leadService = app(LeadService::class);
            $openLeads = Lead::withoutGlobalScopes()
                ->where('owner_cs_id', $employee->employee_id)
                ->whereNotIn('status', ['Registered', 'Archived'])
                ->get();
            foreach ($openLeads as $lead) {
                $lead->timestamps = false;
                $lead->update(['owner_cs_id' => null]);
                $leadService->logHistory($lead, $lead->status, $lead->status, "Lead set public ({$employee->full_name} was deleted)");
            }

            Teacher::where('employee_id', $employee->employee_id)->update(['is_active' => false]);

            AuditService::updated('employee', $employee->employee_id, 'status', $employee->status, 'Deleted');
            $employee->update(['status' => 'Deleted']);

            $user = $employee->user;
            if ($user) {
                $oldEmail = $user->email;
                $user->forceFill([
                    'email'          => 'deleted-' . $user->id . '-' . Str::lower(Str::random(6)) . '@archived.invalid',
                    'password'       => Hash::make(Str::random(40)),
                    'is_active'      => false,
                    'remember_token' => null,
                ])->save();
                AuditService::updated('users', $user->id, 'email', $oldEmail, $user->email);
                DB::table('sessions')->where('user_id', $user->id)->delete();
            }
        });
    }

    private function teacherImpact(Teacher $teacher, array &$blockers, array &$notes): void
    {
        $courses = CourseInstance::withoutGlobalScopes()
            ->with('courseTemplate')
            ->where('teacher_id', $teacher->teacher_id)
            ->whereIn('status', self::OPEN_COURSE)
            ->orderBy('start_date')
            ->get();

        if ($courses->isNotEmpty()) {
            $blockers[] = [
                'text'  => "This teacher still has {$courses->count()} active/upcoming " . Str::plural('course', $courses->count())
                    . '. Change the teacher of ' . ($courses->count() > 1 ? 'these courses' : 'this course') . ' first, then come back and delete.',
                'items' => $courses->map(fn($c) => [
                    'label' => ($c->courseTemplate?->name ?? 'Course') . ' #' . $c->course_instance_id
                        . ' · ' . str_replace('_', ' ', $c->status)
                        . ($c->start_date ? ' · starts ' . \Carbon\Carbon::parse($c->start_date)->format('d M Y') : ''),
                    'url'   => route('admin.course-instances.show', $c->course_instance_id),
                ])->values()->all(),
            ];
        }

        $substitute = CourseSession::withoutGlobalScopes()
            ->with('courseInstance.courseTemplate')
            ->where('teacher_id', $teacher->teacher_id)
            ->where('status', 'Scheduled')
            ->whereDate('session_date', '>=', today())
            ->whereHas('courseInstance', fn($q) => $q->withoutGlobalScopes()
                ->where('teacher_id', '!=', $teacher->teacher_id)
                ->whereIn('status', self::OPEN_COURSE))
            ->orderBy('session_date')
            ->get();

        if ($substitute->isNotEmpty()) {
            $blockers[] = [
                'text'  => "This teacher is the substitute in {$substitute->count()} upcoming " . Str::plural('session', $substitute->count())
                    . ' of other courses. Change the teacher of ' . ($substitute->count() > 1 ? 'these sessions' : 'this session') . ' first.',
                'items' => $substitute->map(fn($s) => [
                    'label' => \Carbon\Carbon::parse($s->session_date)->format('d M Y')
                        . ' · ' . ($s->courseInstance?->courseTemplate?->name ?? 'Course') . ' #' . $s->course_instance_id,
                    'url'   => route('admin.course-instances.show', $s->course_instance_id),
                ])->values()->all(),
            ];
        }

        $draftOrRejected = DB::table('report')
            ->where('teacher_id', $teacher->teacher_id)
            ->whereIn('status', ['Draft', 'Rejected'])
            ->pluck('enrollment_id');

        $notWritten = DB::table('enrollment')
            ->join('course_instance', 'course_instance.course_instance_id', '=', 'enrollment.course_instance_id')
            ->where('course_instance.teacher_id', $teacher->teacher_id)
            ->where('course_instance.status', 'Completed')
            ->whereDate('course_instance.end_date', '>=', today()->subDays(14))
            ->whereNotIn('enrollment.status', ['Cancelled', 'Postponed', 'Expired', 'Pending_Approval'])
            ->whereNotExists(fn($q) => $q->selectRaw('1')->from('report')->whereColumn('report.enrollment_id', 'enrollment.enrollment_id'))
            ->pluck('enrollment.enrollment_id');

        $pendingReports = $draftOrRejected->merge($notWritten)->unique()->count();
        if ($pendingReports > 0) {
            $notes[] = ['text' => "{$pendingReports} " . Str::plural('student', $pendingReports) . ' still ' . ($pendingReports > 1 ? 'need' : 'needs') . ' a report from this teacher (not written yet, draft or rejected). Nobody will be able to finish ' . ($pendingReports > 1 ? 'these reports' : 'this report') . ' after the delete.', 'items' => []];
        }
    }

    private function csImpact(Employee $employee, string $branchName, array &$notes): void
    {
        $calc = app(BalanceCalculator::class);
        $owing = Enrollment::withoutGlobalScopes()
            ->with(['financialTransactions', 'installmentSchedules'])
            ->where('created_by_cs_id', $employee->employee_id)
            ->whereIn('status', self::LIVE_ENROLLMENT)
            ->whereNotNull('final_price')
            ->get()
            ->map(fn($e) => max(0, (float) $calc->calculate($e)['remaining_balance']))
            ->filter(fn($remaining) => $remaining > 0);

        if ($owing->isNotEmpty()) {
            $otherCs = count(array_diff(RevenueCredit::activeCsIds($employee->branch_id), [$employee->employee_id]));
            $text = "{$owing->count()} " . Str::plural('student', $owing->count()) . " registered by {$employee->full_name} still "
                . ($owing->count() > 1 ? 'owe' : 'owes') . ' ' . number_format($owing->sum()) . ' LE in total. ';
            $text .= $otherCs > 0
                ? "Payments collected after the delete will be split equally between the {$otherCs} other active CS of {$branchName}."
                : "There is no other active CS in {$branchName} right now, so these payments will stay credited to {$employee->full_name} until another CS is active.";
            $notes[] = ['text' => $text, 'items' => []];
        }

        if ($employee->status === 'Active' && !$this->hasOtherActive($employee, ['Customer Service', 'CS Leader'])) {
            $notes[] = ['text' => "This is the only active CS in {$branchName}. Add a new CS so the branch can keep taking leads and registrations.", 'items' => []];
        }

        $leads = Lead::withoutGlobalScopes()
            ->where('owner_cs_id', $employee->employee_id)
            ->whereNotIn('status', ['Registered', 'Archived'])
            ->count();
        if ($leads > 0) {
            $notes[] = ['text' => "{$leads} open " . Str::plural('lead', $leads) . ' will become public so the other CS can take ' . ($leads > 1 ? 'them' : 'it') . '.', 'items' => []];
        }

        $pending = Enrollment::withoutGlobalScopes()
            ->where('created_by_cs_id', $employee->employee_id)
            ->where('status', 'Pending_Approval')
            ->count();
        if ($pending > 0) {
            $notes[] = ['text' => "{$pending} " . Str::plural('registration', $pending) . ' by this CS ' . ($pending > 1 ? 'are' : 'is') . ' still waiting for approval and will stay in the approvals list.', 'items' => []];
        }

        $requests = DB::table('installment_approval_log')
            ->where('request_by_cs_id', $employee->employee_id)
            ->where('status', 'Pending')
            ->count();
        if ($requests > 0) {
            $notes[] = ['text' => "{$requests} installment " . Str::plural('request', $requests) . ' by this CS ' . ($requests > 1 ? 'are' : 'is') . ' still pending and will stay in the requests list.', 'items' => []];
        }
    }

    private function hasOtherActive(Employee $employee, array $roles): bool
    {
        return Employee::withoutGlobalScopes()
            ->where('branch_id', $employee->branch_id)
            ->where('status', 'Active')
            ->where('employee_id', '!=', $employee->employee_id)
            ->whereHas('user.role', fn($q) => $q->whereIn('role_name', $roles))
            ->exists();
    }

    private function result(Employee $employee, ?string $role, array $blockers, array $notes): array
    {
        return [
            'employee_id' => $employee->employee_id,
            'name'        => $employee->full_name,
            'role'        => $role,
            'branch'      => $employee->branch?->name,
            'blockers'    => $blockers,
            'notes'       => $notes,
            'can_delete'  => empty($blockers),
        ];
    }
}
