<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSupportTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Schema::dropIfExists('support_ticket');
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->string('ticket_id');
            $table->text('category');
            $table->text('comments');
            $table->text('handled_by');
            $table->enum('status', ['open','inprogress','onhold','close']);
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
        Schema::dropIfExists('support_tickets');
    }
}
