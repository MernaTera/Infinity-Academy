<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE employee MODIFY status ENUM('Active','Inactive','Deleted') NOT NULL DEFAULT 'Active'");
    }

    public function down(): void
    {
        DB::table('employee')->where('status', 'Deleted')->update(['status' => 'Inactive']);
        DB::statement("ALTER TABLE employee MODIFY status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active'");
    }
};
