@extends('layouts.app')

@section('title', 'Izveštaj #' . $izvestaj->id)

@section('content')
    @php
        $tipBadge = match ($izvestaj->tip) {
            'prijem' => ['class' => 'bg-success-subtle text-success', 'label' => 'Prijem', 'icon' => 'bi-arrow-down-circle'],
            'prodaja' => ['class' => 'bg-primary-subtle text-primary', 'label' => 'Prodaja', 'icon' => 'bi-cart-check'],
            'rashod' => ['class' => 'bg-danger-subtle text-danger', 'label' => 'Rashod', 'icon' => 'bi-dash-circle'],
            default => ['class' => 'bg-secondary-subtle text-secondary', 'label' => ucfirst($izvestaj->tip), 'icon' => 'bi-circle'],
        };
    @endphp

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('izvestajs.index') }}" class="text-pharmacy text-decoration-none">Izveštaji</a></li>
            <li class="breadcrumb-item active" aria-current="page">Izveštaj #{{ $izvestaj->id }}</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <h1 class="h3 fw-bold mb-0">Izveštaj #{{ $izvestaj->id }}</h1>
            <span class="badge {{ $tipBadge['class'] }} rounded-pill px-3 py-2">
                <i class="bi {{ $tipBadge['icon'] }} me-1"></i>{{ $tipBadge['label'] }}
            </span>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('izvestajs.edit', $izvestaj) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil me-1"></i> Izmeni
            </a>
            <form action="{{ route('izvestajs.destroy', $izvestaj) }}" method="POST" class="m-0" onsubmit="return confirm('Obrisati ovaj izveštaj?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-trash me-1"></i> Obriši
                </button>
            </form>
            <a href="{{ route('izvestajs.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Nazad na listu
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card shadow-sm">
                <div class="card-header py-3">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-file-earmark-text text-pharmacy me-2"></i>Detalji izveštaja
                    </h2>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3 mb-4 pb-3 border-bottom">
                        <div class="col-sm-4">
                            <div class="text-muted small mb-1">Datum i vreme</div>
                            <div class="fw-semibold">{{ $izvestaj->datum?->format('d.m.Y. H:i') ?? '—' }}</div>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-muted small mb-1">Tip izveštaja</div>
                            <div>
                                <span class="badge {{ $tipBadge['class'] }} rounded-pill px-3">
                                    <i class="bi {{ $tipBadge['icon'] }} me-1"></i>{{ $tipBadge['label'] }}
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-muted small mb-1">Zaposleni</div>
                            <div class="fw-semibold">
                                @if ($izvestaj->zaposleni)
                                    {{ $izvestaj->zaposleni->ime }} {{ $izvestaj->zaposleni->prezime }}
                                    <div class="small text-muted fw-normal">{{ str_replace('_', ' ', ucfirst($izvestaj->zaposleni->uloga)) }}</div>
                                @else
                                    ID: {{ $izvestaj->zaposleni_id }}
                                @endif
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="text-muted small mb-2">Opis</div>
                        <p class="mb-0" style="white-space: pre-line;">{{ $izvestaj->opis }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
