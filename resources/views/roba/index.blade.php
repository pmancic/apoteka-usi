@extends('layouts.app')

@section('title', 'Roba')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">
                <i class="bi bi-box-seam text-pharmacy me-2"></i>Roba
            </h1>
            <p class="text-muted mb-0">Pregled svih artikala u sistemu apoteke</p>
        </div>
        <a href="{{ route('robas.create') }}" class="btn btn-pharmacy">
            <i class="bi bi-plus-lg me-1"></i> Nova roba
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Lista artikala</span>
            <span class="badge bg-pharmacy-subtle text-pharmacy rounded-pill">{{ $robas->count() }}</span>
        </div>

        @if ($robas->isEmpty())
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 2.5rem;"></i>
                <p class="text-muted mt-3 mb-3">Trenutno nema evidentirane robe u sistemu.</p>
                <a href="{{ route('robas.create') }}" class="btn btn-pharmacy btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Dodaj prvu robu
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Šifra</th>
                            <th>Naziv</th>
                            <th>Opis</th>
                            <th class="text-end pe-4">Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($robas as $roba)
                            <tr>
                                <td class="ps-4 text-muted">{{ $roba->id }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border font-monospace">{{ $roba->sifra }}</span>
                                </td>
                                <td class="fw-semibold">{{ $roba->naziv }}</td>
                                <td class="text-muted">
                                    {{ $roba->opis ? \Illuminate\Support\Str::limit($roba->opis, 60) : '—' }}
                                </td>
                                <td class="text-end pe-4">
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
