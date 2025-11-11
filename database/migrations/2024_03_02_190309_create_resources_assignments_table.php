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
        Schema::create('resources_assignments', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('cid')->nullable();
            $table->string('level')->nullable();
            $table->integer('attempt')->default(0);
            $table->string('words')->default(0);
            $table->string('start')->nullable();
            $table->integer('score')->default(0);
            $table->string('end')->nullable();
            $table->integer('resource_type')->default(0);
            $table->integer('passing')->default(0);
            $table->integer('randomize')->default(0);
            $table->integer('questions')->default(0);
            $table->string('thr_id')->nullable();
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
        Schema::dropIfExists('resources_assignments');
    }
};
