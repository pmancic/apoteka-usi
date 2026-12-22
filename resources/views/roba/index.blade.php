@extends('layouts.app')

@section('title', 'Roba')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">
                <i class="bi bi-box-seam text-pharmacy me-2"></i>Roba
            </h1>
            <p class="text-muted mb-0">Katalog lekova i preparata, cene, rokovi trajanja i ukupno stanje</p>
        </div>
        @if (auth()->user()->isMagistar())
            <a href="{{ route('robas.create') }}" class="btn btn-pharmacy">
                <i class="bi bi-plus-lg me-1"></i> Nova roba
            </a>
        @endif
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('robas.index') }}" class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label for="q" class="form-label small fw-semibold mb-1">Pretraga (šifra ili naziv)</label>
                    <input type="text" class="form-control form-control-sm" id="q" name="q" value="{{ $search }}" placeholder="npr. LEK-001 ili Brufen">
                </div>
                <div class="col-md-3">
                    <label for="filter" class="form-label small fw-semibold mb-1">Filter</label>
                    <select class="form-select form-select-sm" id="filter" name="filter">
                        <option value="">Svi artikli</option>
                        <option value="nisko" @selected($filter === 'nisko')>Niske zalihe</option>
                        <option value="rok" @selected($filter === 'rok')>Ističe rok / istekao</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-pharmacy btn-sm flex-grow-1">Pretraži</button>
                    <a href="{{ route('robas.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Lista artikala</span>
            <span class="badge bg-pharmacy-subtle text-pharmacy rounded-pill">{{ $robas->count() }}</span>
        </div>

        @if ($robas->isEmpty())
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 2.5rem;"></i>
                <p class="text-muted mt-3 mb-0">Nema artikala koji odgovaraju pretrazi.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Šifra</th>
                            <th>Naziv</th>
                            <th class="text-end">Cena</th>
                            <th>Rok trajanja</th>
                            <th class="text-end">Ukupno stanje</th>
                            <th class="text-end pe-4">Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($robas as $roba)
                            @php
                                $ukupno = $roba->ukupnaKolicina();
                                $stanjeBadge = $ukupno === 0
                                    ? 'bg-danger-subtle text-danger'
                                    : ($ukupno <= $roba->min_kolicina ? 'bg-warning-subtle text-warning-emphasis' : 'bg-success-subtle text-success');
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <span class="badge bg-light text-dark border font-monospace">{{ $roba->sifra }}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $roba->naziv }}</div>
                                    @if ($roba->opis)
                                        <div class="small text-muted">{{ \Illuminate\Support\Str::limit($roba->opis, 55) }}</div>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap fw-semibold">{{ number_format((float) $roba->cena, 2, ',', '.') }} RSD</td>
                                <td class="text-nowrap">
                                    @if ($roba->rok_trajanja)
                                        @if ($roba->istekaoRok())
                                            <span class="badge bg-danger rounded-pill">Istekao ({{ $roba->rok_trajanja->format('d.m.Y.') }})</span>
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
                                    <span class="badge {{ $stanjeBadge }} rounded-pill px-3">{{ $ukupno }} kom</span>
                                </td>
                                <td class="text-end pe-4 text-nowrap">
                                    @if (auth()->user()->isMagistar())
                                        <a href="{{ route('robas.edit', $roba) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('robas.show', $roba) }}" class="btn btn-outline-secondary btn-sm">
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
