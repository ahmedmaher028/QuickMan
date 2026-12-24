<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bundles', function (Blueprint $table): void {
            $table->unsignedSmallInteger('sort_order')->default(0)->after('servings');
            $table->timestamp('starts_at')->nullable()->after('is_active');
            $table->timestamp('ends_at')->nullable()->after('starts_at');
            $table->index(['store_id', 'is_active', 'starts_at', 'ends_at']);
        });
    }

    public function down(): void
    {
        Schema::table('bundles', function (Blueprint $table): void {
            $table->dropIndex(['store_id', 'is_active', 'starts_at', 'ends_at']);
            $table->dropColumn(['sort_order', 'starts_at', 'ends_at']);
        });
    }
};
