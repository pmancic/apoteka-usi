@extends('layouts.app')

@section('title', 'Novi izveštaj')

@section('content')
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('izvestajs.index') }}" class="text-pharmacy text-decoration-none">Izveštaji</a></li>
            <li class="breadcrumb-item active" aria-current="page">Novi izveštaj</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="alert alert-light border shadow-sm small mb-4">
                <div class="fw-semibold mb-1">Rezime za period {{ $od }} — {{ $do }}:</div>
                <div>
                    Prodaja: <strong>{{ number_format($statistika['prodaja_vrednost'], 2, ',', '.') }} RSD</strong> ({{ $statistika['prodaja_kolicina'] }} kom) &middot;
                    Prijem: <strong>{{ number_format($statistika['prijem_vrednost'], 2, ',', '.') }} RSD</strong> ({{ $statistika['prijem_kolicina'] }} kom) &middot;
                    Rashod: <strong>{{ number_format($statistika['rashod_vrednost'], 2, ',', '.') }} RSD</strong> ({{ $statistika['rashod_kolicina'] }} kom)
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header py-3">
                    <h1 class="h5 fw-bold mb-0">
                        <i class="bi bi-file-earmark-plus text-pharmacy me-2"></i>Kreiranje novog izveštaja
                    </h1>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('izvestajs.store') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Magistar farmacije</label>
                            <input type="text" class="form-control bg-light" value="{{ auth()->user()->puno_ime }}" disabled>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="datum" class="form-label fw-semibold">Datum i vreme <span class="text-danger">*</span></label>
                                <input
                                    type="datetime-local"
                                    class="form-control @error('datum') is-invalid @enderror"
                                    id="datum"
                                    name="datum"
                                    value="{{ old('datum', now()->format('Y-m-d\TH:i')) }}"
                                    required
                                >
                                @error('datum')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="tip" class="form-label fw-semibold">Tip izveštaja <span class="text-danger">*</span></label>
                                <select
                                    class="form-select @error('tip') is-invalid @enderror"
                                    id="tip"
                                    name="tip"
                                    required
                                >
                                    <option value="">— Izaberite tip —</option>
                                    <option value="prijem" @selected(old('tip') === 'prijem')>Prijem</option>
                                    <option value="prodaja" @selected(old('tip') === 'prodaja')>Prodaja</option>
                                    <option value="rashod" @selected(old('tip') === 'rashod')>Rashod</option>
                                </select>
                                @error('tip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="opis" class="form-label fw-semibold mb-0">Opis izveštaja <span class="text-danger">*</span></label>
                                <button type="button" class="btn btn-link btn-sm p-0 text-pharmacy text-decoration-none" id="fillSummaryBtn">
                                    Popuni iz statistike
                                </button>
                            </div>
                            <textarea
                                class="form-control @error('opis') is-invalid @enderror"
                                id="opis"
                                name="opis"
                                rows="6"
                                placeholder="Unesite detaljan opis i zaključak izveštaja"
                                required
                            >{{ old('opis') }}</textarea>
                            @error('opis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('izvestajs.index') }}" class="btn btn-outline-secondary">
                                Odustani
                            </a>
                            <button type="submit" class="btn btn-pharmacy">
                                <i class="bi bi-check-lg me-1"></i> Sačuvaj izveštaj
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('fillSummaryBtn').addEventListener('click', () => {
            const summary = `Izveštaj za period {{ $od }} - {{ $do }}:\n`
                + `- Prodaja: {{ number_format($statistika['prodaja_vrednost'], 2, ',', '.') }} RSD ({{ $statistika['prodaja_kolicina'] }} kom)\n`
                + `- Prijem: {{ number_format($statistika['prijem_vrednost'], 2, ',', '.') }} RSD ({{ $statistika['prijem_kolicina'] }} kom)\n`
                + `- Rashod: {{ number_format($statistika['rashod_vrednost'], 2, ',', '.') }} RSD ({{ $statistika['rashod_kolicina'] }} kom)\n`;
            document.getElementById('opis').value = summary;
        });
    </script>
@endpush
