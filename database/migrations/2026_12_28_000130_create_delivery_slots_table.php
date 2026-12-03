<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_slots', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('delivery_zone_id')->constrained()->cascadeOnDelete();
            $table->date('slot_date')->index();
            $table->string('period')->default('morning');
            $table->string('label');
            $table->time('starts_at');
            $table->time('ends_at');
            $table->unsignedSmallInteger('capacity')->default(40);
            $table->unsignedSmallInteger('reserved_count')->default(0);
            $table->decimal('fee_override', 8, 2)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->unique(['delivery_zone_id', 'slot_date', 'starts_at', 'ends_at'], 'unique_zone_date_window');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_slots');
    }
};
