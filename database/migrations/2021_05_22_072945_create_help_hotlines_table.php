<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHelpHotlinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('help_hotlines', function (Blueprint $table) {
            $table->id();
            $table->string('detail')->nullable();
            $table->string('phone_number');
            $table->unsignedBigInteger('user_id');
            $table->integer('type')->nullable()->comment('0=question about my bill; 1=procedure questions; 2=schedule appointment; 3=others');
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
        Schema::dropIfExists('help_hotlines');
    }
}
