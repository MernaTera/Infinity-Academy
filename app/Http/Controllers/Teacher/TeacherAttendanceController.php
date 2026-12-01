<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Academic\CourseSession;
use App\Models\Enrollment\Enrollment;
use App\Models\Attendance\Attendance;
use App\Models\HR\Teacher;
use App\Models\HR\Employee;
use App\Services\AuditService;
use App\Services\AttendanceService;
use App\Support\AttendanceWindow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TeacherAttendanceController extends Controller
{
    public function show($sessionId)
    {
        $employee = Employee::where('user_id', auth()->id())->first();
        $teacher  = Teacher::where('employee_id', $employee?->employee_id)->first();

        $session = CourseSession::with([
            'courseInstance.courseTemplate',
            'courseInstance.level',
            'courseInstance.enrollments.student.phones',
            'courseInstance.enrollments.attendances',
        ])->findOrFail($sessionId);

        if ((int) ($session->teacher_id ?? $session->courseInstance->teacher_id) !== (int) $teacher?->teacher_id) {
            abort(403);
        }

        $isPrivate = AttendanceWindow::isPrivate($session);
        $isOpen    = !$isPrivate && AttendanceWindow::isOpen($session);

        $isLocked = !$isOpen && (
            $isPrivate
            || $session->status === 'Completed'
            || now()->gt(AttendanceWindow::deadline($session))
        );

        $minutesLeft = 0;
        if ($isOpen) {
            $minutesLeft = max(0, (int) now()->diffInMinutes(AttendanceWindow::deadline($session), false));
        }

        $existingAttendance = Attendance::where('course_session_id', $sessionId)
            ->pluck('status', 'enrollment_id');

        $groupEnrollments = $session->courseInstance->enrollments
            ->where('enrollment_type', 'Group')
            ->whereIn('status', ['Active']);

        $priorAbsences = $groupEnrollments->isEmpty() ? collect() :
            Attendance::whereIn('enrollment_id', $groupEnrollments->pluck('enrollment_id'))
                ->where('status', 'Absent')
                ->where('course_session_id', '!=', $sessionId)
                ->selectRaw('enrollment_id, COUNT(*) as total')
                ->groupBy('enrollment_id')
                ->pluck('total', 'enrollment_id');

        $absenceLimit = \App\Services\PackageProgressionService::ABSENCE_LIMIT;

        $absenceRisk = $groupEnrollments
            ->filter(fn($e) => (int) ($priorAbsences[$e->enrollment_id] ?? 0) >= $absenceLimit - 1)
            ->mapWithKeys(fn($e) => [$e->enrollment_id => [
                'name'      => $e->student?->full_name ?? 'Student',
                'package'   => (bool) $e->package_id,
                'units'     => (int) ($e->package_units_remaining ?? 0),
            ]])
            ->all();

        return view('teacher.attendance', compact(
            'session', 'isOpen', 'isLocked', 'minutesLeft', 'existingAttendance', 'absenceRisk', 'isPrivate'
        ));
    }

    public function store(Request $request, $sessionId)
    {
        $employee = Employee::where('user_id', auth()->id())->first();
        $teacher  = Teacher::where('employee_id', $employee?->employee_id)->first();

        $session = CourseSession::with('courseInstance')->findOrFail($sessionId);

        if ((int) ($session->teacher_id ?? $session->courseInstance->teacher_id) !== (int) $teacher?->teacher_id) {
            abort(403);
        }

        if (AttendanceWindow::isPrivate($session)) {
            return back()->with('error', 'Attendance for private sessions is taken by Student Care.');
        }

        if (!AttendanceWindow::isOpen($session)) {
            return back()->with('error', 'Attendance window is closed. You have ' . AttendanceWindow::MINUTES . ' minutes from session start.');
        }

        AttendanceService::save($session, (array) $request->input('attendance', []), $teacher->employee_id, $employee?->employee_id);

        return back()->with('success', 'Attendance saved successfully.');
    }
}
