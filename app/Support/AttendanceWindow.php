<?php

namespace App\Support;

use App\Models\Academic\CourseSession;
use Carbon\Carbon;

class AttendanceWindow
{
    public const MINUTES = 30;

    public const ALERT_AFTER_MINUTES = 20;

    public static function start(CourseSession $session): Carbon
    {
        return Carbon::parse(Carbon::parse($session->session_date)->format('Y-m-d') . ' ' . Carbon::parse($session->start_time)->format('H:i:s'));
    }

    public static function deadline(CourseSession $session): Carbon
    {
        return self::start($session)->addMinutes(self::MINUTES);
    }

    public static function isOpen(CourseSession $session): bool
    {
        return $session->status === 'Scheduled'
            && now()->between(self::start($session), self::deadline($session));
    }

    public static function isPrivate(CourseSession $session): bool
    {
        $instance = $session->relationLoaded('courseInstance') ? $session->courseInstance : $session->courseInstance()->first();
        return $instance?->type === 'Private';
    }

    public static function canStudentCareRecord(CourseSession $session): bool
    {
        return $session->status !== 'Cancelled' && now()->gte(self::start($session));
    }
}
