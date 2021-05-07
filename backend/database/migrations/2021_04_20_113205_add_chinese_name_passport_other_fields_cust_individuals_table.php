<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddChineseNamePassportOtherFieldsCustIndividualsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cust_individuals', function (Blueprint $table) {
            $table->string('chinese_name')->nullable()->after('gender');
            $table->string('id_passport')->nullable()->after('chinese_name');
            $table->date('expiry_date')->nullable()->after('id_passport');
            $table->string('fund_source')->nullable()->after('expiry_date');
            $table->string('occupation_industry')->nullable()->after('fund_source');
            $table->string('occupation_position')->nullable()->after('occupation_industry');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cust_individuals', function (Blueprint $table) {
            $table->dropColumn('chinese_name');
            $table->dropColumn('id_passport');
            $table->dropColumn('expiry_date');
            $table->dropColumn('fund_source');
            $table->dropColumn('occupation_industry');
            $table->dropColumn('occupation_position');
        });
    }
}
