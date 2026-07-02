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
    }

    public function down()
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'total', 'items_count']);
        });
    }
};
