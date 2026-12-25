<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->timestamp('packed_at')->nullable()->after('preparing_at');
            $table->timestamp('ready_for_pickup_at')->nullable()->after('packed_at');
            $table->timestamp('near_you_at')->nullable()->after('dispatched_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn(['packed_at', 'ready_for_pickup_at', 'near_you_at']);
        });
    }
};
