@extends('layouts.app')

@section('title', 'Apotekar — Početna')

@section('content')
    <div class="p-4 p-md-5 mb-4 rounded-4 text-white shadow-sm" style="background: linear-gradient(135deg, #0d5c56 0%, #0f766e 65%, #14b8a6 100%);">
        <span class="badge bg-white text-pharmacy mb-3 px-3 py-2 rounded-pill fw-semibold">
            <i class="bi bi-person-badge me-1"></i> {{ auth()->user()->puno_ime }} &middot; Apotekar
            @if ($lokacija)
                &middot; {{ $lokacija->naziv }}
            @endif
        </span>
        <h1 class="h2 fw-bold mb-2">Šta želite da uradite?</h1>
        <p class="opacity-75 mb-4">
            @if ($lokacija)
                Prodaja se automatski evidentira iz vaše lokacije: <strong>{{ $lokacija->naziv }}</strong>.
            @else
                Izaberite radnju ispod za početak.
            @endif
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('transakcijas.create', ['tip' => 'prodaja']) }}" class="btn btn-light text-pharmacy fw-semibold px-4">
                <i class="bi bi-cart-check me-1"></i> Nova prodaja
            </a>
            <a href="{{ route('transakcijas.create', ['tip' => 'rashod']) }}" class="btn btn-outline-light fw-semibold px-4">
                <i class="bi bi-dash-circle me-1"></i> Novi rashod
            </a>
            <a href="{{ route('transakcijas.create', ['tip' => 'porudzbina']) }}" class="btn btn-outline-light fw-semibold px-4">
                <i class="bi bi-bag-plus me-1"></i> Zahtev za porudžbinu
            </a>
            <a href="{{ route('robas.index') }}" class="btn btn-outline-light fw-semibold px-4">
                <i class="bi bi-search me-1"></i> Provera leka i cene
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-clock-history text-pharmacy me-2"></i>Moje poslednje transakcije</h2>
                    <a href="{{ route('transakcijas.index') }}" class="small text-pharmacy text-decoration-none">Sve</a>
                </div>
                @if ($mojeTransakcije->isEmpty())
                    <div class="card-body text-center text-muted py-5">Još uvek nemate evidentiranih transakcija.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">#</th>
                                    <th>Tip</th>
                                    <th>Datum</th>
                                    <th class="text-end pe-4"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mojeTransakcije as $t)
                                    <tr>
                                        <td class="ps-4 text-muted">#{{ $t->id }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $t->tipLabel() }}</span></td>
                                        <td class="small text-nowrap">{{ $t->datum?->format('d.m.Y. H:i') }}</td>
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
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-bag-plus text-warning me-2"></i>Moji aktivni zahtevi za porudžbinu</h2>
                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill">{{ $mojiZahtevi->count() }}</span>
                </div>
                @if ($mojiZahtevi->isEmpty())
                    <div class="card-body text-center text-muted py-5">Nemate aktivnih zahteva za porudžbinu.</div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($mojiZahtevi as $zahtev)
                            <a href="{{ route('transakcijas.show', $zahtev) }}" class="list-group-item list-group-item-action p-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold">Zahtev #{{ $zahtev->id }}</div>
                                    <div class="small text-muted">{{ $zahtev->stavkaTransakcijes->first()?->magacin?->naziv }} &middot; {{ $zahtev->datum?->format('d.m.Y. H:i') }}</div>
                                </div>
                                <span class="badge {{ $zahtev->status === 'poruceno' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }} rounded-pill">
                                    {{ $zahtev->statusLabel() }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
