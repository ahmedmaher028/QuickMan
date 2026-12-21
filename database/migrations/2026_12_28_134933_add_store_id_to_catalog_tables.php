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

        Schema::table('categories', function (Blueprint $table): void {
            $table->dropUnique('categories_slug_unique');
            $table->foreignId('store_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->unique(['store_id', 'slug']);
        });
        DB::table('categories')->whereNull('store_id')->update(['store_id' => $storeId]);

        Schema::table('brands', function (Blueprint $table): void {
            $table->dropUnique('brands_slug_unique');
            $table->foreignId('store_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->unique(['store_id', 'slug']);
        });
        DB::table('brands')->whereNull('store_id')->update(['store_id' => $storeId]);

        Schema::table('products', function (Blueprint $table): void {
            $table->dropUnique('products_slug_unique');
            $table->dropUnique('products_sku_unique');
            $table->foreignId('store_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->unique(['store_id', 'slug']);
            $table->unique(['store_id', 'sku']);
        });
        DB::table('products')->whereNull('store_id')->update(['store_id' => $storeId]);

        Schema::table('bundles', function (Blueprint $table): void {
            $table->dropUnique('bundles_slug_unique');
            $table->foreignId('store_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->unique(['store_id', 'slug']);
        });
        DB::table('bundles')->whereNull('store_id')->update(['store_id' => $storeId]);
    }

    public function down(): void
    {
        Schema::table('bundles', function (Blueprint $table): void {
            $table->dropUnique(['store_id', 'slug']);
            $table->dropConstrainedForeignId('store_id');
            $table->unique('slug');
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->dropUnique(['store_id', 'slug']);
            $table->dropUnique(['store_id', 'sku']);
            $table->dropConstrainedForeignId('store_id');
            $table->unique('slug');
            $table->unique('sku');
        });

        Schema::table('brands', function (Blueprint $table): void {
            $table->dropUnique(['store_id', 'slug']);
            $table->dropConstrainedForeignId('store_id');
            $table->unique('slug');
        });

        Schema::table('categories', function (Blueprint $table): void {
            $table->dropUnique(['store_id', 'slug']);
            $table->dropConstrainedForeignId('store_id');
            $table->unique('slug');
        });
    }
};
