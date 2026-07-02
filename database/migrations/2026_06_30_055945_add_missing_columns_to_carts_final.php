<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('carts')) {
            Schema::table('carts', function (Blueprint $table) {
                if (!Schema::hasColumn('carts', 'user_id')) {
                    $table->unsignedBigInteger('user_id')->after('id');
                }
                if (!Schema::hasColumn('carts', 'total')) {
                    $table->decimal('total', 10, 2)->default(0)->after('user_id');
                }
                if (!Schema::hasColumn('carts', 'items_count')) {
                    $table->integer('items_count')->default(0)->after('total');
                }
            });
        }

        if (Schema::hasTable('cart_items')) {
            Schema::table('cart_items', function (Blueprint $table) {
                if (!Schema::hasColumn('cart_items', 'cart_id')) {
                    $table->unsignedBigInteger('cart_id')->after('id');
                }
                if (!Schema::hasColumn('cart_items', 'product_id')) {
                    $table->unsignedBigInteger('product_id')->after('cart_id');
                }
                if (!Schema::hasColumn('cart_items', 'quantity')) {
                    $table->integer('quantity')->default(1)->after('product_id');
                }
                if (!Schema::hasColumn('cart_items', 'price')) {
                    $table->decimal('price', 10, 2)->after('quantity');
                }
                if (!Schema::hasColumn('cart_items', 'total')) {
                    $table->decimal('total', 10, 2)->after('price');
                }
            });
        }

        if (Schema::hasTable('wishlists')) {
            Schema::table('wishlists', function (Blueprint $table) {
                if (!Schema::hasColumn('wishlists', 'user_id')) {
                    $table->unsignedBigInteger('user_id')->after('id');
                }
                if (!Schema::hasColumn('wishlists', 'product_id')) {
                    $table->unsignedBigInteger('product_id')->after('user_id');
                }
            });
        }
    }

    public function down()
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'total', 'items_count']);
        });
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropColumn(['cart_id', 'product_id', 'quantity', 'price', 'total']);
        });
        Schema::table('wishlists', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'product_id']);
        });
    }
};
