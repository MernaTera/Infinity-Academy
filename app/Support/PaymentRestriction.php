<?php

namespace App\Support;

use App\Models\Enrollment\Enrollment;
use App\Models\Enrollment\RestrictionLog;
use Illuminate\Support\Facades\DB;

class PaymentRestriction
{
    public static function applies(Enrollment $enrollment): bool
    {
        $openLog = RestrictionLog::where('enrollment_id', $enrollment->enrollment_id)
            ->whereNull('released_at')
            ->exists();

        if ($openLog) {
            return true;
        }

        $grace = (int) DB::table('payment_plan')
            ->where('payment_plan_id', $enrollment->payment_plan_id)
            ->value('grace_period_days');

        return DB::table('installment_schedule')
            ->where('enrollment_id', $enrollment->enrollment_id)
            ->where(function ($q) use ($grace) {
                $q->where('status', 'Overdue')
                  ->orWhere(fn($p) => $p->where('status', 'Pending')
                      ->whereNotNull('due_date')
                      ->whereDate('due_date', '<', today()->subDays($grace)));
            })
            ->exists();
    }
}
