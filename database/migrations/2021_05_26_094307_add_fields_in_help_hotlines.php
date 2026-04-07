<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsInHelpHotlines extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('help_hotlines', function (Blueprint $table) {
            $table->integer('priorty')->nullable()->comment('1=High; 2=Medium; 3=Low;');
            $table->text('notes')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('help_hotlines', function (Blueprint $table) {
            $table->dropColumn('priorty');
            $table->dropColumn('notes');
        });
    }
}
