<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAssignedCardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assigned_cards', function (Blueprint $table) {
            $table->increments('id');
            //$table->enum('assigned_type', ['individual', 'company']);
            $table->integer('user_id');
            //$table->integer('ref_model_id');
            $table->integer('card_id');
            $table->enum('status', ['active', 'inactive','blocked']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('assigned_cards');
    }
}
