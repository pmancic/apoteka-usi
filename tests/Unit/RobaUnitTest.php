<?php

namespace Tests\Unit;

use App\Models\Roba;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RobaUnitTest extends TestCase
{
    #[Test]
    public function istekao_rok_proverava_da_li_je_datum_istekao(): void
    {
        $istekaoLek = new Roba(['rok_trajanja' => Carbon::now()->subDays(5)]);
        $vazeciLek = new Roba(['rok_trajanja' => Carbon::now()->addDays(60)]);

        $this->assertTrue($istekaoLek->istekaoRok());
        $this->assertFalse($vazeciLek->istekaoRok());
    }
}
