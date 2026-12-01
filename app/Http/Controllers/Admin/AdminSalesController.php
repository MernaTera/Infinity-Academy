<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HR\Employee;
use App\Models\Finance\RevenueSplit;
use App\Models\Enrollment\CsTarget;
use App\Models\Enrollment\Enrollment;
use App\Models\Leads\Lead;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Services\SalesService;

class AdminSalesController extends Controller
{
    protected SalesService $salesService;

    public function __construct(SalesService $salesService)
    {
        $this->salesService = $salesService;
    }

    public function index(Request $request)
    {
        $filterType = $request->query('filter', 'month');
        $month      = $request->query('month', now()->format('Y-m'));
        $day        = $request->query('day', now()->format('Y-m-d'));
        $withOutstanding = $request->query('outstanding', '1') !== '0';

        $range = $this->getDateRange($filterType, $month, $day);
        $targetMonth = $this->getTargetMonth($filterType, $month, $day);

        $csEmployees = Employee::with(['user.role', 'branch'])
            ->whereHas('user.role', fn($q) => $q->whereIn('role_name', ['Customer Service', 'CS Leader']))
            ->where('status', 'Active')
            ->get();

        $rows = $csEmployees->map(function ($emp) use ($range, $targetMonth, $filterType, $month, $day, $withOutstanding) {
            $targetAmount = CsTarget::amountFor($emp->employee_id);

            $splitBase = RevenueSplit::where('employee_id', $emp->employee_id)
                ->whereBetween('created_at', [$range['start'], $range['end']]);

            $outstanding = (float) (clone $splitBase)->outstanding()->sum('amount_allocated');

            $achieved = (float) (clone $splitBase)
                ->when(!$withOutstanding, fn($q) => $q->withoutOutstanding())
                ->sum('amount_allocated');

            $registrations = Enrollment::where('created_by_cs_id', $emp->employee_id)
                ->whereBetween('created_at', [$range['start'], $range['end']])
                ->count();

            $leads = Lead::where('owner_cs_id', $emp->employee_id);
            $totalLeads  = (clone $leads)->count();
            $activeLeads = (clone $leads)->whereIn('status', ['Waiting', 'Call_Again'])->count();

            $callsMade = \Illuminate\Support\Facades\DB::table('lead_history')
                ->where('changed_by', $emp->employee_id)
                ->where('new_status', 'Call_Again')
                ->whereBetween('changed_at', [$range['start'], $range['end']])
                ->count();

            $targetAmount = $targetAmount ?? 0;
            $remaining    = $targetAmount > 0 ? max(0, $targetAmount - $achieved) : null;
            $pct          = $targetAmount > 0 ? round(($achieved / $targetAmount) * 100, 1) : 0;

            return [
                'employee'      => $emp,
                'target'        => $targetAmount,
                'achieved'      => $achieved,
                'outstanding'   => $outstanding,
                'remaining'     => $remaining,
                'percentage'    => $pct,
                'registrations' => $registrations,
                'total_leads'   => $totalLeads,
                'active_leads'  => $activeLeads,
                'calls_made'    => $callsMade,
                'revenue_rows'  => $this->salesService->getRevenueTable($emp, null, $filterType, $month, $day, $withOutstanding),
            ];
        })->sortByDesc('achieved')->values();

        $overallKpis = [
            'total_target'        => $rows->sum('target'),
            'total_achieved'      => $rows->sum('achieved'),
            'total_outstanding'   => $rows->sum('outstanding'),
            'total_registrations' => $rows->sum('registrations'),
            'top_cs'              => $rows->first(),
            'avg_achievement'     => $rows->where('target', '>', 0)->avg('percentage') ?? 0,
        ];

        $balanceCalc = app()->make(\App\Services\BalanceCalculator::class);
        $liveStatuses = ['Active', 'Restricted', 'Waiting'];
        $overallKpis['outstanding_balance'] = Enrollment::with(['financialTransactions', 'installmentSchedules'])
            ->whereIn('status', $liveStatuses)
            ->whereNotNull('final_price')
            ->get()
            ->sum(fn($e) => max(0, (float) $balanceCalc->calculate($e)['remaining_balance']));
        $overallKpis['overdue_installments'] = \App\Models\Finance\InstallmentSchedule::whereHas('enrollment', fn($q) => $q->whereIn('status', $liveStatuses))
            ->where('status', 'Overdue')
            ->count();

        $dailyData = RevenueSplit::whereIn('employee_id', $csEmployees->pluck('employee_id'))
            ->whereBetween('created_at', [$range['start'], $range['end']])
            ->when(!$withOutstanding, fn($q) => $q->withoutOutstanding())
            ->selectRaw('DATE(created_at) as day, SUM(amount_allocated) as total')
            ->groupBy('day')->orderBy('day')->get();

        $patches = \App\Models\Academic\Patch::orderByDesc('start_date')->get();

        return view('admin.sales.index', compact(
            'rows', 'overallKpis', 'dailyData',
            'filterType', 'month', 'day', 'targetMonth', 'patches', 'withOutstanding'
        ));
    }

    public function csRevenue(Request $request)
    {
        $employeeId = (int) $request->query('employee_id');
        $filterType = $request->query('filter', 'month');
        $month      = $request->query('month', now()->format('Y-m'));
        $day        = $request->query('day', now()->format('Y-m-d'));
        $patchId    = $request->query('patch');
        $withOutstanding = $request->query('outstanding', '1') !== '0';

        $employee = Employee::find($employeeId);

        if (! $employee) {
            return response()->json(['rows' => [], 'totals' => null], 404);
        }

        $patch = ($filterType === 'patch' && $patchId)
            ? \App\Models\Academic\Patch::find($patchId)
            : null;

        $rows = $this->salesService->getRevenueTable($employee, $patch, $filterType, $month, $day, $withOutstanding);

        return response()->json([
            'employee' => $employee->full_name,
            'rows'     => $rows->values(),
            'totals'   => [
                'count'    => $rows->count(),
                'deposit'  => $rows->sum('deposit'),
                'test_fee' => $rows->sum('test_fee'),
                'certificate' => $rows->sum('certificate'),
                'outstanding' => $rows->sum('outstanding'),
                'material' => $rows->sum('material'),
                'total'    => $rows->sum('total'),
            ],
        ]);
    }

    private function getDateRange(string $filterType, string $month, string $day): array
    {
        return match($filterType) {
            'day'   => ['start' => Carbon::parse($day)->startOfDay(),   'end' => Carbon::parse($day)->endOfDay()],
            'week'  => ['start' => Carbon::parse($day)->startOfWeek(),  'end' => Carbon::parse($day)->endOfWeek()],
            default => ['start' => Carbon::parse($month)->startOfMonth(),'end' => Carbon::parse($month)->endOfMonth()],
        };
    }

    private function getTargetMonth(string $filterType, string $month, string $day): string
    {
        return match($filterType) {
            'day','week' => Carbon::parse($day)->format('Y-m'),
            default      => $month,
        };
    }
}