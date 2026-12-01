<?php

namespace App\Http\Controllers;

use App\Services\OutstandingService;
use Illuminate\Http\Request;
use App\Models\HR\Employee;
use App\Models\Enrollment\Enrollment;
use App\Models\Finance\FinancialTransaction;
use App\Models\Finance\RevenueSplit;
use App\Models\Enrollment\RestrictionLog;

class OutstandingController extends Controller
{
    protected OutstandingService $outstandingService;

    public function __construct(OutstandingService $outstandingService)
    {
        $this->outstandingService = $outstandingService;
    }

    public function index(Request $request)
    {
        $employee = Employee::where('user_id', auth()->id())->first();

        $data = $this->outstandingService->getOutstandingData($employee);

        $allRows = collect($data['rows'] ?? []);
        $data['activeRows']   = \App\Support\PaginateCollection::make($allRows->where('is_finished', false), 25, 'page', ['finished_page']);
        $data['finishedRows'] = \App\Support\PaginateCollection::make($allRows->where('is_finished', true), 25, 'finished_page', ['page']);

        return view('outstanding.index', array_merge($data, [
            'employee' => $employee,
        ]));
    }

    public function recordPayment(Request $request, $enrollmentId)
    {
        $request->validate([
            'amount'         => 'required|numeric|min:1',
            'payment_method' => 'required|in:Cash,Card,Transfer,Online',
            'notes'          => 'nullable|string|max:500',
        ]);

        $employee   = Employee::where('user_id', auth()->id())->first();
        $enrollment = Enrollment::with([
            'installmentSchedules' => fn($q) => $q->whereIn('status', ['Pending','Overdue'])->orderBy('due_date'),
            'financialTransactions',
            'paymentPlan',
        ])->findOrFail($enrollmentId);

        $nextInstallment = $enrollment->installmentSchedules->first();

        if (!$nextInstallment) {
            return back()->with('error', 'This student has no unpaid installments.');
        }

        $request->merge(['amount' => (float) $nextInstallment->amount]);

        $calculator = app(\App\Services\BalanceCalculator::class);
        $remaining = $calculator->getRemaining($enrollment);

        if ($request->amount > $remaining) {
            return back()->with('error', 'Amount exceeds remaining balance.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $enrollment, $employee) {

            $patchId = $enrollment->patch_id 
                ?? \App\Models\Academic\Patch::where('status', 'Active')->value('patch_id');

            $tx = FinancialTransaction::create([
                'enrollment_id'          => $enrollment->enrollment_id,
                'patch_id'               => $patchId, 
                'branch_id'              => $employee->branch_id,
                'transaction_type'       => 'Installment',
                'transaction_category'   => 'Course',
                'amount'                 => $request->amount,
                'payment_method'         => $request->payment_method,
                'notes'                  => $request->notes,
                'created_by_employee_id' => $employee->employee_id,
            ]);

            $ownerCsId = $enrollment->created_by_cs_id;
            if ($ownerCsId && $patchId) {
                \App\Models\Finance\RevenueSplit::create([
                    'transaction_id'   => $tx->transaction_id,
                    'employee_id'      => $ownerCsId,
                    'branch_id'        => $tx->branch_id,
                    'patch_id'         => $patchId,
                    'amount_allocated' => round((float) $request->amount, 2),
                    'allocation_type'  => 'Direct',
                    'source'           => 'Outstanding',
                ]);
            }


    
            $amountLeft = (float) $request->amount;
            foreach ($enrollment->installmentSchedules as $inst) {
                if ($amountLeft <= 0) break;
                if ($amountLeft >= $inst->amount) {
                    $oldTxId = $inst->transaction_id;

                    $inst->update([
                        'status'         => 'Paid',
                        'paid_at'        => now(),
                        'transaction_id' => $tx->transaction_id,
                    ]);
                    $amountLeft -= $inst->amount;

                    if ($oldTxId && $oldTxId !== $tx->transaction_id) {
                        FinancialTransaction::where('transaction_id', $oldTxId)
                            ->where('transaction_type', 'Installment')
                            ->delete();
                    }
                }
            }


            $paidIds = $enrollment->installmentSchedules()->where('status', 'Paid')
                ->pluck('transaction_id')->filter()->toArray();

            $newPaid = (float) FinancialTransaction::where('enrollment_id', $enrollment->enrollment_id)
                    ->where('transaction_type', 'Payment')
                    ->where('transaction_category', 'Course')
                    ->sum('amount')
                + (float) FinancialTransaction::where('enrollment_id', $enrollment->enrollment_id)
                    ->where('transaction_type', 'Installment')
                    ->whereIn('transaction_id', $paidIds)
                    ->sum('amount');

            $newRemaining = max(0, $enrollment->final_price - $newPaid);

            $grace      = (int) \Illuminate\Support\Facades\DB::table('payment_plan')
                ->where('payment_plan_id', $enrollment->payment_plan_id)
                ->value('grace_period_days');
            $hasOverdue = $enrollment->installmentSchedules()
                ->where(function ($q) use ($grace) {
                    $q->where('status', 'Overdue')
                      ->orWhere(fn($qq) => $qq->where('status', 'Pending')
                          ->whereNotNull('due_date')
                          ->whereDate('due_date', '<', today()->subDays($grace)));
                })
                ->exists();

            if (!$hasOverdue) {
                RestrictionLog::where('enrollment_id', $enrollment->enrollment_id)
                    ->whereNull('released_at')
                    ->where('reason', '!=', 'admin_manual')
                    ->update(['released_at' => now(), 'released_by' => $employee->employee_id]);

                $currentStatus = $enrollment->fresh()?->status;
                $hasManualRestriction = RestrictionLog::where('enrollment_id', $enrollment->enrollment_id)
                    ->whereNull('released_at')
                    ->where('reason', 'admin_manual')
                    ->exists();

                $fresh = $enrollment->fresh();
                $hoursDepleted = $fresh
                    && $fresh->enrollment_type === 'Private'
                    && !$fresh->package_id
                    && $fresh->hours_remaining !== null
                    && (float) $fresh->hours_remaining <= 0;

                if ($currentStatus === 'Restricted' && !$hasManualRestriction && !$hoursDepleted) {
                    $enrollment->update([
                        'status'           => 'Active',
                        'restriction_flag' => false,
                    ]);
                }
            }
        });

        return back()->with('success', 'Payment recorded successfully.');
    }
}