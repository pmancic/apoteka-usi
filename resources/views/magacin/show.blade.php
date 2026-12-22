@extends('layouts.app')

@section('title', $magacin->naziv)

@section('content')
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('magacins.index') }}" class="text-pharmacy text-decoration-none">Magacini</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $magacin->naziv }}</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">
                <i class="bi bi-building text-pharmacy me-2"></i>{{ $magacin->naziv }}
            </h1>
            <p class="text-muted mb-0">
                <i class="bi bi-geo-alt me-1"></i>{{ $magacin->adresa }}
            </p>
        </div>
        <a href="{{ route('magacins.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Nazad na listu
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0">
                <i class="bi bi-box-seam text-pharmacy me-2"></i>Zalihe robe u magacinu
            </h2>
            <span class="badge bg-pharmacy-subtle text-pharmacy rounded-pill">{{ $magacin->magacinRobas->count() }} artikala</span>
        </div>

        @if ($magacin->magacinRobas->isEmpty())
            <div class="card-body text-center py-5 text-muted">
                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                U ovom magacinu trenutno nema zavedene robe.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Šifra</th>
                            <th>Naziv robe</th>
                            <th class="text-end">Količina</th>
                            <th class="text-end pe-4">Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($magacin->magacinRobas as $stanje)
                            <tr>
                                <td class="ps-4">
                                    <span class="badge bg-light text-dark border font-monospace">
                                        {{ $stanje->roba?->sifra ?? '—' }}
                                    </span>
                                </td>
                                <td class="fw-semibold">
                                    {{ $stanje->roba?->naziv ?? 'Roba #' . $stanje->roba_id }}
                                </td>
                                <td class="text-end">
                                    <span class="badge {{ $stanje->kolicina > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} rounded-pill px-3">
                                        {{ $stanje->kolicina }} kom
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    @if ($stanje->roba)
                                        <a href="{{ route('robas.show', $stanje->roba) }}" class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-eye me-1"></i> Roba
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
