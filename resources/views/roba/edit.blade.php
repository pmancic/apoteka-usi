@extends('layouts.app')

@section('title', 'Izmena: ' . $roba->naziv)

@section('content')
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('robas.index') }}" class="text-pharmacy text-decoration-none">Roba</a></li>
            <li class="breadcrumb-item"><a href="{{ route('robas.show', $roba) }}" class="text-pharmacy text-decoration-none">{{ $roba->naziv }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Izmena</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header py-3">
                    <h1 class="h5 fw-bold mb-0">
                        <i class="bi bi-pencil-square text-pharmacy me-2"></i>Izmena artikla: {{ $roba->naziv }}
                    </h1>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('robas.update', $roba) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label for="sifra" class="form-label fw-semibold">Šifra <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    class="form-control @error('sifra') is-invalid @enderror"
                                    id="sifra"
                                    name="sifra"
                                    value="{{ old('sifra', $roba->sifra) }}"
                                    maxlength="50"
                                    required
                                >
                                @error('sifra')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-8">
                                <label for="naziv" class="form-label fw-semibold">Naziv <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    class="form-control @error('naziv') is-invalid @enderror"
                                    id="naziv"
                                    name="naziv"
                                    value="{{ old('naziv', $roba->naziv) }}"
                                    maxlength="150"
                                    required
                                >
                                @error('naziv')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label for="cena" class="form-label fw-semibold">Jedinična cena (RSD) <span class="text-danger">*</span></label>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    class="form-control @error('cena') is-invalid @enderror"
                                    id="cena"
                                    name="cena"
                                    value="{{ old('cena', number_format((float) $roba->cena, 2, '.', '')) }}"
                                    required
                                >
                                @error('cena')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="rok_trajanja" class="form-label fw-semibold">Rok trajanja</label>
                                <input
                                    type="date"
                                    class="form-control @error('rok_trajanja') is-invalid @enderror"
                                    id="rok_trajanja"
                                    name="rok_trajanja"
                                    value="{{ old('rok_trajanja', $roba->rok_trajanja?->format('Y-m-d')) }}"
                                >
                                @error('rok_trajanja')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="min_kolicina" class="form-label fw-semibold">Minimalna zaliha</label>
                                <input
                                    type="number"
                                    min="0"
                                    class="form-control @error('min_kolicina') is-invalid @enderror"
                                    id="min_kolicina"
                                    name="min_kolicina"
                                    value="{{ old('min_kolicina', $roba->min_kolicina) }}"
                                >
                                @error('min_kolicina')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="opis" class="form-label fw-semibold">Opis</label>
                            <textarea
                                class="form-control @error('opis') is-invalid @enderror"
                                id="opis"
                                name="opis"
                                rows="4"
                            >{{ old('opis', $roba->opis) }}</textarea>
                            @error('opis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('robas.show', $roba) }}" class="btn btn-outline-secondary">
                                Odustani
                            </a>
                            <button type="submit" class="btn btn-pharmacy">
                                <i class="bi bi-check-lg me-1"></i> Sačuvaj izmene
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
