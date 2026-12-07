<?php

namespace App\Support;

use App\Models\Academic\CourseSession;
use App\Models\Finance\InstallmentSchedule;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class InstallmentDueDates
{
    public static function syncFromToday(int $enrollmentId, int $courseInstanceId): void
    {
        $sessionDates = self::sessionDates($courseInstanceId, today());
        if ($sessionDates->isEmpty()) {
            return;
        }

        $pending = InstallmentSchedule::where('enrollment_id', $enrollmentId)
            ->where('status', 'Pending')
            ->orderBy('installment_number')
            ->get();

        foreach ($pending as $i => $schedule) {
            if (isset($sessionDates[$i])) {
                $schedule->update(['due_date' => $sessionDates[$i]]);
            }
        }
    }

    public static function joinDate(int $enrollmentId, $enrollmentCreatedAt): Carbon
    {
        $assignedAt = DB::table('waiting_list')
            ->where('enrollment_id', $enrollmentId)
            ->where('status', 'Assigned')
            ->max('updated_at');

        $created = Carbon::parse($enrollmentCreatedAt)->startOfDay();
        $assigned = $assignedAt ? Carbon::parse($assignedAt)->startOfDay() : null;

        return $assigned && $assigned->gt($created) ? $assigned : $created;
    }

    public static function sessionDates(int $courseInstanceId, $from = null)
    {
        return CourseSession::where('course_instance_id', $courseInstanceId)
            ->where('status', '!=', 'Cancelled')
            ->when($from, fn($q) => $q->whereDate('session_date', '>=', Carbon::parse($from)->toDateString()))
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->pluck('session_date')
            ->map(fn($d) => Carbon::parse($d)->toDateString())
            ->values();
    }
}
