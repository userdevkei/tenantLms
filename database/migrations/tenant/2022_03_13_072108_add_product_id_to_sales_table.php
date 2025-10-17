<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddProductIdToSalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->integer('product_order_id')->unsigned()->nullable()->after('promotion_id');
        });

        Schema::table('accounting', function (Blueprint $table) {
            $table->integer('product_id')->unsigned()->nullable()->after('registration_package_id');
        });
    }
}
