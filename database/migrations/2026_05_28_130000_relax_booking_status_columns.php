<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE bookings MODIFY status VARCHAR(50) NOT NULL DEFAULT 'pending'");
        DB::statement("ALTER TABLE bookings MODIFY payment_status VARCHAR(50) NOT NULL DEFAULT 'unpaid'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE bookings MODIFY status ENUM('pending','confirmed','ongoing','completed','cancelled') NOT NULL DEFAULT 'pending'");
        DB::statement("ALTER TABLE bookings MODIFY payment_status ENUM('unpaid','paid','refunded') NOT NULL DEFAULT 'unpaid'");
    }
};
