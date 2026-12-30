<?php

namespace Tests\Unit;

use App\Models\Zaposleni;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ZaposleniUnitTest extends TestCase
{
    #[Test]
    public function dozvoljeni_tipovi_transakcija_odgovaraju_ulozi(): void
    {
        $magacioner = new Zaposleni(['uloga' => 'magacioner']);
        $apotekar = new Zaposleni(['uloga' => 'apotekar']);
        $magistar = new Zaposleni(['uloga' => 'magistar_farmacije']);

        $this->assertTrue($magacioner->mozeTipTransakcije('prijem'));
        $this->assertFalse($magacioner->mozeTipTransakcije('prodaja'));

        $this->assertTrue($apotekar->mozeTipTransakcije('rashod'));
        $this->assertFalse($magistar->mozeTipTransakcije('prijem'));
    }
}
