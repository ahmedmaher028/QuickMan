<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku', 60)->unique();
            $table->string('barcode', 60)->nullable()->index();
            $table->string('short_description', 280)->nullable();
            $table->longText('description')->nullable();
            $table->decimal('price', 10, 2)->index();
            $table->decimal('compare_at_price', 10, 2)->nullable();
            $table->decimal('cost_price', 10, 2)->nullable();
            $table->string('unit_label', 50)->default('1 pc');
            $table->integer('stock_quantity')->default(0)->index();
            $table->unsignedInteger('low_stock_threshold')->default(10);
            $table->unsignedInteger('weight_grams')->nullable();
            $table->string('image_path')->nullable();
            $table->string('badge')->nullable()->index();
            $table->json('nutrition_info')->nullable();
            $table->string('storage_instructions')->nullable();
            $table->string('origin')->default('Egypt');
            $table->decimal('rating_avg', 3, 2)->default(0)->index();
            $table->unsignedInteger('reviews_count')->default(0);
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('sales_count')->default(0)->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_flash_deal')->default(false)->index();
            $table->timestamp('flash_ends_at')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['category_id', 'is_active']);
            $table->index(['is_flash_deal', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
