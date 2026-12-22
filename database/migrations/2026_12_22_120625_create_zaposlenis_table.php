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
        Schema::create('zaposlenis', function (Blueprint $table) {
            $table->id();
            $table->string('ime', 100);
            $table->string('prezime', 100);
            $table->string('username', 100)->unique();
            $table->string('password');
            $table->enum('uloga', ['magacioner', 'apotekar', 'magistar_farmacije']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zaposlenis');
    }
};
