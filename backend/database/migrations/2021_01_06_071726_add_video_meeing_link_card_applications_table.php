<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddVideoMeeingLinkCardApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('card_applications', function (Blueprint $table) {
            $table->string('video_meeting_link')->nullable()->after('meeting_status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('card_applications', function (Blueprint $table) {
            $table->dropColumn('video_meeting_link');
        });
    }
}
