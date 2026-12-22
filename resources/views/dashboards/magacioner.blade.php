@extends('layouts.app')

@section('title', 'Magacioner — Početna')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-pharmacy-subtle text-pharmacy rounded-pill px-3 py-2 mb-2">
                <i class="bi bi-box-seam me-1"></i> {{ auth()->user()->puno_ime }} &middot; Magacioner
            </span>
            <h1 class="h3 fw-bold mb-1">Upravljanje prijemom i porudžbinama</h1>
            <p class="text-muted mb-0">Potvrdite zahteve apotekara i evidentirajte pristiglu robu po magacinima.</p>
        </div>
        <a href="{{ route('transakcijas.create', ['tip' => 'prijem']) }}" class="btn btn-pharmacy px-4">
            <i class="bi bi-arrow-down-circle me-1"></i> Novi prijem robe
        </a>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-hourglass-split text-warning me-2"></i>Zahtevi apotekara za potvrdu</h2>
                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill">{{ $zahteviZaPotvrdu->count() }}</span>
                </div>
                @if ($zahteviZaPotvrdu->isEmpty())
                    <div class="card-body text-center text-muted py-5">
                        <i class="bi bi-check2-all fs-2 d-block mb-2 text-success"></i>
                        Nema novih zahteva koji čekaju potvrdu.
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($zahteviZaPotvrdu as $zahtev)
                            <div class="list-group-item p-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                                <div>
                                    <div class="fw-semibold">
                                        Zahtev #{{ $zahtev->id }}
                                        <span class="text-muted fw-normal small">&middot; {{ $zahtev->stavkaTransakcijes->first()?->magacin?->naziv ?? 'Magacin' }}</span>
                                    </div>
                                    <div class="small text-muted">
                                        Poslao: {{ $zahtev->zaposleni?->puno_ime }} &middot; {{ $zahtev->datum?->format('d.m.Y. H:i') }} &middot; {{ $zahtev->stavkaTransakcijes->count() }} stavki
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('transakcijas.show', $zahtev) }}" class="btn btn-outline-secondary btn-sm">Detalji</a>
                                    <form action="{{ route('transakcijas.potvrdi', $zahtev) }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-warning text-dark btn-sm">Potvrdi</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-truck text-success me-2"></i>Porudžbine koje čekaju prijem</h2>
                    <span class="badge bg-success-subtle text-success rounded-pill">{{ $porudzbineZaPrijem->count() }}</span>
                </div>
                @if ($porudzbineZaPrijem->isEmpty())
                    <div class="card-body text-center text-muted py-5">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Trenutno nema porudžbina na čekanju.
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($porudzbineZaPrijem as $porudzbina)
                            <div class="list-group-item p-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                                <div>
                                    <div class="fw-semibold">
                                        Porudžbina #{{ $porudzbina->id }}
                                        <span class="text-muted fw-normal small">&middot; {{ $porudzbina->stavkaTransakcijes->first()?->magacin?->naziv ?? 'Magacin' }}</span>
                                    </div>
                                    <div class="small text-muted">
                                        {{ $porudzbina->datum?->format('d.m.Y. H:i') }} &middot; {{ $porudzbina->stavkaTransakcijes->count() }} stavki
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('transakcijas.show', $porudzbina) }}" class="btn btn-outline-secondary btn-sm">Detalji</a>
                                    <form action="{{ route('transakcijas.prijem', $porudzbina) }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">Primi robu</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header py-3">
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-building text-pharmacy me-2"></i>Magacini — brzi prijem robe</h2>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                @foreach ($magacini as $magacin)
                    <div class="col-md-4">
                        <div class="border rounded-3 p-3 h-100 d-flex flex-column">
                            <div class="fw-bold mb-1">{{ $magacin->naziv }}</div>
                            <div class="small text-muted mb-3">{{ $magacin->adresa }}</div>
                            <div class="mt-auto d-flex gap-2">
                                <a href="{{ route('transakcijas.create', ['tip' => 'prijem', 'magacin_id' => $magacin->id]) }}" class="btn btn-pharmacy btn-sm flex-grow-1">
                                    Prijem robe
                                </a>
                                <a href="{{ route('magacins.show', $magacin) }}" class="btn btn-outline-secondary btn-sm">
                                    Zalihe
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
