@extends('layouts.app')

@section('title', 'Izmena izveštaja #' . $izvestaj->id)

@section('content')
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('izvestajs.index') }}" class="text-pharmacy text-decoration-none">Izveštaji</a></li>
            <li class="breadcrumb-item"><a href="{{ route('izvestajs.show', $izvestaj) }}" class="text-pharmacy text-decoration-none">Izveštaj #{{ $izvestaj->id }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Izmena</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header py-3">
                    <h1 class="h5 fw-bold mb-0"><i class="bi bi-pencil-square text-pharmacy me-2"></i>Izmena izveštaja #{{ $izvestaj->id }}</h1>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('izvestajs.update', $izvestaj) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="datum" class="form-label fw-semibold">Datum i vreme <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control @error('datum') is-invalid @enderror" id="datum" name="datum" value="{{ old('datum', $izvestaj->datum?->format('Y-m-d\TH:i')) }}" required>
                                @error('datum')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="tip" class="form-label fw-semibold">Tip izveštaja <span class="text-danger">*</span></label>
                                <select class="form-select @error('tip') is-invalid @enderror" id="tip" name="tip" required>
                                    <option value="prijem" @selected(old('tip', $izvestaj->tip) === 'prijem')>Prijem</option>
                                    <option value="prodaja" @selected(old('tip', $izvestaj->tip) === 'prodaja')>Prodaja</option>
                                    <option value="rashod" @selected(old('tip', $izvestaj->tip) === 'rashod')>Rashod</option>
                                </select>
                                @error('tip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="opis" class="form-label fw-semibold">Opis izveštaja <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('opis') is-invalid @enderror" id="opis" name="opis" rows="6" required>{{ old('opis', $izvestaj->opis) }}</textarea>
                            @error('opis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('izvestajs.show', $izvestaj) }}" class="btn btn-outline-secondary">Odustani</a>
                            <button type="submit" class="btn btn-pharmacy"><i class="bi bi-check-lg me-1"></i> Sačuvaj izmene</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
