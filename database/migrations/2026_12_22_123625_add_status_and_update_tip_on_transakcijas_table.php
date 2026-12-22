<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transakcijas', function (Blueprint $table) {
            $table->string('tip', 30)->change();
            $table->string('status', 20)->default('evidentirano')->after('tip');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transakcijas', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->enum('tip', ['prijem', 'prodaja', 'rashod'])->change();
        });
    }
};
