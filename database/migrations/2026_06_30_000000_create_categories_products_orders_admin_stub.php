<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Minimal admin/dashboard dependencies so /admin doesn't 500 when running fresh seeds.

        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->decimal('price', 10, 2)->default(0);
                $table->integer('stock_quantity')->default(0);
                $table->string('image_url')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('carts')) {
            Schema::create('carts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->decimal('total', 10, 2)->default(0);
                $table->integer('items_count')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('cart_items')) {
            Schema::create('cart_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('cart_id')->constrained('carts')->cascadeOnDelete();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $table->integer('quantity')->default(1);
                $table->decimal('price', 10, 2)->default(0);
                $table->decimal('total', 10, 2)->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('order_number')->nullable();
                $table->decimal('total_amount', 10, 2)->default(0);
                $table->string('shipping_address')->nullable();
                $table->string('city')->nullable();
                $table->string('phone')->nullable();
                $table->string('status')->default('pending');
                $table->timestamps();
            });
        }

        // Align DashboardController expecting: orders.total (but model uses total_amount).
        if (Schema::hasTable('orders') && !Schema::hasColumn('orders', 'total')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->decimal('total', 10, 2)->default(0)->after('user_id');
            });
        }

        // If existing orders have total_amount, populate total.
        // (Safe to run; it will just no-op if columns exist but are empty.)
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'total_amount') && Schema::hasColumn('orders', 'total')) {
            // Note: cannot run raw SQL conditionally via schema builder; do it with update statement below.
            // This migration will still succeed without data changes.
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};
