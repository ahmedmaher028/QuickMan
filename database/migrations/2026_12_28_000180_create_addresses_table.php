<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('delivery_zone_id')->constrained()->restrictOnDelete();
            $table->string('label', 60);
            $table->string('street');
            $table->string('building', 60);
            $table->string('floor', 30)->nullable();
            $table->string('apartment', 30)->nullable();
            $table->string('landmark')->nullable();
            $table->string('phone', 30)->nullable();
            $table->boolean('is_default')->default(false)->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
