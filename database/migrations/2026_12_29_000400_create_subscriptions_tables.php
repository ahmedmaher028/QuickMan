<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('billing_cycle', 16)->default('monthly')->index();
            $table->decimal('price', 10, 2)->default(0);
            $table->unsignedSmallInteger('duration_days')->default(30);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->boolean('free_delivery')->default(false);
            $table->json('perks')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_popular')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('subscriptions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subscription_plan_id')->constrained()->restrictOnDelete();
            $table->foreignId('store_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('status', 16)->default('active')->index();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->decimal('price_paid', 10, 2)->default(0);
            $table->string('payment_method', 32)->nullable();
            $table->boolean('auto_renew')->default(true);
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['store_id', 'status']);
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->foreignId('subscription_id')->nullable()->after('coupon_id')->constrained()->nullOnDelete();
            $table->decimal('subscription_discount_amount', 12, 2)->default(0)->after('discount_amount');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('subscription_id');
            $table->dropColumn('subscription_discount_amount');
        });

        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('subscription_plans');
    }
};
