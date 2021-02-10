<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCardApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('card_applications', function (Blueprint $table) {
            $table->increments('id');
            $table->enum('application_type', ['individual', 'company']);
            //$table->integer('ref_model_id');
            $table->integer('user_id');
            $table->string('ref_no');
            $table->date('application_date');
            $table->datetime('meeting_time_from');
           // $table->datetime('meeting_time_to');
            $table->integer('time_slot_id')->default('0');
            $table->integer('no_of_cards')->default('1');
            $table->enum('meeting_status', ['pending','confirm', 'done','cancelled']);
            $table->enum('status', ['submitted','inprogress', 'success','reject']);
            $table->string('remarks')->nullable();;
            $table->string('notes')->nullable();;
            $table->tinyInteger('step_id')->default('0');
            $table->tinyInteger('is_completed')->default('0');
            $table->date('completion_date')->nullable();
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
        Schema::dropIfExists('card_applications');
    }
}
