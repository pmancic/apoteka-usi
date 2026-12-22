@extends('layouts.app')

@section('title', 'Transakcija #' . $transakcija->id)

@section('content')
    @php
        $tipBadge = match ($transakcija->tip) {
            'prijem' => ['class' => 'bg-success-subtle text-success', 'label' => 'Prijem', 'icon' => 'bi-arrow-down-circle'],
            'prodaja' => ['class' => 'bg-primary-subtle text-primary', 'label' => 'Prodaja', 'icon' => 'bi-cart-check'],
            'rashod' => ['class' => 'bg-danger-subtle text-danger', 'label' => 'Rashod', 'icon' => 'bi-dash-circle'],
            default => ['class' => 'bg-secondary-subtle text-secondary', 'label' => ucfirst($transakcija->tip), 'icon' => 'bi-circle'],
        };
    @endphp

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('transakcijas.index') }}" class="text-pharmacy text-decoration-none">Transakcije</a></li>
            <li class="breadcrumb-item active" aria-current="page">Transakcija #{{ $transakcija->id }}</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <h1 class="h3 fw-bold mb-0">Transakcija #{{ $transakcija->id }}</h1>
            <span class="badge {{ $tipBadge['class'] }} rounded-pill px-3 py-2">
                <i class="bi {{ $tipBadge['icon'] }} me-1"></i>{{ $tipBadge['label'] }}
            </span>
        </div>
        <a href="{{ route('transakcijas.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Nazad na listu
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-info-circle text-pharmacy me-2"></i>Detalji transakcije
                    </h2>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">Datum</dt>
                        <dd class="col-sm-8">{{ $transakcija->datum?->format('d.m.Y. H:i') ?? '—' }}</dd>

                        <dt class="col-sm-4 text-muted">Tip</dt>
                        <dd class="col-sm-8">{{ $tipBadge['label'] }}</dd>

                        <dt class="col-sm-4 text-muted">Zaposleni</dt>
                        <dd class="col-sm-8">
                            @if ($transakcija->zaposleni)
                                <span class="fw-semibold">{{ $transakcija->zaposleni->ime }} {{ $transakcija->zaposleni->prezime }}</span>
                                <div class="small text-muted">{{ str_replace('_', ' ', ucfirst($transakcija->zaposleni->uloga)) }}</div>
                            @else
                                ID: {{ $transakcija->zaposleni_id }}
                            @endif
                        </dd>

                        <dt class="col-sm-4 text-muted">Razlog</dt>
                        <dd class="col-sm-8 mb-0">{{ $transakcija->razlog ?: 'Nije unet razlog.' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-list-ul text-pharmacy me-2"></i>Stavke transakcije
                    </h2>
                    <span class="badge bg-pharmacy-subtle text-pharmacy rounded-pill">{{ $transakcija->stavkaTransakcijes->count() }}</span>
                </div>

                @if ($transakcija->stavkaTransakcijes->isEmpty())
                    <div class="card-body text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Nema zavedenih stavki za ovu transakciju.
                    </div>
                @else
                    @php
                        $ukupno = 0;
                    @endphp
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Roba</th>
                                    <th>Magacin</th>
                                    <th class="text-end">Cena</th>
                                    <th class="text-end">Količina</th>
                                    <th class="text-end pe-4">Iznos</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transakcija->stavkaTransakcijes as $stavka)
                                    @php
                                        $iznos = (float) $stavka->cena * (int) $stavka->kolicina;
                                        $ukupno += $iznos;
                                    @endphp
                                    <tr>
                                        <td class="ps-4 fw-semibold">
                                            {{ $stavka->roba?->naziv ?? 'Roba #' . $stavka->roba_id }}
                                        </td>
                                        <td class="text-muted">
                                            {{ $stavka->magacin?->naziv ?? 'Magacin #' . $stavka->magacin_id }}
                                        </td>
                                        <td class="text-end text-nowrap">{{ number_format((float) $stavka->cena, 2, ',', '.') }} RSD</td>
                                        <td class="text-end">{{ $stavka->kolicina }}</td>
                                        <td class="text-end pe-4 text-nowrap fw-semibold">{{ number_format($iznos, 2, ',', '.') }} RSD</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="4" class="text-end">Ukupno:</th>
                                    <th class="text-end pe-4 text-pharmacy text-nowrap">{{ number_format($ukupno, 2, ',', '.') }} RSD</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
