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
        Schema::create('sentences', function (Blueprint $table) {
//            $table->id();
//            $table->integer('period');
//            $table->integer('week');
//            $table->integer('envelope_id')->nullable()->default(null);
//            $table->integer('bloc');
//            $table->integer('notion_id');
//            $table->string('value');
//            $table->boolean('is_stored')->default(false);
//            $table->timestamps();

            $table->id();
            $table->string('value');
            $table->integer('bloc_id');
            $table->integer('notion_id'); // TODO DELETE THAT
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
        Schema::dropIfExists('sentences');
    }
};
