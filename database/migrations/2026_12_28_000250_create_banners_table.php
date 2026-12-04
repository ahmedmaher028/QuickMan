<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('badge_text', 60)->nullable();
            $table->string('cta_label', 60)->default('Shop Now');
            $table->string('cta_url')->default('/shop');
            $table->string('image_path')->nullable();
            $table->string('bg_gradient')->default('linear-gradient(135deg, #0F172A 0%, #1E293B 60%, #FF6B2B 145%)');
            $table->string('placement', 40)->default('hero')->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
