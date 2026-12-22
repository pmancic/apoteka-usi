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
        Schema::disableForeignKeyConstraints();

        Schema::create('stavka_transakcijes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transakcija_id')->constrained();
            $table->foreignId('magacin_id')->constrained();
            $table->foreignId('roba_id')->constrained();
            $table->decimal('cena', 10, 2);
            $table->unsignedInteger('kolicina');
            $table->unique(['transakcija_id', 'magacin_id', 'roba_id']);
            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stavka_transakcijes');
    }
};
