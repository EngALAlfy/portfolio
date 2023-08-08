<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCVSTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('c_v_s', function (Blueprint $table) {
            $table->id();
            $table->text('about')->nullable();
            $table->string('job_title' , 100)->nullable();
            $table->string('name' , 100);
            $table->string('slug' , 100);
            $table->string('user_name' , 100)->nullable();
            $table->string('photo')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('phone' , 100)->nullable();
            $table->string('website')->nullable();
            $table->boolean('rtl')->default(false);
            $table->boolean('is_marraied')->default(false);
            $table->boolean('have_car')->default(false);
            $table->boolean('have_driving_licence')->default(false);

            $table->string('twitter')->nullable();
            $table->string('facebook')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('github')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('stackoverflow')->nullable();

            $table->integer('user_id')->nullable();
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
        Schema::dropIfExists('c_v_s');
    }
}
