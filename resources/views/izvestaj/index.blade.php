@extends('layouts.app')

@section('title', 'Izveštaji')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">
                <i class="bi bi-file-earmark-text text-pharmacy me-2"></i>Izveštaji
            </h1>
            <p class="text-muted mb-0">Pregled i kreiranje izveštaja po tipu transakcije</p>
        </div>
        <a href="{{ route('izvestajs.create') }}" class="btn btn-pharmacy">
            <i class="bi bi-plus-lg me-1"></i> Novi izveštaj
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Lista izveštaja</span>
            <span class="badge bg-pharmacy-subtle text-pharmacy rounded-pill">{{ $izvestajs->count() }}</span>
        </div>

        @if ($izvestajs->isEmpty())
            <div class="card-body text-center py-5">
                <i class="bi bi-file-earmark-text text-muted" style="font-size: 2.5rem;"></i>
                <p class="text-muted mt-3 mb-3">Trenutno nema kreiranih izveštaja.</p>
                <a href="{{ route('izvestajs.create') }}" class="btn btn-pharmacy btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Kreiraj prvi izveštaj
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Datum</th>
                            <th>Tip</th>
                            <th>Zaposleni</th>
                            <th>Opis</th>
                            <th class="text-end pe-4">Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($izvestajs as $izvestaj)
                            @php
                                $tipBadge = match ($izvestaj->tip) {
                                    'prijem' => ['class' => 'bg-success-subtle text-success', 'label' => 'Prijem', 'icon' => 'bi-arrow-down-circle'],
                                    'prodaja' => ['class' => 'bg-primary-subtle text-primary', 'label' => 'Prodaja', 'icon' => 'bi-cart-check'],
                                    'rashod' => ['class' => 'bg-danger-subtle text-danger', 'label' => 'Rashod', 'icon' => 'bi-dash-circle'],
                                    default => ['class' => 'bg-secondary-subtle text-secondary', 'label' => ucfirst($izvestaj->tip), 'icon' => 'bi-circle'],
                                };
                            @endphp
                            <tr>
                                <td class="ps-4 text-muted">#{{ $izvestaj->id }}</td>
                                <td class="text-nowrap">{{ $izvestaj->datum?->format('d.m.Y. H:i') ?? '—' }}</td>
                                <td>
                                    <span class="badge {{ $tipBadge['class'] }} rounded-pill px-3">
                                        <i class="bi {{ $tipBadge['icon'] }} me-1"></i>{{ $tipBadge['label'] }}
                                    </span>
                                </td>
                                <td>
                                    @if ($izvestaj->zaposleni)
                                        {{ $izvestaj->zaposleni->ime }} {{ $izvestaj->zaposleni->prezime }}
                                    @else
                                        <span class="text-muted">ID: {{ $izvestaj->zaposleni_id }}</span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ \Illuminate\Support\Str::limit($izvestaj->opis, 55) }}</td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('izvestajs.show', $izvestaj) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-eye me-1"></i> Detalji
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
