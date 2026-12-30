<?php

namespace Tests\Unit;

use App\Models\Roba;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RobaUnitTest extends TestCase
{
    #[Test]
    public function istekao_rok_returns_true_only_for_past_dates(): void
    {
        $istekao = new Roba(['rok_trajanja' => Carbon::now()->subDays(5)]);
        $vazeci = new Roba(['rok_trajanja' => Carbon::now()->addDays(60)]);
        $bezRoka = new Roba(['rok_trajanja' => null]);

        $this->assertTrue($istekao->istekaoRok());
        $this->assertFalse($vazeci->istekaoRok());
        $this->assertFalse($bezRoka->istekaoRok());
    }

    #[Test]
    public function uskoro_istice_detects_items_expiring_within_threshold(): void
    {
        $uskoro = new Roba(['rok_trajanja' => Carbon::now()->addDays(15)]);
        $daleko = new Roba(['rok_trajanja' => Carbon::now()->addDays(90)]);
        $vecIstekao = new Roba(['rok_trajanja' => Carbon::now()->subDays(2)]);

        $this->assertTrue($uskoro->uskoroIstice(30));
        $this->assertFalse($daleko->uskoroIstice(30));
        $this->assertFalse($vecIstekao->uskoroIstice(30));
    }
}
