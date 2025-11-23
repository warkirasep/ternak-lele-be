<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kolams', function (Blueprint $table) {
            if (!Schema::hasColumn('kolams', 'tipe')) {
                $table->string('tipe')->nullable();
            }
            if (!Schema::hasColumn('kolams', 'ukuran')) {
                $table->string('ukuran')->nullable();
            }
            if (!Schema::hasColumn('kolams', 'volume_air')) {
                $table->decimal('volume_air', 10, 2)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('kolams', function (Blueprint $table) {
            if (Schema::hasColumn('kolams', 'tipe')) {
                $table->dropColumn('tipe');
            }
            if (Schema::hasColumn('kolams', 'ukuran')) {
                $table->dropColumn('ukuran');
            }
            if (Schema::hasColumn('kolams', 'volume_air')) {
                $table->dropColumn('volume_air');
            }
        });
    }
};

