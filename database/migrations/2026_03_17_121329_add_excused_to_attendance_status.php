<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `attendance` MODIFY `status` ENUM('Present','Absent','Excused') NOT NULL");
    }

    public function down(): void
    {
        DB::statement("UPDATE `attendance` SET `status` = 'Absent' WHERE `status` = 'Excused'");
        DB::statement("ALTER TABLE `attendance` MODIFY `status` ENUM('Present','Absent') NOT NULL");
    }
};
