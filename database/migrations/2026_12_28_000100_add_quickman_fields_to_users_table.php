<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role')->default('customer')->after('email')->index();
            $table->string('phone', 30)->nullable()->after('role')->index();
            $table->string('avatar_path')->nullable()->after('phone');
            $table->decimal('wallet_balance', 12, 2)->default(0)->after('avatar_path');
            $table->unsignedInteger('loyalty_points')->default(0)->after('wallet_balance');
            $table->boolean('is_quickpass_member')->default(false)->after('loyalty_points');
            $table->timestamp('quickpass_expires_at')->nullable()->after('is_quickpass_member');
            $table->boolean('is_active')->default(true)->after('quickpass_expires_at')->index();
            $table->string('locale', 5)->default('en')->after('is_active');
            $table->timestamp('last_login_at')->nullable()->after('locale');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropSoftDeletes();
            $table->dropColumn([
                'role',
                'phone',
                'avatar_path',
                'wallet_balance',
                'loyalty_points',
                'is_quickpass_member',
                'quickpass_expires_at',
                'is_active',
                'locale',
                'last_login_at',
            ]);
        });
    }
};
