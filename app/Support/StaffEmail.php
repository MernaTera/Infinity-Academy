<?php

namespace App\Support;

use Illuminate\Support\Str;

class StaffEmail
{
    public const LOCAL_PATTERN = '/^[a-z0-9]+([._+-][a-z0-9]+)*$/i';

    public static function domain(): string
    {
        return strtolower(ltrim((string) config('app.staff_email_domain', 'infinity.com'), '@'));
    }

    public static function suffix(): string
    {
        return '@' . self::domain();
    }

    public static function local(?string $value): string
    {
        return strtolower(trim(Str::before(trim((string) $value), '@')));
    }

    public static function compose(?string $value): string
    {
        return self::local($value) . self::suffix();
    }

    public static function rules(?int $ignoreUserId = null): array
    {
        return [
            'required',
            'string',
            'max:64',
            'regex:' . self::LOCAL_PATTERN,
            function ($attribute, $value, $fail) use ($ignoreUserId) {
                $taken = \App\Models\Auth\User::where('email', self::compose($value))
                    ->when($ignoreUserId, fn($q) => $q->where('id', '!=', $ignoreUserId))
                    ->exists();
                if ($taken) {
                    $fail('This email is already used by another account.');
                }
            },
        ];
    }

    public static function messages(): array
    {
        return [
            'email.regex' => 'Use letters and numbers only (dots, dashes, underscores and + are allowed in the middle).',
            'email.max'   => 'The email name is too long.',
        ];
    }
}
