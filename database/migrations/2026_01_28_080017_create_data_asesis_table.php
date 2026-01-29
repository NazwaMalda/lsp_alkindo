<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('data_asesis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('klasifikasi');
            $table->string('subklasifikasi');
            $table->string('skema_jabker'); 
            $table->integer('jenjang');
            $table->date('masa_berlaku');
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
        Schema::dropIfExists('data_asesis');
    }
};
