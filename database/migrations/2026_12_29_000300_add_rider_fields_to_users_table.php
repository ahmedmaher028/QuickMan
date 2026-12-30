<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('rider_status', 24)->nullable()->after('is_active')->index();
            $table->string('vehicle_type', 40)->nullable()->after('rider_status');
            $table->string('vehicle_plate', 40)->nullable()->after('vehicle_type');
            $table->text('rider_notes')->nullable()->after('vehicle_plate');
            $table->timestamp('rider_approved_at')->nullable()->after('rider_notes');
        });

        Schema::create('delivery_zone_rider', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('delivery_zone_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['delivery_zone_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_zone_rider');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'rider_status',
                'vehicle_type',
                'vehicle_plate',
                'rider_notes',
                'rider_approved_at',
            ]);
        });
    }
};
