<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_zones', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('city')->index();
            $table->string('hub_name');
            $table->string('hub_code', 20)->unique();
            $table->decimal('delivery_fee', 8, 2)->default(25.00);
            $table->decimal('min_order_amount', 10, 2)->default(100.00);
            $table->decimal('free_delivery_threshold', 10, 2)->default(450.00);
            $table->unsignedSmallInteger('eta_minutes')->default(25);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('coverage_notes')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_zones');
    }
};
