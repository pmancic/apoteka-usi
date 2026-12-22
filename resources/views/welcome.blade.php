@extends('layouts.app')

@section('title', 'Početna')

@section('content')
    <div class="p-4 p-md-5 mb-4 rounded-4 text-white shadow-sm" style="background: linear-gradient(135deg, #0d5c56 0%, #0f766e 60%, #14b8a6 100%);">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-white text-pharmacy mb-3 px-3 py-2 rounded-pill fw-semibold">
                    <i class="bi bi-person-badge me-1"></i> {{ auth()->user()->puno_ime }} &middot; {{ auth()->user()->ulogaLabel() }}
                </span>
                <h1 class="display-6 fw-bold mb-2">Sistem za upravljanje apotekom</h1>
                <p class="lead mb-4 opacity-75">
                    Praćenje zaliha, rokova trajanja, porudžbina, prijema, prodaje, rashoda i izveštaja.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    @foreach (auth()->user()->dozvoljeniTipoviTransakcija() as $tip)
                        @php
                            $action = match ($tip) {
                                'porudzbina' => ['label' => 'Nova porudžbina', 'icon' => 'bi-bag-plus'],
                                'prijem' => ['label' => 'Prijem robe', 'icon' => 'bi-arrow-down-circle'],
                                'prodaja' => ['label' => 'Prodaja robe', 'icon' => 'bi-cart-check'],
                                'rashod' => ['label' => 'Rashod robe', 'icon' => 'bi-dash-circle'],
                            };
                        @endphp
                        <a href="{{ route('transakcijas.create', ['tip' => $tip]) }}" class="btn {{ $loop->first ? 'btn-light text-pharmacy' : 'btn-outline-light' }} fw-semibold">
                            <i class="bi {{ $action['icon'] }} me-1"></i> {{ $action['label'] }}
                        </a>
                    @endforeach
                    @if (auth()->user()->isMagistar())
                        <a href="{{ route('izvestajs.index') }}" class="btn btn-outline-light fw-semibold">
                            <i class="bi bi-graph-up-arrow me-1"></i> Analiza i izveštaji
                        </a>
                    @endif
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-flex justify-content-center">
                <div class="bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 170px; height: 170px;">
                    <i class="bi bi-capsule-pill" style="font-size: 4.5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold text-uppercase">Artikli / Magacini</span>
                        <span class="bg-pharmacy-subtle text-pharmacy rounded-3 p-2"><i class="bi bi-box-seam"></i></span>
                    </div>
                    <div class="h4 fw-bold mb-0">{{ $ukupnoArtikala }} <span class="text-muted fw-normal fs-6">/ {{ $ukupnoMagacina }} mag.</span></div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold text-uppercase">Prodaja (ovaj mesec)</span>
                        <span class="bg-primary-subtle text-primary rounded-3 p-2"><i class="bi bi-cart-check"></i></span>
                    </div>
                    <div class="h4 fw-bold mb-0">{{ number_format($prodajaMesec, 2, ',', '.') }} <span class="fs-6 fw-normal text-muted">RSD</span></div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold text-uppercase">Rashodi (ovaj mesec)</span>
                        <span class="bg-danger-subtle text-danger rounded-3 p-2"><i class="bi bi-dash-circle"></i></span>
                    </div>
                    <div class="h4 fw-bold mb-0">{{ number_format($rashodMesec, 2, ',', '.') }} <span class="fs-6 fw-normal text-muted">RSD</span></div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold text-uppercase">Aktivne porudžbine</span>
                        <span class="bg-warning-subtle text-warning-emphasis rounded-3 p-2"><i class="bi bi-bag-plus"></i></span>
                    </div>
                    <div class="h4 fw-bold mb-0">
                        <a href="{{ route('transakcijas.index', ['tip' => 'porudzbina', 'status' => 'odobreno']) }}" class="text-decoration-none text-dark">
                            {{ $aktivnePorudzbine }}
                        </a>
                        <span class="fs-6 fw-normal text-muted">čeka prijem</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-hourglass-split text-warning me-2"></i>Porudžbine apotekara koje čekaju vaše odobrenje</h2>
            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill">{{ $zahteviZaPotvrdu->count() }}</span>
        </div>
        @if ($zahteviZaPotvrdu->isEmpty())
            <div class="card-body text-center text-muted py-4">Nema zahteva na čekanju.</div>
        @else
            <div class="list-group list-group-flush">
                @foreach ($zahteviZaPotvrdu as $zahtev)
                    <div class="list-group-item p-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                        <div>
                            <div class="fw-semibold">Porudžbina #{{ $zahtev->id }} <span class="text-muted fw-normal small">&middot; {{ $zahtev->stavkaTransakcijes->first()?->magacin?->naziv }}</span></div>
                            <div class="small text-muted">{{ $zahtev->zaposleni?->puno_ime }} &middot; {{ $zahtev->datum?->format('d.m.Y. H:i') }} &middot; {{ $zahtev->stavkaTransakcijes->count() }} stavki</div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('transakcijas.show', $zahtev) }}" class="btn btn-outline-secondary btn-sm">Detalji</a>
                            <form action="{{ route('transakcijas.odobri', $zahtev) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">Odobri</button>
                            </form>
                            <form action="{{ route('transakcijas.odbij', $zahtev) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm">Odbij</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-exclamation-triangle text-warning me-2"></i>Upozorenje: niske zalihe</h2>
                    <a href="{{ route('robas.index', ['filter' => 'nisko']) }}" class="small text-pharmacy text-decoration-none">Prikaži sve</a>
                </div>
                @if ($niskeZalihe->isEmpty())
                    <div class="card-body text-center text-muted py-4">Sve zalihe su iznad minimalnog praga.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Artikal</th>
                                    <th>Magacin</th>
                                    <th class="text-end pe-3">Stanje / Min</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($niskeZalihe as $stanje)
                                    <tr>
                                        <td class="ps-3">
                                            <a href="{{ route('robas.show', $stanje->roba) }}" class="fw-semibold text-dark text-decoration-none">{{ $stanje->roba?->naziv }}</a>
                                            <div class="small text-muted font-monospace">{{ $stanje->roba?->sifra }}</div>
                                        </td>
                                        <td class="small text-muted">{{ $stanje->magacin?->naziv }}</td>
                                        <td class="text-end pe-3">
                                            <span class="badge {{ $stanje->kolicina === 0 ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning-emphasis' }} rounded-pill">
                                                {{ $stanje->kolicina }} / {{ $stanje->roba?->min_kolicina }} kom
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-calendar-x text-danger me-2"></i>Upozorenje: rok trajanja</h2>
                    <a href="{{ route('robas.index', ['filter' => 'rok']) }}" class="small text-pharmacy text-decoration-none">Prikaži sve</a>
                </div>
                @if ($rizicanRok->isEmpty())
                    <div class="card-body text-center text-muted py-4">Nema artikala kojima uskoro ističe rok trajanja.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Artikal</th>
                                    <th class="text-end">Ukupno</th>
                                    <th class="text-end pe-3">Rok trajanja</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rizicanRok as $artikal)
                                    <tr>
                                        <td class="ps-3">
                                            <a href="{{ route('robas.show', $artikal) }}" class="fw-semibold text-dark text-decoration-none">{{ $artikal->naziv }}</a>
                                            <div class="small text-muted font-monospace">{{ $artikal->sifra }}</div>
                                        </td>
                                        <td class="text-end small">{{ (int) ($artikal->magacin_robas_sum_kolicina ?? 0) }} kom</td>
                                        <td class="text-end pe-3">
                                            @if ($artikal->istekaoRok())
                                                <span class="badge bg-danger rounded-pill">Istekao ({{ $artikal->rok_trajanja->format('d.m.Y.') }})</span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill">{{ $artikal->rok_trajanja->format('d.m.Y.') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-clock-history text-pharmacy me-2"></i>Poslednje transakcije</h2>
            <a href="{{ route('transakcijas.index') }}" class="small text-pharmacy text-decoration-none">Sve transakcije</a>
        </div>
        @if ($poslednjeTransakcije->isEmpty())
            <div class="card-body text-center text-muted py-4">Još uvek nema transakcija.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Datum</th>
                            <th>Tip</th>
                            <th>Zaposleni</th>
                            <th class="text-end">Stavki</th>
                            <th class="text-end">Iznos</th>
                            <th class="text-end pe-4"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($poslednjeTransakcije as $t)
                            <tr>
                                <td class="ps-4 text-muted">#{{ $t->id }}</td>
                                <td class="text-nowrap">{{ $t->datum?->format('d.m.Y. H:i') }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $t->tipLabel() }}</span></td>
                                <td>{{ $t->zaposleni?->puno_ime }}</td>
                                <td class="text-end">{{ $t->stavkaTransakcijes->count() }}</td>
                                <td class="text-end text-nowrap fw-semibold">{{ number_format($t->ukupnaVrednost(), 2, ',', '.') }} RSD</td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('transakcijas.show', $t) }}" class="btn btn-outline-secondary btn-sm">Detalji</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

