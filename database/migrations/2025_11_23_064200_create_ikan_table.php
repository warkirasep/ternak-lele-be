<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ikan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kolam_id')->constrained('kolams')->onDelete('cascade');
            $table->string('jenis');
            $table->integer('jumlah');
            $table->double('berat_rata')->nullable(); // opsional
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ikan');
    }
};
