<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIsPhoneVerifiedIsOtpIsVerifiedUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('is_phone_verified')->default('0')->after('phone');
            $table->string('is_otp')->default('1')->after('is_phone_verified');
            $table->string('is_verified')->default('0')->after('status');
            $table->date('verified_date')->nullable()->after('is_verified');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_phone_verified');
            $table->dropColumn('is_otp');
            $table->dropColumn('is_verified');
            $table->dropColumn('verified_date');
        });
    }
}
