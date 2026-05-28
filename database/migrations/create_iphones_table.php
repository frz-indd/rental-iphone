<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('iphones', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('storage');
            $table->string('color');
            $table->string('condition');
            $table->integer('battery_health');
            $table->decimal('price_day', 12, 2);
            $table->decimal('price_week', 12, 2);
            $table->decimal('price_month', 12, 2);
            $table->decimal('deposit', 12, 2);
            $table->integer('stock');
            $table->string('thumbnail')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iphones');
    }
};