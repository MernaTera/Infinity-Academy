<?php

namespace App\Services;

use App\Models\Academic\CourseSession;
use App\Models\Attendance\Attendance;
use App\Models\Enrollment\Enrollment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    public const STATUSES = ['Present', 'Absent', 'Excused'];

    public static function finishedEnrollmentIds(CourseSession $session): array
    {
        $instanceId = $session->course_instance_id;

        $completed = Enrollment::where('course_instance_id', $instanceId)
            ->where('status', 'Completed')
            ->pluck('enrollment_id')->all();

        $previousSessionId = CourseSession::where('course_instance_id', $instanceId)
            ->where('status', '!=', 'Cancelled')
            ->where('course_session_id', '!=', $session->course_session_id)
            ->where(function ($q) use ($session) {
                $q->whereDate('session_date', '<', $session->session_date)
                  ->orWhere(fn($q2) => $q2->whereDate('session_date', $session->session_date)->where('start_time', '<', $session->start_time));
            })
            ->orderByDesc('session_date')->orderByDesc('start_time')
            ->value('course_session_id');

        $isLastSession = !CourseSession::where('course_instance_id', $instanceId)
            ->where('status', '!=', 'Cancelled')
            ->where('course_session_id', '!=', $session->course_session_id)
            ->where(function ($q) use ($session) {
                $q->whereDate('session_date', '>', $session->session_date)
                  ->orWhere(fn($q2) => $q2->whereDate('session_date', $session->session_date)->where('start_time', '>', $session->start_time));
            })
            ->exists();

        $moved = [];
        if ($previousSessionId && $isLastSession) {
            $previousDate = CourseSession::where('course_session_id', $previousSessionId)->value('session_date');

            $moved = Enrollment::whereIn('enrollment_id',
                    Attendance::where('course_session_id', $previousSessionId)->pluck('enrollment_id')
                )
                ->where(fn($q) => $q->whereNull('course_instance_id')->orWhere('course_instance_id', '!=', $instanceId))
                ->whereNotIn('status', ['Cancelled', 'Refunded', 'Postponed'])
                ->whereNotIn('enrollment_id', DB::table('waiting_list')->where('removed_from_instance_id', $instanceId)->pluck('enrollment_id'))
                ->whereNotIn('enrollment_id', DB::table('postponement')->whereDate('start_date', '>=', $previousDate)->pluck('enrollment_id'))
                ->whereNotIn('enrollment_id', DB::table('enrollment_note')->where('note', 'like', 'Removed from %')->whereRaw('note REGEXP ?', ['#' . (int) $instanceId . '[^0-9]'])->pluck('enrollment_id'))
                ->pluck('enrollment_id')->all();
        }

        return array_values(array_unique(array_merge($completed, $moved)));
    }

    public static function canRestoreCancelled(Enrollment $enrollment): bool
    {
        if ($enrollment->status !== 'Cancelled' || $enrollment->enrollment_type !== 'Group') {
            return false;
        }

        $absences = Attendance::where('enrollment_id', $enrollment->enrollment_id)
            ->where('status', 'Absent')
            ->count();
        if ($absences < \App\Http\Controllers\AttendanceController::GROUP_ABSENCE_LIMIT) {
            return false;
        }

        $refunded = DB::table('refund_request')
            ->where('enrollment_id', $enrollment->enrollment_id)
            ->whereIn('status', ['Approved', 'Processed'])
            ->exists();
        if ($refunded) {
            return false;
        }

        return !Enrollment::withoutGlobalScope('branch')
            ->where('previous_enrollment_id', $enrollment->enrollment_id)
            ->exists();
    }

    public static function hasStudentsToMark(CourseSession $session): bool
    {
        $current = Enrollment::where('course_instance_id', $session->course_instance_id)
            ->whereIn('status', ['Active', 'Restricted', 'Completed'])
            ->exists();

        return $current || !empty(self::finishedEnrollmentIds($session));
    }

    public static function save(CourseSession $session, array $attendance, ?int $recordedBy, ?int $csEmployeeId, bool $includeFinished = false): void
    {
        $session->loadMissing('courseInstance');
        $sessionId = $session->course_session_id;

        $sessionHours = 0;
        if ($session->start_time && $session->end_time) {
            $mins = Carbon::parse($session->start_time)->diffInMinutes(Carbon::parse($session->end_time));
            $sessionHours = round($mins / 60, 2);
        }
        if ($sessionHours <= 0) {
            $sessionHours = (float) ($session->courseInstance->session_duration ?? 0);
        }

        $finishedIds = $includeFinished ? self::finishedEnrollmentIds($session) : [];

        DB::transaction(function () use ($attendance, $session, $sessionId, $recordedBy, $csEmployeeId, $sessionHours, $finishedIds) {

            $enrollments = Enrollment::where(function ($q) use ($session, $finishedIds) {
                    $q->where(fn($q2) => $q2->where('course_instance_id', $session->course_instance_id)
                        ->whereIn('status', ['Active', 'Restricted', 'Cancelled']));
                    if ($finishedIds) {
                        $q->orWhereIn('enrollment_id', $finishedIds);
                    }
                })
                ->lockForUpdate()
                ->get();

            foreach ($enrollments as $enrollment) {

                $finished = in_array((int) $enrollment->enrollment_id, array_map('intval', $finishedIds), true)
                    && !((int) $enrollment->course_instance_id === (int) $session->course_instance_id
                        && in_array($enrollment->status, ['Active', 'Restricted', 'Cancelled'], true));

                $priorStatus = Attendance::where('course_session_id', $sessionId)
                    ->where('enrollment_id', $enrollment->enrollment_id)
                    ->value('status');

                $explicit = in_array($attendance[$enrollment->enrollment_id] ?? null, self::STATUSES, true);
                if ($finished && !$explicit && !$priorStatus) {
                    continue;
                }

                $reclaim = (float) DB::table('bundle_usage_log')
                    ->where('course_session_id', $sessionId)
                    ->where('enrollment_id', $enrollment->enrollment_id)
                    ->where('reason', 'ATTENDANCE')
                    ->sum('hours_deducted');

                if ($reclaim > 0) {
                    DB::table('bundle_usage_log')
                        ->where('course_session_id', $sessionId)
                        ->where('enrollment_id', $enrollment->enrollment_id)
                        ->where('reason', 'ATTENDANCE')
                        ->delete();

                    $enrollment->hours_remaining = (float) $enrollment->hours_remaining + $reclaim;

                    $paymentRestricted = \App\Support\PaymentRestriction::applies($enrollment);
                    if ($enrollment->status === 'Restricted' && $enrollment->hours_remaining > 0 && !$paymentRestricted) {
                        $enrollment->status = 'Active';
                        $enrollment->restriction_flag = false;
                    }
                    $enrollment->save();
                }

                if ($enrollment->status === 'Cancelled') {
                    $canRestore = $priorStatus === 'Absent' && self::canRestoreCancelled($enrollment);
                    if (!$canRestore) {
                        continue;
                    }

                    $desired = $attendance[$enrollment->enrollment_id] ?? 'Absent';
                    if ($desired === 'Absent') {
                        continue;
                    }

                    $otherAbsences = Attendance::where('enrollment_id', $enrollment->enrollment_id)
                        ->where('status', 'Absent')
                        ->where('course_session_id', '!=', $sessionId)
                        ->count();

                    if ($otherAbsences >= 3) {
                        continue;
                    }

                    $enrollment->status = 'Active';
                    $enrollment->save();
                    AuditService::updated('enrollment', $enrollment->enrollment_id, 'status', 'Cancelled', 'Active');
                }

                $status = $attendance[$enrollment->enrollment_id] ?? ($priorStatus ?? 'Absent');
                if (!in_array($status, self::STATUSES, true)) {
                    $status = $priorStatus ?? 'Absent';
                }
                if ($status === 'Excused' && $enrollment->enrollment_type !== 'Private') {
                    $status = $priorStatus && $priorStatus !== 'Excused' ? $priorStatus : 'Absent';
                }
                if ($enrollment->status === 'Restricted') {
                    $status = 'Absent';
                }

                Attendance::updateOrCreate(
                    [
                        'enrollment_id'     => $enrollment->enrollment_id,
                        'course_session_id' => $sessionId,
                    ],
                    [
                        'status'      => $status,
                        'recorded_by' => $recordedBy,
                        'recorded_at' => now(),
                    ]
                );

                if ($priorStatus && $priorStatus !== $status) {
                    AuditService::updated('attendance', $enrollment->enrollment_id, 'status (session ' . $sessionId . ')', $priorStatus, $status);
                }

                $isPrivate = $enrollment->enrollment_type === 'Private'
                    && $enrollment->hours_remaining !== null;

                if ($isPrivate && $sessionHours > 0 && $enrollment->status !== 'Restricted') {

                    $shouldDeduct = false;

                    if ($status === 'Present') {
                        $shouldDeduct = true;
                    } elseif ($status === 'Absent') {
                        $priorAbsences = Attendance::where('enrollment_id', $enrollment->enrollment_id)
                            ->where('status', 'Absent')
                            ->where('course_session_id', '!=', $sessionId)
                            ->count();

                        if ($priorAbsences >= 2) {
                            $shouldDeduct = true;
                        }
                    }

                    if ($shouldDeduct) {
                        $actualDeducted = min((float) $enrollment->hours_remaining, $sessionHours);
                        $newRemaining   = max(0, (float) $enrollment->hours_remaining - $sessionHours);
                        $enrollment->hours_remaining = $newRemaining;

                        DB::table('bundle_usage_log')->insert([
                            'enrollment_id'     => $enrollment->enrollment_id,
                            'course_session_id' => $sessionId,
                            'hours_deducted'    => $actualDeducted,
                            'reason'            => 'ATTENDANCE',
                            'created_by_cs_id'  => $csEmployeeId,
                            'created_at'        => now(),
                            'updated_at'        => now(),
                        ]);

                        if ($newRemaining <= 0 && !$finished) {
                            $enrollment->status = 'Restricted';
                            $enrollment->restriction_flag = true;
                        }

                        $enrollment->save();
                    }
                }

                if (!$finished && $enrollment->enrollment_type === 'Group' && $status === 'Absent' && $enrollment->status !== 'Cancelled') {
                    $totalAbsences = Attendance::where('enrollment_id', $enrollment->enrollment_id)
                        ->where('status', 'Absent')
                        ->count();

                    if ($totalAbsences >= 3) {
                        $enrollment->status = 'Cancelled';
                        $enrollment->save();
                        AuditService::updated('enrollment', $enrollment->enrollment_id, 'status', 'Active', 'Cancelled');
                    }
                }
            }
        });
    }
}
