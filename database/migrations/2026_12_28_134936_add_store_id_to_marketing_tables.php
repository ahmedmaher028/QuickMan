<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $storeId = DB::table('stores')->orderBy('id')->value('id');

        Schema::table('banners', function (Blueprint $table): void {
            $table->foreignId('store_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });
        DB::table('banners')->whereNull('store_id')->update(['store_id' => $storeId]);

        Schema::table('coupons', function (Blueprint $table): void {
            $table->dropUnique('coupons_code_unique');
            $table->foreignId('store_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->unique(['store_id', 'code']);
        });
        DB::table('coupons')->whereNull('store_id')->update(['store_id' => $storeId]);

        Schema::table('newsletter_subscribers', function (Blueprint $table): void {
            $table->dropUnique('newsletter_subscribers_email_unique');
            $table->foreignId('store_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->unique(['store_id', 'email']);
        });
        DB::table('newsletter_subscribers')->whereNull('store_id')->update(['store_id' => $storeId]);

        Schema::table('store_settings', function (Blueprint $table): void {
            $table->dropUnique('store_settings_key_unique');
            $table->foreignId('store_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->unique(['store_id', 'key']);
        });
        DB::table('store_settings')->whereNull('store_id')->update(['store_id' => $storeId]);

        Schema::table('activity_logs', function (Blueprint $table): void {
            $table->foreignId('store_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });
        DB::table('activity_logs')->whereNull('store_id')->update(['store_id' => $storeId]);
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('store_id');
        });

        Schema::table('store_settings', function (Blueprint $table): void {
            $table->dropUnique(['store_id', 'key']);
            $table->dropConstrainedForeignId('store_id');
            $table->unique('key');
        });

        Schema::table('newsletter_subscribers', function (Blueprint $table): void {
            $table->dropUnique(['store_id', 'email']);
            $table->dropConstrainedForeignId('store_id');
            $table->unique('email');
        });

        Schema::table('coupons', function (Blueprint $table): void {
            $table->dropUnique(['store_id', 'code']);
            $table->dropConstrainedForeignId('store_id');
            $table->unique('code');
        });

        Schema::table('banners', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('store_id');
        });
    }
};
