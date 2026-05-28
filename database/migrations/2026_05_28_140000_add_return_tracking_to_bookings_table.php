<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'return_status')) {
                $table->string('return_status')->default('none')->after('payment_status');
            }

            if (! Schema::hasColumn('bookings', 'return_requested_at')) {
                $table->timestamp('return_requested_at')->nullable()->after('return_status');
            }

            if (! Schema::hasColumn('bookings', 'returned_at')) {
                $table->timestamp('returned_at')->nullable()->after('return_requested_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'returned_at')) {
                $table->dropColumn('returned_at');
            }

            if (Schema::hasColumn('bookings', 'return_requested_at')) {
                $table->dropColumn('return_requested_at');
            }

            if (Schema::hasColumn('bookings', 'return_status')) {
                $table->dropColumn('return_status');
            }
        });
    }
};
