<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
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
    }

    public function down()
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropColumn(['cart_id', 'product_id', 'quantity', 'price', 'total']);
        });
    }
};
