@extends('layouts.app')

@section('title', 'Novi magacin')

@section('content')
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('magacins.index') }}" class="text-pharmacy text-decoration-none">Magacini</a></li>
            <li class="breadcrumb-item active" aria-current="page">Novi magacin</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header py-3">
                    <h1 class="h5 fw-bold mb-0"><i class="bi bi-building-add text-pharmacy me-2"></i>Dodavanje novog magacina</h1>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('magacins.store') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="naziv" class="form-label fw-semibold">Naziv <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('naziv') is-invalid @enderror" id="naziv" name="naziv" value="{{ old('naziv') }}" maxlength="150" required>
                            @error('naziv')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="adresa" class="form-label fw-semibold">Adresa <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('adresa') is-invalid @enderror" id="adresa" name="adresa" value="{{ old('adresa') }}" maxlength="255" required>
                            @error('adresa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('magacins.index') }}" class="btn btn-outline-secondary">Odustani</a>
                            <button type="submit" class="btn btn-pharmacy"><i class="bi bi-check-lg me-1"></i> Sačuvaj magacin</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
