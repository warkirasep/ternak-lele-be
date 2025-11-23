<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('kolams', 'peternak_id')) {
            Schema::table('kolams', function (Blueprint $table) {
                $table->foreignId('peternak_id')->nullable()->constrained('peternaks')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('kolams', 'peternak_id')) {
            Schema::table('kolams', function (Blueprint $table) {
                $table->dropForeign(['peternak_id']);
                $table->dropColumn('peternak_id');
            });
        }
    }
};

