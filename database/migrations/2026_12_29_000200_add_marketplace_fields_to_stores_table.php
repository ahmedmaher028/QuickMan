<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table): void {
            $table->string('type', 32)->default('store')->after('slug')->index();
            $table->string('status', 32)->default('approved')->after('type')->index();
            $table->foreignId('owner_id')->nullable()->after('status')->constrained('users')->nullOnDelete();
            $table->string('applicant_name')->nullable()->after('owner_id');
            $table->string('applicant_phone', 40)->nullable()->after('applicant_name');
            $table->string('applicant_email')->nullable()->after('applicant_phone');
            $table->string('business_license')->nullable()->after('applicant_email');
            $table->text('rejection_reason')->nullable()->after('business_license');
            $table->timestamp('approved_at')->nullable()->after('rejection_reason');
            $table->timestamp('suspended_at')->nullable()->after('approved_at');
            $table->json('delivery_areas')->nullable()->after('suspended_at');
        });
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('owner_id');
            $table->dropColumn([
                'type',
                'status',
                'applicant_name',
                'applicant_phone',
                'applicant_email',
                'business_license',
                'rejection_reason',
                'approved_at',
                'suspended_at',
                'delivery_areas',
            ]);
        });
    }
};
