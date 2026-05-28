<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'ktp')) {
                $table->string('ktp')->nullable()->after('payment_status');
            }

            if (!Schema::hasColumn('bookings', 'notes')) {
                $table->text('notes')->nullable()->after('ktp');
            }

            if (!Schema::hasColumn('bookings', 'confirmation_token')) {
                $table->string('confirmation_token', 64)->nullable()->after('notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'confirmation_token')) {
                $table->dropColumn('confirmation_token');
            }

            if (Schema::hasColumn('bookings', 'notes')) {
                $table->dropColumn('notes');
            }

            if (Schema::hasColumn('bookings', 'ktp')) {
                $table->dropColumn('ktp');
            }
        });
    }
};
