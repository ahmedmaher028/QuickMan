<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('governorates', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('code', 12)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('cities', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('governorate_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->unique(['governorate_id', 'slug']);
        });

        Schema::table('delivery_zones', function (Blueprint $table): void {
            $table->foreignId('governorate_id')->nullable()->after('store_id')->constrained()->nullOnDelete();
            $table->foreignId('city_id')->nullable()->after('governorate_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('delivery_zones', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('city_id');
            $table->dropConstrainedForeignId('governorate_id');
        });

        Schema::dropIfExists('cities');
        Schema::dropIfExists('governorates');
    }
};
