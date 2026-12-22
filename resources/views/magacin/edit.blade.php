@extends('layouts.app')

@section('title', 'Izmena: ' . $magacin->naziv)

@section('content')
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('magacins.index') }}" class="text-pharmacy text-decoration-none">Magacini</a></li>
            <li class="breadcrumb-item"><a href="{{ route('magacins.show', $magacin) }}" class="text-pharmacy text-decoration-none">{{ $magacin->naziv }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Izmena</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header py-3">
                    <h1 class="h5 fw-bold mb-0"><i class="bi bi-pencil-square text-pharmacy me-2"></i>Izmena magacina</h1>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('magacins.update', $magacin) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="naziv" class="form-label fw-semibold">Naziv <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('naziv') is-invalid @enderror" id="naziv" name="naziv" value="{{ old('naziv', $magacin->naziv) }}" maxlength="150" required>
                            @error('naziv')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="adresa" class="form-label fw-semibold">Adresa <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('adresa') is-invalid @enderror" id="adresa" name="adresa" value="{{ old('adresa', $magacin->adresa) }}" maxlength="255" required>
                            @error('adresa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('magacins.show', $magacin) }}" class="btn btn-outline-secondary">Odustani</a>
                            <button type="submit" class="btn btn-pharmacy"><i class="bi bi-check-lg me-1"></i> Sačuvaj izmene</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
