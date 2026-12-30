<?php

namespace Tests\Unit;

use App\Models\Transakcija;
use App\Models\Zaposleni;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class TransakcijaUnitTest extends TestCase
{
    #[Test]
    public function status_label_returns_expected_descriptions(): void
    {
        $this->assertSame('Na čekanju (čeka odobrenje)', (new Transakcija(['status' => 'na_cekanju']))->statusLabel());
        $this->assertSame('Odobreno (čeka prijem)', (new Transakcija(['status' => 'odobreno']))->statusLabel());
        $this->assertSame('Odbijeno', (new Transakcija(['status' => 'odbijeno']))->statusLabel());
        $this->assertSame('Završeno', (new Transakcija(['status' => 'zavrseno']))->statusLabel());
    }

    #[Test]
    public function finished_or_rejected_orders_cannot_be_edited(): void
    {
        $magistar = new Zaposleni(['uloga' => 'magistar_farmacije']);
        $apotekar = new Zaposleni(['uloga' => 'apotekar']);

        $naCekanju = new Transakcija(['tip' => 'porudzbina', 'status' => 'na_cekanju']);
        $odobreno = new Transakcija(['tip' => 'porudzbina', 'status' => 'odobreno']);
        $odbijeno = new Transakcija(['tip' => 'porudzbina', 'status' => 'odbijeno']);
        $zavrseno = new Transakcija(['tip' => 'porudzbina', 'status' => 'zavrseno']);

        $this->assertTrue($naCekanju->mozeIzmeniti($apotekar));
        $this->assertFalse($odobreno->mozeIzmeniti($apotekar));
        $this->assertTrue($odobreno->mozeIzmeniti($magistar));
        $this->assertFalse($odbijeno->mozeIzmeniti($magistar));
        $this->assertFalse($zavrseno->mozeIzmeniti($magistar));
        $this->assertFalse($zavrseno->mozeObrisati($magistar));
    }
}
