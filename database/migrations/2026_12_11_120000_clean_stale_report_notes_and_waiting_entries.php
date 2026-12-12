<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('report')
            ->where('rejection_note', 'like', '\_\_COMMENTS\_\_%')
            ->update(['rejection_note' => null]);

        DB::table('waiting_list')
            ->where('status', 'Active')
            ->whereIn('enrollment_id', DB::table('enrollment')->whereIn('status', ['Cancelled', 'Expired'])->select('enrollment_id'))
            ->update(['status' => 'Cancelled', 'updated_at' => now()]);
    }

    public function down(): void
    {
    }
};
