@extends('layouts.app')

@section('title', 'Magacini')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">
                <i class="bi bi-building text-pharmacy me-2"></i>Magacini
            </h1>
            <p class="text-muted mb-0">Pregled svih magacina i njihovih lokacija</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-pharmacy-subtle text-pharmacy rounded-pill px-3 py-2 fs-6">
                Ukupno: {{ $magacins->count() }}
            </span>
            @if (auth()->user()->isMagistar())
                <a href="{{ route('magacins.create') }}" class="btn btn-pharmacy btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Novi magacin
                </a>
            @endif
        </div>
    </div>

    @if ($magacins->isEmpty())
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-building text-muted" style="font-size: 2.5rem;"></i>
                <p class="text-muted mt-3 mb-0">Trenutno nema evidentiranih magacina u sistemu.</p>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($magacins as $magacin)
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm h-100 hover-card">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex align-items-start justify-content-between mb-3">
                                <span class="bg-pharmacy-subtle text-pharmacy rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                    <i class="bi bi-building fs-5"></i>
                                </span>
                                <span class="badge bg-light text-muted border">#{{ $magacin->id }}</span>
                            </div>

                            <h2 class="h5 fw-bold mb-2">{{ $magacin->naziv }}</h2>
                            <p class="text-muted small mb-4">
                                <i class="bi bi-geo-alt me-1 text-pharmacy"></i>{{ $magacin->adresa }}
                            </p>

                            <div class="mt-auto d-flex justify-content-between align-items-center pt-3 border-top">
                                <span class="text-muted small">
                                    <i class="bi bi-box-seam me-1"></i>{{ $magacin->magacinRobas->count() }} artikala
                                </span>
                                <a href="{{ route('magacins.show', $magacin) }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-eye me-1"></i> Prikaži zalihe
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
