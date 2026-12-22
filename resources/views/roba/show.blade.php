@extends('layouts.app')

@section('title', $roba->naziv)

@section('content')
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('robas.index') }}" class="text-pharmacy text-decoration-none">Roba</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $roba->naziv }}</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">{{ $roba->naziv }}</h1>
            <span class="badge bg-light text-dark border font-monospace">Šifra: {{ $roba->sifra }}</span>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if (auth()->user()->isMagistar())
                <a href="{{ route('robas.edit', $roba) }}" class="btn btn-outline-primary">
                    <i class="bi bi-pencil me-1"></i> Izmeni
                </a>
                <form action="{{ route('robas.destroy', $roba) }}" method="POST" class="m-0" onsubmit="return confirm('Da li ste sigurni da želite da obrišete ovaj artikal?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash me-1"></i> Obriši
                    </button>
                </form>
            @endif
            <a href="{{ route('robas.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Nazad na listu
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-info-circle text-pharmacy me-2"></i>Osnovni podaci
                    </h2>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5 text-muted">Šifra</dt>
                        <dd class="col-sm-7"><span class="font-monospace">{{ $roba->sifra }}</span></dd>

                        <dt class="col-sm-5 text-muted">Naziv</dt>
                        <dd class="col-sm-7 fw-semibold">{{ $roba->naziv }}</dd>

                        <dt class="col-sm-5 text-muted">Jedinična cena</dt>
                        <dd class="col-sm-7 fw-bold text-pharmacy">{{ number_format((float) $roba->cena, 2, ',', '.') }} RSD</dd>

                        <dt class="col-sm-5 text-muted">Rok trajanja</dt>
                        <dd class="col-sm-7">
                            @if ($roba->rok_trajanja)
                                @if ($roba->istekaoRok())
                                    <span class="badge bg-danger rounded-pill">Istekao ({{ $roba->rok_trajanja->format('d.m.Y.') }})</span>
                                @elseif ($roba->uskoroIstice(45))
                                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill">{{ $roba->rok_trajanja->format('d.m.Y.') }}</span>
                                @else
                                    {{ $roba->rok_trajanja->format('d.m.Y.') }}
                                @endif
                            @else
                                —
                            @endif
                        </dd>

                        <dt class="col-sm-5 text-muted">Min. zaliha</dt>
                        <dd class="col-sm-7">{{ $roba->min_kolicina }} kom</dd>

                        <dt class="col-sm-5 text-muted">Ukupno stanje</dt>
                        <dd class="col-sm-7 fw-semibold">{{ $roba->ukupnaKolicina() }} kom</dd>

                        <dt class="col-sm-5 text-muted">Opis</dt>
                        <dd class="col-sm-7 mb-0">{{ $roba->opis ?: 'Nema unetog opisa.' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-building text-pharmacy me-2"></i>Stanje po magacinima
                    </h2>
                    <span class="badge bg-pharmacy-subtle text-pharmacy rounded-pill">{{ $roba->magacinRobas->count() }}</span>
                </div>

                @if ($roba->magacinRobas->isEmpty())
                    <div class="card-body text-center py-4 text-muted">
                        <i class="bi bi-box text-muted fs-2 d-block mb-2"></i>
                        Ova roba trenutno nije zavedena ni u jednom magacinu.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Magacin</th>
                                    <th>Adresa</th>
                                    <th class="text-end pe-4">Količina</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($roba->magacinRobas as $stanje)
                                    <tr>
                                        <td class="ps-4">
                                            @if ($stanje->magacin)
                                                <a href="{{ route('magacins.show', $stanje->magacin) }}" class="text-pharmacy text-decoration-none fw-semibold">
                                                    {{ $stanje->magacin->naziv }}
                                                </a>
                                            @else
                                                <span class="text-muted">Magacin #{{ $stanje->magacin_id }}</span>
                                            @endif
                                        </td>
                                        <td class="text-muted">{{ $stanje->magacin?->adresa ?? '—' }}</td>
                                        <td class="text-end pe-4">
                                            <span class="badge {{ $stanje->kolicina > $roba->min_kolicina ? 'bg-success-subtle text-success' : ($stanje->kolicina > 0 ? 'bg-warning-subtle text-warning-emphasis' : 'bg-danger-subtle text-danger') }} rounded-pill px-3">
                                                {{ $stanje->kolicina }} kom
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
