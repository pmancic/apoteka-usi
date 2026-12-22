@extends('layouts.app')

@section('title', 'Nova roba')

@section('content')
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('robas.index') }}" class="text-pharmacy text-decoration-none">Roba</a></li>
            <li class="breadcrumb-item active" aria-current="page">Nova roba</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header py-3">
                    <h1 class="h5 fw-bold mb-0">
                        <i class="bi bi-plus-circle text-pharmacy me-2"></i>Dodavanje nove robe
                    </h1>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('robas.store') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="sifra" class="form-label fw-semibold">Šifra <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                class="form-control @error('sifra') is-invalid @enderror"
                                id="sifra"
                                name="sifra"
                                value="{{ old('sifra') }}"
                                maxlength="50"
                                placeholder="npr. LEK-001"
                                required
                            >
                            @error('sifra')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="naziv" class="form-label fw-semibold">Naziv <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                class="form-control @error('naziv') is-invalid @enderror"
                                id="naziv"
                                name="naziv"
                                value="{{ old('naziv') }}"
                                maxlength="150"
                                placeholder="npr. Brufen 400mg"
                                required
                            >
                            @error('naziv')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="opis" class="form-label fw-semibold">Opis</label>
                            <textarea
                                class="form-control @error('opis') is-invalid @enderror"
                                id="opis"
                                name="opis"
                                rows="4"
                                placeholder="Unesite dodatni opis artikla (opciono)"
                            >{{ old('opis') }}</textarea>
                            @error('opis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('robas.index') }}" class="btn btn-outline-secondary">
                                Odustani
                            </a>
                            <button type="submit" class="btn btn-pharmacy">
                                <i class="bi bi-check-lg me-1"></i> Sačuvaj robu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
