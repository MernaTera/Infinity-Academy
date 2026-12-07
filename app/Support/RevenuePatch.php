<?php

namespace App\Support;

use App\Models\Academic\Patch;

class RevenuePatch
{
    public static function resolve(?int ...$preferred): ?int
    {
        foreach ($preferred as $patchId) {
            if ($patchId) {
                return (int) $patchId;
            }
        }

        $patchId = Patch::where('status', 'Active')->orderByDesc('start_date')->value('patch_id')
            ?? Patch::whereDate('start_date', '<=', today())->orderByDesc('start_date')->value('patch_id')
            ?? Patch::whereDate('start_date', '>', today())->orderBy('start_date')->value('patch_id');

        return $patchId ? (int) $patchId : null;
    }
}
