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

        Schema::create('magacin_robas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('magacin_id')->constrained();
            $table->foreignId('roba_id')->constrained();
            $table->unsignedInteger('kolicina')->default(0);
            $table->unique(['magacin_id', 'roba_id']);
            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('magacin_robas');
    }
};
