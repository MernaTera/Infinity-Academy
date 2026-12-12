<?php

namespace App\Http\Controllers;

use App\Models\Academic\CourseSession;
use App\Models\Attendance\Attendance;
use App\Models\HR\Employee;
use App\Services\AttendanceService;
use App\Support\AttendanceWindow;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public const PRIVATE_FREE_ABSENCES = 2;

    public const GROUP_ABSENCE_LIMIT = 3;

    public function show($sessionId)
    {
        return view('student-care.attendance.index', $this->sheet($sessionId, 'sc'));
    }

    public function adminShow($sessionId)
    {
        return view('student-care.attendance.index', $this->sheet($sessionId, 'admin'));
    }

    public function store(Request $request, $sessionId)
    {
        $session = CourseSession::with('courseInstance')->findOrFail($sessionId);

        if ($session->courseInstance?->type !== 'Private') {
            return back()->with('error', 'Group attendance is taken by the teacher.');
        }

        if (!AttendanceWindow::canStudentCareRecord($session)) {
            return back()->with('error', 'You can take attendance once the session has started.');
        }

        return $this->saveSheet($request, $session);
    }

    public function adminStore(Request $request, $sessionId)
    {
        $session = CourseSession::with('courseInstance')->findOrFail($sessionId);

        if (!AttendanceWindow::canStudentCareRecord($session)) {
            return back()->with('error', 'You can take attendance once the session has started.');
        }

        return $this->saveSheet($request, $session);
    }

    private function saveSheet(Request $request, CourseSession $session)
    {
        $request->validate([
            'attendance'   => 'nullable|array',
            'attendance.*' => 'nullable|in:' . implode(',', AttendanceService::STATUSES),
        ]);

        $employeeId = Employee::where('user_id', auth()->id())->value('employee_id');

        AttendanceService::save($session, (array) $request->input('attendance', []), $employeeId, $employeeId, true);

        return back()->with('success', 'Attendance saved successfully.');
    }

    private function sheet($sessionId, string $mode): array
    {
        $session = CourseSession::with([
            'courseInstance.courseTemplate',
            'courseInstance.level',
            'courseInstance.sublevel',
            'courseInstance.teacher.employee',
            'courseInstance.enrollments.student.phones',
            'courseInstance.enrollments.attendances',
        ])->findOrFail($sessionId);

        $sessionDate = Carbon::parse($session->session_date);
        $isToday     = $sessionDate->isToday();

        $nowTime   = now()->format('H:i');
        $startTime = Carbon::parse($session->start_time)->format('H:i');
        $endTime   = Carbon::parse($session->end_time)->format('H:i');

        $isOpen      = $isToday
                    && $nowTime >= $startTime
                    && $nowTime <= $endTime
                    && $session->status !== 'Cancelled';

        $isCompleted = $session->status === 'Completed';
        $isPast      = !$isToday && $sessionDate->isPast();
        $isFuture    = $sessionDate->isFuture();

        $finishedIds = AttendanceService::finishedEnrollmentIds($session);
        $sheetEnrollments = $session->courseInstance->enrollments;
        $extraIds = array_diff($finishedIds, $sheetEnrollments->pluck('enrollment_id')->all());
        if ($extraIds) {
            $sheetEnrollments = $sheetEnrollments->concat(
                \App\Models\Enrollment\Enrollment::with(['student.phones', 'attendances'])->whereIn('enrollment_id', $extraIds)->get()
            )->values();
        }

        $existingAttendance = [];
        foreach ($sheetEnrollments as $enrollment) {
            $att = $enrollment->attendances
                ->where('course_session_id', $session->course_session_id)
                ->first();
            $existingAttendance[$enrollment->enrollment_id] = $att?->status;
        }

        $isPrivate    = $session->courseInstance->type === 'Private';
        $isAdmin      = $mode === 'admin';
        $canRecord    = ($isAdmin || $isPrivate) && AttendanceWindow::canStudentCareRecord($session);
        $allowExcused = $isPrivate;

        $editableIds = [];
        $priorAbsences = [];
        $finishedNotes = [];
        foreach ($sheetEnrollments as $enrollment) {
            $id = $enrollment->enrollment_id;
            $priorAbsences[$id] = $enrollment->attendances
                ->where('status', 'Absent')
                ->where('course_session_id', '!=', $session->course_session_id)
                ->count();

            $isFinished = in_array((int) $id, array_map('intval', $finishedIds), true)
                && !((int) $enrollment->course_instance_id === (int) $session->course_instance_id
                    && in_array($enrollment->status, ['Active', 'Restricted', 'Cancelled'], true));

            if ($isFinished) {
                $finishedNotes[$id] = (int) $enrollment->course_instance_id === (int) $session->course_instance_id
                    ? 'Course finished'
                    : ($enrollment->status === 'Waiting' ? 'Moved to the waiting list' : 'Moved to another course');
                if ($canRecord) {
                    $editableIds[] = $id;
                }
            } elseif ($enrollment->status === 'Active') {
                $editableIds[] = $id;
            } elseif ($isAdmin && $enrollment->status === 'Cancelled'
                && ($existingAttendance[$id] ?? null) === 'Absent'
                && AttendanceService::canRestoreCancelled($enrollment)) {
                $editableIds[] = $id;
            }
        }
        $freeAbsences = $isPrivate ? self::PRIVATE_FREE_ABSENCES : self::GROUP_ABSENCE_LIMIT;

        $teacherLate = !$isPrivate
            && $session->status !== 'Cancelled'
            && empty(array_filter($existingAttendance))
            && now()->gte(AttendanceWindow::start($session)->addMinutes(AttendanceWindow::ALERT_AFTER_MINUTES));

        $layout     = $isAdmin ? 'admin.layouts.app' : 'student-care.layouts.app';
        $eyebrow    = $isAdmin ? 'Admin — Attendance' : 'Student Care — Attendance';
        $backUrl    = $isAdmin
            ? route('admin.course-instances.show', $session->courseInstance->course_instance_id)
            : route('student-care.instances.show', $session->courseInstance->course_instance_id);
        $formAction = $isAdmin
            ? route('admin.attendance.store', $session->course_session_id)
            : route('student-care.attendance.store', $session->course_session_id);

        return compact(
            'session', 'isOpen', 'isCompleted', 'isPast', 'isFuture', 'existingAttendance',
            'isPrivate', 'isAdmin', 'canRecord', 'allowExcused', 'editableIds', 'priorAbsences',
            'freeAbsences', 'teacherLate', 'layout', 'eyebrow', 'backUrl', 'formAction', 'sheetEnrollments', 'finishedNotes'
        );
    }

    public function liveStatus(Request $request)
    {
        $ids = collect(explode(',', (string) $request->query('ids')))
            ->map(fn($v) => (int) $v)->filter()->take(300)->values();

        if ($ids->isEmpty()) {
            return response()->json([]);
        }

        $taken = Attendance::whereIn('course_session_id', $ids)
            ->distinct()->pluck('course_session_id')->all();

        return response()->json(array_values(array_map('intval', $taken)));
    }
}
