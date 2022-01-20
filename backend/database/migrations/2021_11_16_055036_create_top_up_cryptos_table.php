<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTopUpCryptosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('top_up_cryptos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('type');
            $table->string('crypto_network');
            $table->string('receiving_address');
            $table->integer('card_id');
            $table->integer('user_id');
            $table->double('amount');
            $table->double('service_charge');
            $table->double('service_charges_value');
            $table->double('amount_received');
            $table->double('amount_received_usd');
            $table->string('transaction_hash');
            $table->string('sending_wallet_address');
            $table->integer('is_saved')->default('0');
            $table->string('name')->nullable();
            $table->enum('verification_status', ['new','verified','rejected']);
            $table->enum('top_up_status', ['Wait for Process','To Process','Completed']);
            $table->text('reason');
            $table->datetime("sgt_time");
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
        Schema::dropIfExists('top_up_cryptos');
    }
}
