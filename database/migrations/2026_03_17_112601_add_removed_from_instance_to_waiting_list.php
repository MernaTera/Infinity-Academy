<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('waiting_list', 'removed_from_instance_id')) {
            Schema::table('waiting_list', function (Blueprint $table) {
                $table->unsignedBigInteger('removed_from_instance_id')->nullable()->after('notes');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('waiting_list', 'removed_from_instance_id')) {
            Schema::table('waiting_list', function (Blueprint $table) {
                $table->dropColumn('removed_from_instance_id');
            });
        }
    }
};
