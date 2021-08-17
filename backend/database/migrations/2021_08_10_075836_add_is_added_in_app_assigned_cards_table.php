<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIsAddedInAppAssignedCardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assigned_cards', function (Blueprint $table) {
            $table->integer('is_added_in_app')->default('0')->after('card_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assigned_cards', function (Blueprint $table) {
            $table->dropColumn('is_added_in_app');
        });
    }
}
