<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('kolams')) {
            return;
        }

        Schema::create('kolams', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->double('panjang');
            $table->double('lebar');
            $table->double('kedalaman');
            $table->integer('kapasitas');
            $table->foreignId('peternak_id')->constrained('peternaks')->onDelete('cascade');
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kolams');
    }
};
