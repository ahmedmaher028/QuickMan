<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stores', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('domain')->nullable()->unique();
            $table->string('tagline')->nullable();
            $table->text('description')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('address')->nullable();
            $table->string('city', 80)->nullable();
            $table->string('currency', 3)->default('EGP');
            $table->string('timezone', 64)->default('Africa/Cairo');
            $table->string('logo_path')->nullable();
            $table->string('primary_color', 20)->default('#1F6F50');
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_default')->default(false)->index();
            $table->timestamps();
        });

        DB::table('stores')->insert([
            'name' => 'QuickMan',
            'slug' => 'quickman',
            'tagline' => 'Fresh groceries and everyday essentials from your neighborhood.',
            'email' => 'hello@quickman.eg',
            'phone' => '+20 100 555 0199',
            'city' => 'Cairo',
            'currency' => 'EGP',
            'timezone' => 'Africa/Cairo',
            'primary_color' => '#1F6F50',
            'is_active' => true,
            'is_default' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
