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

        Schema::table('delivery_zones', function (Blueprint $table): void {
            $table->dropUnique('delivery_zones_slug_unique');
            $table->dropUnique('delivery_zones_hub_code_unique');
            $table->foreignId('store_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->unique(['store_id', 'slug']);
            $table->unique(['store_id', 'hub_code']);
        });
        DB::table('delivery_zones')->whereNull('store_id')->update(['store_id' => $storeId]);

        Schema::table('delivery_slots', function (Blueprint $table): void {
            $table->foreignId('store_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });
        DB::table('delivery_slots')->whereNull('store_id')->update(['store_id' => $storeId]);

        Schema::table('carts', function (Blueprint $table): void {
            $table->dropUnique('carts_guest_token_unique');
            $table->foreignId('store_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->unique(['store_id', 'guest_token']);
        });
        DB::table('carts')->whereNull('store_id')->update(['store_id' => $storeId]);

        Schema::table('orders', function (Blueprint $table): void {
            $table->foreignId('store_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->index(['store_id', 'status']);
            $table->index(['store_id', 'created_at']);
        });
        DB::table('orders')->whereNull('store_id')->update(['store_id' => $storeId]);

        Schema::table('order_items', function (Blueprint $table): void {
            $table->foreignId('store_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });
        DB::table('order_items')->whereNull('store_id')->update(['store_id' => $storeId]);

        Schema::table('addresses', function (Blueprint $table): void {
            $table->foreignId('store_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });
        DB::table('addresses')->whereNull('store_id')->update(['store_id' => $storeId]);

        Schema::table('reviews', function (Blueprint $table): void {
            $table->foreignId('store_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });
        DB::table('reviews')->whereNull('store_id')->update(['store_id' => $storeId]);

        Schema::table('wishlists', function (Blueprint $table): void {
            $table->foreignId('store_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });
        DB::table('wishlists')->whereNull('store_id')->update(['store_id' => $storeId]);

        Schema::table('support_tickets', function (Blueprint $table): void {
            $table->foreignId('store_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });
        DB::table('support_tickets')->whereNull('store_id')->update(['store_id' => $storeId]);

        Schema::table('users', function (Blueprint $table): void {
            $table->foreignId('store_id')->nullable()->after('role')->constrained()->nullOnDelete();
        });
        DB::table('users')->whereNull('store_id')->update(['store_id' => $storeId]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('store_id');
        });

        Schema::table('support_tickets', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('store_id');
        });

        Schema::table('wishlists', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('store_id');
        });

        Schema::table('reviews', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('store_id');
        });

        Schema::table('addresses', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('store_id');
        });

        Schema::table('order_items', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('store_id');
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->dropIndex(['store_id', 'status']);
            $table->dropIndex(['store_id', 'created_at']);
            $table->dropConstrainedForeignId('store_id');
        });

        Schema::table('carts', function (Blueprint $table): void {
            $table->dropUnique(['store_id', 'guest_token']);
            $table->dropConstrainedForeignId('store_id');
            $table->unique('guest_token');
        });

        Schema::table('delivery_slots', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('store_id');
        });

        Schema::table('delivery_zones', function (Blueprint $table): void {
            $table->dropUnique(['store_id', 'slug']);
            $table->dropUnique(['store_id', 'hub_code']);
            $table->dropConstrainedForeignId('store_id');
            $table->unique('slug');
            $table->unique('hub_code');
        });
    }
};
