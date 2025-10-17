<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddBundleIdToNeedleTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tags', function (Blueprint $table) {
            $table->integer('bundle_id')->unsigned()->nullable()->after('webinar_id');
            $table->foreign('bundle_id')->on('bundles')->references('id')->cascadeOnDelete();
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->integer('bundle_id')->unsigned()->nullable()->after('webinar_id');
            $table->foreign('bundle_id')->on('bundles')->references('id')->cascadeOnDelete();
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->integer('bundle_id')->unsigned()->nullable()->after('webinar_id');
            $table->foreign('bundle_id')->on('bundles')->references('id')->cascadeOnDelete();
        });

        Schema::table('favorites', function (Blueprint $table) {
            $table->integer('bundle_id')->unsigned()->nullable()->after('webinar_id');
            $table->foreign('bundle_id')->on('bundles')->references('id')->cascadeOnDelete();
        });

        Schema::table('special_offers', function (Blueprint $table) {
            $table->integer('bundle_id')->unsigned()->nullable()->after('webinar_id');
            $table->foreign('bundle_id')->on('bundles')->references('id')->cascadeOnDelete();
        });

        Schema::table('webinar_reviews', function (Blueprint $table) {
            DB::statement("ALTER TABLE `webinar_reviews` MODIFY COLUMN `webinar_id` int(0) UNSIGNED NULL AFTER `creator_id`");
            $table->integer('bundle_id')->unsigned()->nullable()->after('webinar_id');

            $table->foreign('bundle_id')->on('bundles')->references('id')->cascadeOnDelete();
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->integer('bundle_id')->unsigned()->nullable()->after('webinar_id');

            $table->foreign('bundle_id')->on('bundles')->references('id')->cascadeOnDelete();
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->integer('bundle_id')->unsigned()->nullable()->after('webinar_id');
        });

        Schema::table('cart', function (Blueprint $table) {
            $table->integer('bundle_id')->unsigned()->nullable()->after('webinar_id');

            $table->foreign('bundle_id')->on('bundles')->references('id')->cascadeOnDelete();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->integer('bundle_id')->unsigned()->nullable()->after('webinar_id');
        });

        Schema::table('accounting', function (Blueprint $table) {
            $table->integer('bundle_id')->unsigned()->nullable()->after('webinar_id');
        });

        Schema::table('subscribe_uses', function (Blueprint $table) {
            $table->integer('bundle_id')->unsigned()->nullable()->after('webinar_id');

            $table->foreign('bundle_id')->on('bundles')->references('id')->cascadeOnDelete();
        });
    }
}
