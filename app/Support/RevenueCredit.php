<?php

namespace App\Support;

use App\Models\Finance\RevenueSplit;
use App\Models\HR\Employee;

class RevenueCredit
{
    public static function activeCsIds(?int $branchId): array
    {
        return Employee::withoutGlobalScopes()
            ->whereHas('user.role', fn($q) => $q->whereIn('role_name', ['Customer Service', 'CS Leader']))
            ->where('status', 'Active')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->orderBy('employee_id')
            ->pluck('employee_id')
            ->all();
    }

    public static function toOwner(int $transactionId, float $amount, ?int $ownerId, ?int $splitBranchId, ?int $studentBranchId, ?int $patchId, string $source): void
    {
        $amount = round($amount, 2);
        if (!$patchId || $amount <= 0) {
            return;
        }

        $ownerActive = $ownerId
            && Employee::withoutGlobalScopes()->where('employee_id', $ownerId)->where('status', 'Active')->exists();

        if ($ownerActive) {
            self::create($transactionId, $ownerId, $splitBranchId, $patchId, $amount, 'Direct', $source);
            return;
        }

        $ids = self::activeCsIds($studentBranchId ?? $splitBranchId);

        if (empty($ids)) {
            if ($ownerId) {
                self::create($transactionId, $ownerId, $splitBranchId, $patchId, $amount, 'Direct', $source);
            }
            return;
        }

        $n   = count($ids);
        $acc = 0;
        foreach (array_values($ids) as $i => $employeeId) {
            $alloc = ($i === $n - 1) ? round($amount - $acc, 2) : round($amount / $n, 2);
            $acc  += $alloc;
            self::create($transactionId, $employeeId, $splitBranchId, $patchId, $alloc, 'Shared', $source);
        }
    }

    private static function create(int $transactionId, int $employeeId, ?int $branchId, int $patchId, float $amount, string $type, string $source): void
    {
        RevenueSplit::create([
            'transaction_id'   => $transactionId,
            'employee_id'      => $employeeId,
            'branch_id'        => $branchId,
            'patch_id'         => $patchId,
            'amount_allocated' => $amount,
            'allocation_type'  => $type,
            'source'           => $source,
        ]);
    }
}
