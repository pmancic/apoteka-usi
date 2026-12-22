@extends('layouts.app')

@php
    $meta = match ($tip) {
        'porudzbina' => [
            'title' => auth()->user()->isApotekar() ? 'Zahtev za porudžbinu' : 'Nova porudžbina',
            'desc' => 'Izaberite magacin za koji želite da pošaljete porudžbinu.',
            'icon' => 'bi-bag-plus',
            'badge' => 'bg-warning-subtle text-warning-emphasis',
        ],
        'prijem' => [
            'title' => 'Prijem robe u magacin',
            'desc' => 'Izaberite magacin u koji je pristigla roba.',
            'icon' => 'bi-arrow-down-circle',
            'badge' => 'bg-success-subtle text-success',
        ],
        'prodaja' => [
            'title' => 'Prodaja robe',
            'desc' => 'Izaberite magacin/apoteku iz koje vršite prodaju.',
            'icon' => 'bi-cart-check',
            'badge' => 'bg-primary-subtle text-primary',
        ],
        'rashod' => [
            'title' => 'Novi rashod robe',
            'desc' => 'Izaberite magacin iz kojeg želite da otpišete oštećenu ili neispravnu robu.',
            'icon' => 'bi-dash-circle',
            'badge' => 'bg-danger-subtle text-danger',
        ],
        default => [
            'title' => 'Nova transakcija',
            'desc' => 'Izaberite magacin za nastavak.',
            'icon' => 'bi-arrow-left-right',
            'badge' => 'bg-pharmacy-subtle text-pharmacy',
        ],
    };
@endphp

@section('title', $meta['title'] . ' — Izbor magacina')

@section('content')
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('transakcijas.index') }}" class="text-pharmacy text-decoration-none">Transakcije</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $meta['title'] }}</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge {{ $meta['badge'] }} rounded-pill px-3 py-2 mb-2">
                <i class="bi {{ $meta['icon'] }} me-1"></i>Korak 1 od 2: Izbor magacina
            </span>
            <h1 class="h3 fw-bold mb-1">{{ $meta['title'] }}</h1>
            <p class="text-muted mb-0">{{ $meta['desc'] }}</p>
        </div>
        <a href="{{ route('transakcijas.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Nazad
        </a>
    </div>

    <div class="row g-4">
        @forelse ($magacini as $magacin)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('transakcijas.create', ['tip' => $tip, 'magacin_id' => $magacin->id]) }}" class="text-decoration-none text-dark">
                    <div class="card shadow-sm h-100 hover-card">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="bg-pharmacy-subtle text-pharmacy rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="bi bi-building fs-4"></i>
                                </span>
                                <span class="badge bg-light text-muted border">{{ $magacin->magacin_robas_count }} artikala</span>
                            </div>

                            <h2 class="h5 fw-bold mb-2">{{ $magacin->naziv }}</h2>
                            <p class="text-muted small mb-4">
                                <i class="bi bi-geo-alt me-1 text-pharmacy"></i>{{ $magacin->adresa }}
                            </p>

                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center text-pharmacy fw-semibold small">
                                <span>Otvori za ovaj magacin</span>
                                <i class="bi bi-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body text-center py-5 text-muted">
                        Trenutno nema dostupnih magacina u sistemu.
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@endsection
