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
        Schema::create('reader_vocabs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reader_id');
            $table->foreignId('user_id');
            $table->string('vocab')->nullable();
            $table->integer('correct')->default(0);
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
        Schema::dropIfExists('reader_vocabs');
    }
};
