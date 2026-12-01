<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddListingSearchIndexes extends Migration
{
    public function up()
    {
        Schema::table('directory_location', function (Blueprint $table) {
            $table->index('directory_id', 'listing_search_location_directory_idx');
            $table->index('city_name', 'listing_search_location_city_idx');
        });

        Schema::table('directory_category', function (Blueprint $table) {
            $table->index('directory_id', 'listing_search_category_directory_idx');
        });

        Schema::table('directory_sub_category', function (Blueprint $table) {
            $table->index('directory_id', 'listing_search_subcategory_directory_idx');
        });

        Schema::table('directory_tags', function (Blueprint $table) {
            $table->index('directory_id', 'listing_search_tags_directory_idx');
        });

        Schema::table('directory_media_trademarks_image', function (Blueprint $table) {
            $table->index('directory_id', 'listing_search_trademark_directory_idx');
            $table->index('trademark_id', 'listing_search_trademark_id_idx');
        });

        Schema::table('advertisement_questions', function (Blueprint $table) {
            $table->index('company_id', 'listing_search_question_company_idx');
        });
    }

    public function down()
    {
        Schema::table('directory_location', function (Blueprint $table) {
            $table->dropIndex('listing_search_location_directory_idx');
            $table->dropIndex('listing_search_location_city_idx');
        });

        Schema::table('directory_category', function (Blueprint $table) {
            $table->dropIndex('listing_search_category_directory_idx');
        });

        Schema::table('directory_sub_category', function (Blueprint $table) {
            $table->dropIndex('listing_search_subcategory_directory_idx');
        });

        Schema::table('directory_tags', function (Blueprint $table) {
            $table->dropIndex('listing_search_tags_directory_idx');
        });

        Schema::table('directory_media_trademarks_image', function (Blueprint $table) {
            $table->dropIndex('listing_search_trademark_directory_idx');
            $table->dropIndex('listing_search_trademark_id_idx');
        });

        Schema::table('advertisement_questions', function (Blueprint $table) {
            $table->dropIndex('listing_search_question_company_idx');
        });
    }
}
