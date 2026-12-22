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
        Schema::table('robas', function (Blueprint $table) {
            $table->decimal('cena', 10, 2)->default(0)->after('opis');
            $table->date('rok_trajanja')->nullable()->after('cena');
            $table->unsignedInteger('min_kolicina')->default(10)->after('rok_trajanja');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('robas', function (Blueprint $table) {
            $table->dropColumn(['cena', 'rok_trajanja', 'min_kolicina']);
        });
    }
};
