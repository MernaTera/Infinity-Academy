<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Reports\Report;
use App\Models\Reports\ReportScore;
use App\Models\Enrollment\Enrollment;
use App\Models\HR\Employee;
use App\Models\HR\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeacherReportController extends Controller
{
    const COMPONENTS = [
        ['name' => 'Mid Presentation',    'max' => 20],
        ['name' => 'Final Test',          'max' => 10],
        ['name' => 'Final Presentation',  'max' => 25],
        ['name' => 'Writing Task',        'max' => 10],
        ['name' => 'Overall Performance', 'max' => 15],
    ];

    private function reportableEnrollments(?int $teacherId)
    {
        return Enrollment::where('status', '!=', 'Cancelled')
            ->whereHas('courseInstance', fn($q) =>
                $q->where('teacher_id', $teacherId)
                  ->where('status', 'Completed')
            );
    }

    public static function maxTotal(): int
    {
        return (int) array_sum(array_column(self::COMPONENTS, 'max'));
    }

    private function scoresOutOfRange(Request $request): bool
    {
        foreach (self::COMPONENTS as $i => $comp) {
            $v = (float) ($request->scores[$i] ?? 0);
            if ($v < 0 || $v > $comp['max']) {
                return true;
            }
        }
        return false;
    }

    
    public function index()
    {
        $employee = \App\Models\HR\Employee::where('user_id', auth()->id())->first();
        $teacher  = \App\Models\HR\Teacher::where('employee_id', $employee?->employee_id)->first();
        $completedInstances = \App\Models\Academic\CourseInstance::with([
            'courseTemplate', 'level', 'sublevel', 'patch',
            'sessions',
            'enrollments' => fn($q) => $q->where('status', '!=', 'Cancelled'),
            'enrollments.student',
            'enrollments.report',
            'enrollments.attendances',
        ])
        ->where('teacher_id', $teacher->teacher_id)
        ->where('status', 'Completed')
        ->orderBy('end_date', 'asc') 
        ->get();

        $stats = [
            'pending'   => 0,  
            'draft'     => 0,  
            'submitted' => 0, 
            'approved'  => 0, 
            'rejected'  => 0,  
            'sent'         => 0,  
            'overdue'      => 0,  
            'send_overdue' => 0, 
        ];

        foreach ($completedInstances as $inst) {
            $deadline = $inst->end_date
                ? \Carbon\Carbon::parse($inst->end_date)->addDays(3)
                : null;
            $isPastDeadline = $deadline && $deadline->isPast();

            foreach ($inst->enrollments as $enr) {
                $status = $enr->report?->status;

                if ($status === 'Approved' && $enr->report?->approved_at) {
                    $deadline = \Carbon\Carbon::parse($enr->report->approved_at)->addDay();
                    if ($deadline->isPast()) {
                        $stats['send_overdue']++;
                    }
                }

                if (!$status) {
                    $stats['pending']++;
                    if ($isPastDeadline) $stats['overdue']++;
                    continue;
                }

                match($status) {
                    'Draft'     => $stats['draft']++,
                    'Submitted' => $stats['submitted']++,
                    'Approved'  => $stats['approved']++,
                    'Rejected'  => $stats['rejected']++,
                    'Sent'      => $stats['sent']++,
                    default     => null,
                };
            }
        }

        return view('teacher.reports.index', compact('completedInstances', 'stats'));
    }

    public function create(Request $request)
    {
        $employee = Employee::where('user_id', auth()->id())->first();
        $teacher  = Teacher::where('employee_id', $employee?->employee_id)->first();

        $enrollmentId = $request->query('enrollment_id');
        $enrollment   = null;

        if ($enrollmentId) {
            $enrollment = Enrollment::with(['student','courseTemplate','level','sublevel','courseInstance'])
                ->whereHas('courseInstance', fn($q) => $q->where('teacher_id', $teacher?->teacher_id))
                ->findOrFail($enrollmentId);
        }

        if ($enrollment && $enrollment->report) {
            return redirect()->route('teacher.reports.edit', $enrollment->report->report_id);
        }

        if ($enrollment && !$this->reportableEnrollments($teacher?->teacher_id)->whereKey($enrollment->enrollment_id)->exists()) {
            return redirect()->route('teacher.reports.index')
                ->with('error', 'Reports can only be written for active students of a completed course.');
        }

        $availableEnrollments = $this->reportableEnrollments($teacher?->teacher_id)
            ->with(['student','courseTemplate','level','sublevel','courseInstance'])
            ->whereDoesntHave('report')
            ->get();

        $instance = $enrollment?->courseInstance;

        return view('teacher.reports.create', compact(
            'enrollment', 'availableEnrollments', 'teacher', 'instance' 
        ))->with('components', self::COMPONENTS);
    }

    public function store(Request $request)
    {
        $request->validate([
            'enrollment_id' => 'required|exists:enrollment,enrollment_id',
            'comments'      => 'nullable|string',
            'scores'        => 'required|array',
            'scores.*'      => 'required|numeric|min:0',
            'action'        => 'required|in:save_draft,submit',
        ]);

        if ($this->scoresOutOfRange($request)) {
            return back()->withInput()->with('error', 'Some scores are out of range. Please check.');
        }

        $employee = Employee::where('user_id', auth()->id())->first();
        $teacher  = Teacher::where('employee_id', $employee?->employee_id)->first();

        $ownsEnrollment = $teacher && Enrollment::where('enrollment_id', $request->enrollment_id)
            ->whereHas('courseInstance', fn($q) => $q->where('teacher_id', $teacher->teacher_id))
            ->exists();
        if (!$ownsEnrollment) {
            abort(403, 'Unauthorized access.');
        }

        $existing = Report::where('enrollment_id', $request->enrollment_id)->first();
        if ($existing) {
            return redirect()->route('teacher.reports.edit', $existing->report_id);
        }

        if (!$this->reportableEnrollments($teacher->teacher_id)->whereKey($request->enrollment_id)->exists()) {
            return redirect()->route('teacher.reports.index')
                ->with('error', 'Reports can only be written for active students of a completed course.');
        }

        DB::transaction(function () use ($request, $teacher, $employee) {
            $totalScore = array_sum(array_map('floatval', array_slice(array_values($request->scores), 0, count(self::COMPONENTS))));

            $report = Report::create([
                'enrollment_id'  => $request->enrollment_id,
                'teacher_id'     => $teacher->teacher_id,
                'total_score'    => $totalScore,
                'status'         => $request->action === 'submit' ? 'Submitted' : 'Draft',
                'submitted_at'   => $request->action === 'submit' ? now() : null,
                'comments'       => $request->comments,
                'pdf_generated'  => false,
            ]);

            foreach (self::COMPONENTS as $i => $comp) {
                ReportScore::create([
                    'report_id'      => $report->report_id,
                    'component_name' => $comp['name'],
                    'max_score'      => $comp['max'],
                    'student_score'  => $request->scores[$i] ?? 0,
                ]);
            }

            if ($request->action === 'submit') {
                $reportEnrollment = \App\Models\Enrollment\Enrollment::find($request->enrollment_id);
                $studentName = $reportEnrollment?->student?->full_name ?? '—';
                $teacherName = $employee?->full_name ?? 'Teacher';

                $adminIds = \App\Support\BranchContext::adminEmployeeIdsForBranch($reportEnrollment?->branch_id);

                foreach ($adminIds as $adminId) {
                    \App\Services\NotificationService::send(
                        (int) $adminId,
                        'New Report Submitted',
                        "Teacher {$teacherName} submitted a report for {$studentName}",
                        'report_submitted',
                        $report->report_id
                    );
                }
            }
        });

        return redirect()->route('teacher.reports.index')
            ->with('success', $request->action === 'submit' ? 'Report submitted for admin approval.' : 'Report saved as draft.');
    }

    public function edit($id)
    {
        $employee = Employee::where('user_id', auth()->id())->first();
        $teacher  = Teacher::where('employee_id', $employee?->employee_id)->first();

        $report = Report::with([
            'enrollment.student',
            'enrollment.courseTemplate',
            'enrollment.level',
            'enrollment.sublevel',
            'reportScores',
        ])->where('teacher_id', $teacher->teacher_id)->findOrFail($id);

        if (!in_array($report->status, ['Draft', 'Rejected'])) {
            return redirect()->route('teacher.reports.index')
                ->with('error', 'This report cannot be edited in its current state.');
        }

        return view('teacher.reports.edit', compact('report', 'teacher'))
            ->with('components', self::COMPONENTS);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'comments' => 'nullable|string',
            'scores'   => 'required|array',
            'scores.*' => 'required|numeric|min:0',
            'action'   => 'required|in:save_draft,submit',
        ]);

        if ($this->scoresOutOfRange($request)) {
            return back()->withInput()->with('error', 'Some scores are out of range. Please check.');
        }

        $employee = Employee::where('user_id', auth()->id())->first();
        $teacher  = Teacher::where('employee_id', $employee?->employee_id)->first();

        $report = Report::where('teacher_id', $teacher->teacher_id)->findOrFail($id);

        if (!in_array($report->status, ['Draft', 'Rejected'])) {
            return back()->with('error', 'Cannot edit this report.');
        }

        DB::transaction(function () use ($request, $report, $employee) {
            $totalScore = array_sum(array_map('floatval', array_slice(array_values($request->scores), 0, count(self::COMPONENTS))));

            $report->update([
                'total_score'  => $totalScore,
                'status'       => $request->action === 'submit' ? 'Submitted' : 'Draft',
                'submitted_at' => $request->action === 'submit' ? now() : $report->submitted_at,
                'comments'       => $request->comments,
                'rejection_note' => $request->action === 'submit' ? null : $report->rejection_note,
            ]);

            $report->reportScores()->delete();
            foreach (self::COMPONENTS as $i => $comp) {
                ReportScore::create([
                    'report_id'      => $report->report_id,
                    'component_name' => $comp['name'],
                    'max_score'      => $comp['max'],
                    'student_score'  => $request->scores[$i] ?? 0,
                ]);
            }

            if ($request->action === 'submit') {
                $studentName = $report->enrollment?->student?->full_name ?? '—';
                $teacherName = $employee?->full_name ?? 'Teacher';

                $adminIds = \App\Support\BranchContext::adminEmployeeIdsForBranch($report->enrollment?->branch_id);

                foreach ($adminIds as $adminId) {
                    \App\Services\NotificationService::send(
                        (int) $adminId,
                        'Report Resubmitted',
                        "Teacher {$teacherName} resubmitted a report for {$studentName}",
                        'report_submitted',
                        $report->report_id
                    );
                }
            }
        });

        return redirect()->route('teacher.reports.index')
            ->with('success', $request->action === 'submit' ? 'Report resubmitted.' : 'Draft saved.');
    }

    public function show($id)
    {
        $employee = \App\Models\HR\Employee::where('user_id', auth()->id())->first();
        $teacher  = \App\Models\HR\Teacher::where('employee_id', $employee?->employee_id)->first();

        $report = \App\Models\Reports\Report::with([
            'enrollment.student',
            'enrollment.courseTemplate',
            'enrollment.level',
            'enrollment.sublevel',
            'enrollment.courseInstance.patch',
            'reportScores',
            'teacher.employee',
            'approvedBy',
        ])->findOrFail($id);

        if ($report->teacher_id !== $teacher?->teacher_id) {
            abort(403, 'Unauthorized access.');
        }

        return view('teacher.reports.show', compact('report'));
    }

    public function markSent($id)
    {
        $employee = Employee::where('user_id', auth()->id())->first();
        $teacher  = Teacher::where('employee_id', $employee?->employee_id)->first();

        $report = Report::where('teacher_id', $teacher->teacher_id)
            ->where('status', 'Approved')
            ->findOrFail($id);

        $report->markSent();

        return back()->with('success', 'Report marked as sent to student.');
    }
}