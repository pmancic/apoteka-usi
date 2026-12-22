<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transakcijas', function (Blueprint $table) {
            $table->string('status', 20)->default('zavrseno')->change();
        });

        DB::table('transakcijas')->where('status', 'zahtev')->update(['status' => 'na_cekanju']);
        DB::table('transakcijas')->where('status', 'poruceno')->update(['status' => 'odobreno']);
        DB::table('transakcijas')->whereIn('status', ['primljeno', 'evidentirano'])->update(['status' => 'zavrseno']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('transakcijas')->where('status', 'na_cekanju')->update(['status' => 'zahtev']);
        DB::table('transakcijas')->where('status', 'odobreno')->update(['status' => 'poruceno']);
        DB::table('transakcijas')->where('status', 'odbijeno')->update(['status' => 'zahtev']);
        DB::table('transakcijas')->where('status', 'zavrseno')->update(['status' => 'evidentirano']);

        Schema::table('transakcijas', function (Blueprint $table) {
            $table->string('status', 20)->default('evidentirano')->change();
        });
    }
};
