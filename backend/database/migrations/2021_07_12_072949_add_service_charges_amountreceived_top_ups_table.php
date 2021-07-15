<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddServiceChargesAmountreceivedTopUpsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('top_ups', function (Blueprint $table) {
            $table->double('service_charge')->after('amount');
            $table->double('service_charges_value')->after('service_charge');
            $table->double('amount_received')->after('service_charge');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('top_ups', function (Blueprint $table) {
            $table->dropColumn('service_charge');
            $table->dropColumn('service_charges_value');
            $table->dropColumn('amount_received');
        });
    }
}
