<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment\Enrollment;
use App\Models\Finance\InstallmentSchedule;
use App\Models\Enrollment\RestrictionLog;
use App\Models\HR\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\AuditService;

class OutstandingAdminController extends Controller
{
    public function index()
    {
        $calculator = app(\App\Services\BalanceCalculator::class);

        $allEnrollments = Enrollment::with([
            'student',
            'courseTemplate',
            'patch',
            'courseInstance.courseTemplate',
            'courseInstance.patch',
            'createdByCs',
            'paymentPlan',
            'installmentSchedules.transaction',
            'installmentSchedules' => fn($q) => $q->with('transaction')->orderBy('installment_number'),
            'restrictionLogs'      => fn($q) => $q->whereNull('released_at'),
            'financialTransactions',
            'waitingLists',   
        ])
        ->whereIn('status', ['Active', 'Restricted', 'Waiting'])
        ->get();

        $enrollments = $allEnrollments->map(function ($e) use ($calculator) {
            $data = $calculator->calculate($e);
            $e->total_fees        = $data['total_fees'];
            $e->total_paid        = $data['net_paid'];
            $e->remaining_balance = $data['remaining_balance'];
            return $e;
        });
        
        $withBalance = $enrollments->filter(fn($e) => $e->remaining_balance > 0);
        $stats = [
            'total_outstanding' => $withBalance->sum('remaining_balance'),
            'count'             => $withBalance->count(),
            'restricted'        => $withBalance->where('status', 'Restricted')->count(),
            'overdue'           => $withBalance->filter(fn($e) =>
                $e->status !== 'Restricted'
                && $e->installmentSchedules->whereIn('status', ['Pending', 'Overdue'])
                    ->filter(fn($i) => $i->due_date && \Carbon\Carbon::parse($i->due_date)->startOfDay()->lt(today()))
                    ->isNotEmpty()
            )->count(),
        ];

        return view('admin.outstanding.index', compact('enrollments', 'stats'));
    }

    public function override(Request $request, $id)
    {
        $enrollment = Enrollment::with('restrictionLogs')->findOrFail($id);
        $adminId    = Employee::where('user_id', auth()->id())->first()?->employee_id;

        $request->validate([
            'action' => 'required|in:lift,restrict,extend_due',
            'notes'  => 'nullable|string',
        ]);

        $oldStatus = $enrollment->status;
        DB::transaction(function () use ($request, $enrollment, $adminId) {

            if ($request->action === 'lift') {
                $enrollment->update([
                    'status'             => $enrollment->status === 'Restricted' ? 'Active' : $enrollment->status,
                    'restriction_flag'   => false,
                    'restriction_reason' => null,
                ]);

                RestrictionLog::where('enrollment_id', $enrollment->enrollment_id)
                    ->whereNull('released_at')
                    ->update([
                        'released_at'  => now(),
                        'released_by'  => $adminId,
                        'notes'        => $request->notes ?? 'Admin override — restriction lifted',
                    ]);

            } elseif ($request->action === 'restrict') {
                $enrollment->update([
                    'status'             => 'Restricted',
                    'restriction_flag'   => true,
                    'restriction_reason' => 'ADMIN_MANUAL',
                ]);

                RestrictionLog::create([
                    'enrollment_id' => $enrollment->enrollment_id,
                    'triggered_by'  => 'Admin',
                    'reason'        => 'admin_manual',
                    'triggered_at'  => now(),
                    'notes'         => $request->notes,
                ]);

        } elseif ($request->action === 'extend_due') {
            $request->validate(['new_due_date' => 'required|date|after:today']);

            InstallmentSchedule::where('enrollment_id', $enrollment->enrollment_id)
                ->whereIn('status', ['Pending', 'Overdue'])
                ->orderBy('installment_number')
                ->first()
                ?->update([
                    'due_date' => $request->new_due_date,
                    'status'   => 'Pending',
                ]);

            $enrollment->update([
                'status'             => $enrollment->status === 'Restricted' ? 'Active' : $enrollment->status,
                'restriction_flag'   => false,
                'restriction_reason' => null,
            ]);

            RestrictionLog::where('enrollment_id', $enrollment->enrollment_id)
                ->whereNull('released_at')
                ->update([
                    'released_at' => now(),
                    'released_by' => $adminId,
                    'notes'       => $request->notes ?? 'Admin override — due date extended',
                ]);
        }
        });

        AuditService::updated('enrollment', $id, 'status',
            $oldStatus,
            $enrollment->fresh()?->status ?? $oldStatus
        );
        
        return back()->with('success', 'Action applied successfully.');
    }
}