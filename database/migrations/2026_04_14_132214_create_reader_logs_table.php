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
        Schema::create('reader_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reader_id');
            $table->foreignId('user_id');
            $table->text('title')->nullable();
            $table->text('review')->nullable();
            $table->text('learned')->nullable();
            $table->text('recommendation')->nullable();
            $table->text('vocabulary')->nullable();
            $table->string('like')->nullable();
            $table->string('recommend')->nullable();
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
        Schema::dropIfExists('reader_logs');
    }
};
