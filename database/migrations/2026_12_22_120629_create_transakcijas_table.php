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

        Schema::create('transakcijas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zaposleni_id')->constrained();
            $table->dateTime('datum');
            $table->enum('tip', ['prijem', 'prodaja', 'rashod']);
            $table->text('razlog')->nullable();
            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transakcijas');
    }
};
