<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsInUsersAndHelpHotlinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('picture')->nullable();
        });

        Schema::table('help_hotlines', function (Blueprint $table) {
            $table->integer('status')->default(0)->comment('0=pending; 1=approved; 2=rejected;');
            $table->unsignedBigInteger('status_changed_by')->nullable();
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
            $table->dropColumn('picture');
        });

        Schema::table('help_hotlines', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropColumn('status_changed_by');
        });
    }
}
