@extends('layouts.app')

@section('title', $magacin->naziv)

@section('content')
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('magacins.index') }}" class="text-pharmacy text-decoration-none">Magacini</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $magacin->naziv }}</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">
                <i class="bi bi-building text-pharmacy me-2"></i>{{ $magacin->naziv }}
            </h1>
            <p class="text-muted mb-0">
                <i class="bi bi-geo-alt me-1"></i>{{ $magacin->adresa }}
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @foreach (auth()->user()->dozvoljeniTipoviTransakcija() as $tip)
                @php
                    $label = match ($tip) {
                        'porudzbina' => 'Porudžbina',
                        'prijem' => 'Prijem',
                        'prodaja' => 'Prodaja',
                        'rashod' => 'Rashod',
                    };
                @endphp
                <a href="{{ route('transakcijas.create', ['tip' => $tip, 'magacin_id' => $magacin->id]) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> {{ $label }}
                </a>
            @endforeach
            @if (auth()->user()->isMagistar())
                <a href="{{ route('magacins.edit', $magacin) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-pencil me-1"></i> Izmeni
                </a>
                <form action="{{ route('magacins.destroy', $magacin) }}" method="POST" class="m-0" onsubmit="return confirm('Obrisati ovaj magacin?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-trash me-1"></i> Obriši
                    </button>
                </form>
            @endif
            <a href="{{ route('magacins.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Nazad
            </a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('magacins.show', $magacin) }}" class="row g-2 align-items-end">
                <div class="col-md-9">
                    <label for="q" class="form-label small fw-semibold mb-1">Pretraga zaliha u magacinu</label>
                    <input type="text" class="form-control form-control-sm" id="q" name="q" value="{{ $search }}" placeholder="Šifra ili naziv artikla">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-pharmacy btn-sm flex-grow-1">Pretraži</button>
                    <a href="{{ route('magacins.show', $magacin) }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>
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
                U ovom magacinu nema artikala za zadati kriterijum.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Šifra</th>
                            <th>Naziv robe</th>
                            <th class="text-end">Cena</th>
                            <th>Rok trajanja</th>
                            <th class="text-end">Količina</th>
                            <th class="text-end pe-4">Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($magacin->magacinRobas as $stanje)
                            @php
                                $roba = $stanje->roba;
                                $badgeClass = $stanje->kolicina === 0
                                    ? 'bg-danger-subtle text-danger'
                                    : ($roba && $stanje->kolicina <= $roba->min_kolicina ? 'bg-warning-subtle text-warning-emphasis' : 'bg-success-subtle text-success');
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <span class="badge bg-light text-dark border font-monospace">{{ $roba?->sifra ?? '—' }}</span>
                                </td>
                                <td class="fw-semibold">{{ $roba?->naziv ?? 'Roba #' . $stanje->roba_id }}</td>
                                <td class="text-end text-nowrap">{{ $roba ? number_format((float) $roba->cena, 2, ',', '.') . ' RSD' : '—' }}</td>
                                <td class="text-nowrap">
                                    @if ($roba?->rok_trajanja)
                                        @if ($roba->istekaoRok())
                                            <span class="badge bg-danger rounded-pill">Istekao</span>
                                        @elseif ($roba->uskoroIstice(45))
                                            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill">{{ $roba->rok_trajanja->format('d.m.Y.') }}</span>
                                        @else
                                            <span class="text-muted small">{{ $roba->rok_trajanja->format('d.m.Y.') }}</span>
                                        @endif
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <span class="badge {{ $badgeClass }} rounded-pill px-3">{{ $stanje->kolicina }} kom</span>
                                </td>
                                <td class="text-end pe-4">
                                    @if ($roba)
                                        <a href="{{ route('robas.show', $roba) }}" class="btn btn-outline-secondary btn-sm">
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
