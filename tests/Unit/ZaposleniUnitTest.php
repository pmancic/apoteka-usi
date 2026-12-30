<?php

namespace Tests\Unit;

use App\Models\Zaposleni;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ZaposleniUnitTest extends TestCase
{
    #[Test]
    public function dozvoljeni_tipovi_transakcija_match_role_permissions(): void
    {
        $magacioner = new Zaposleni(['uloga' => 'magacioner']);
        $apotekar = new Zaposleni(['uloga' => 'apotekar']);
        $magistar = new Zaposleni(['uloga' => 'magistar_farmacije']);

        $this->assertSame(['prijem'], $magacioner->dozvoljeniTipoviTransakcija());
        $this->assertSame(['prodaja', 'rashod', 'porudzbina'], $apotekar->dozvoljeniTipoviTransakcija());
        $this->assertSame(['porudzbina', 'prodaja', 'rashod'], $magistar->dozvoljeniTipoviTransakcija());

        $this->assertFalse($magistar->mozeTipTransakcije('prijem'));
        $this->assertTrue($magacioner->mozeTipTransakcije('prijem'));
        $this->assertTrue($apotekar->mozeTipTransakcije('rashod'));
    }

    #[Test]
    public function uloga_label_formats_serbian_role_names(): void
    {
        $this->assertSame('Magacioner', (new Zaposleni(['uloga' => 'magacioner']))->ulogaLabel());
        $this->assertSame('Apotekar', (new Zaposleni(['uloga' => 'apotekar']))->ulogaLabel());
        $this->assertSame('Magistar farmacije', (new Zaposleni(['uloga' => 'magistar_farmacije']))->ulogaLabel());
    }
}
