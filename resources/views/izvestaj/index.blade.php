@extends('layouts.app')

@section('title', 'Izveštaji')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">
                <i class="bi bi-file-earmark-text text-pharmacy me-2"></i>Izveštaji i analitika
            </h1>
            <p class="text-muted mb-0">Uvid u prodaju, prijeme, rashode i najprodavanije artikle (samo magistar farmacije)</p>
        </div>
        <a href="{{ route('izvestajs.create', ['od' => $od, 'do' => $do]) }}" class="btn btn-pharmacy">
            <i class="bi bi-plus-lg me-1"></i> Novi izveštaj
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('izvestajs.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="od" class="form-label small fw-semibold mb-1">Period od</label>
                    <input type="date" class="form-control form-control-sm" id="od" name="od" value="{{ $od }}">
                </div>
                <div class="col-md-4">
                    <label for="do" class="form-label small fw-semibold mb-1">Period do</label>
                    <input type="date" class="form-control form-control-sm" id="do" name="do" value="{{ $do }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-pharmacy btn-sm flex-grow-1">Prikaži analizu</button>
                    <a href="{{ route('izvestajs.index') }}" class="btn btn-outline-secondary btn-sm">Poslednjih 30 dana</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small fw-semibold text-uppercase mb-1">Ukupna prodaja</div>
                    <div class="h4 fw-bold text-primary mb-1">{{ number_format($statistika['prodaja_vrednost'], 2, ',', '.') }} RSD</div>
                    <div class="small text-muted">{{ $statistika['prodaja_kolicina'] }} izdatih jedinica</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small fw-semibold text-uppercase mb-1">Ukupan prijem</div>
                    <div class="h4 fw-bold text-success mb-1">{{ number_format($statistika['prijem_vrednost'], 2, ',', '.') }} RSD</div>
                    <div class="small text-muted">{{ $statistika['prijem_kolicina'] }} primljenih jedinica</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small fw-semibold text-uppercase mb-1">Ukupan rashod</div>
                    <div class="h4 fw-bold text-danger mb-1">{{ number_format($statistika['rashod_vrednost'], 2, ',', '.') }} RSD</div>
                    <div class="small text-muted">{{ $statistika['rashod_kolicina'] }} otpisanih jedinica</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header py-3">
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-trophy text-pharmacy me-2"></i>Najprodavaniji lekovi u odnosu na trenutno stanje</h2>
        </div>
        @if ($statistika['top_artikli']->isEmpty())
            <div class="card-body text-center text-muted py-4">Nema zabeležene prodaje u izabranom periodu.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Šifra</th>
                            <th>Artikal</th>
                            <th class="text-end">Prodato</th>
                            <th class="text-end">Prihod</th>
                            <th class="text-end pe-4">Trenutno stanje</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($statistika['top_artikli'] as $red)
                            <tr>
                                <td class="ps-4 font-monospace small">{{ $red['roba']?->sifra ?? '—' }}</td>
                                <td class="fw-semibold">{{ $red['roba']?->naziv ?? 'Artikal' }}</td>
                                <td class="text-end">{{ $red['ukupno_prodato'] }} kom</td>
                                <td class="text-end text-nowrap">{{ number_format($red['ukupni_prihod'], 2, ',', '.') }} RSD</td>
                                <td class="text-end pe-4">
                                    <span class="badge {{ $red['trenutno_stanje'] > 10 ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }} rounded-pill px-3">
                                        {{ $red['trenutno_stanje'] }} kom
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="card shadow-sm">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Sačuvani izveštaji</span>
            <span class="badge bg-pharmacy-subtle text-pharmacy rounded-pill">{{ $izvestajs->count() }}</span>
        </div>

        @if ($izvestajs->isEmpty())
            <div class="card-body text-center py-5">
                <i class="bi bi-file-earmark-text text-muted" style="font-size: 2.5rem;"></i>
                <p class="text-muted mt-3 mb-3">Trenutno nema kreiranih izveštaja.</p>
                <a href="{{ route('izvestajs.create') }}" class="btn btn-pharmacy btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Kreiraj prvi izveštaj
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Datum</th>
                            <th>Tip</th>
                            <th>Magistar farmacije</th>
                            <th>Opis</th>
                            <th class="text-end pe-4">Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($izvestajs as $izvestaj)
                            @php
                                $tipBadge = match ($izvestaj->tip) {
                                    'prijem' => ['class' => 'bg-success-subtle text-success', 'label' => 'Prijem', 'icon' => 'bi-arrow-down-circle'],
                                    'prodaja' => ['class' => 'bg-primary-subtle text-primary', 'label' => 'Prodaja', 'icon' => 'bi-cart-check'],
                                    'rashod' => ['class' => 'bg-danger-subtle text-danger', 'label' => 'Rashod', 'icon' => 'bi-dash-circle'],
                                    default => ['class' => 'bg-secondary-subtle text-secondary', 'label' => ucfirst($izvestaj->tip), 'icon' => 'bi-circle'],
                                };
                            @endphp
                            <tr>
                                <td class="ps-4 text-muted">#{{ $izvestaj->id }}</td>
                                <td class="text-nowrap">{{ $izvestaj->datum?->format('d.m.Y. H:i') ?? '—' }}</td>
                                <td>
                                    <span class="badge {{ $tipBadge['class'] }} rounded-pill px-3">
                                        <i class="bi {{ $tipBadge['icon'] }} me-1"></i>{{ $tipBadge['label'] }}
                                    </span>
                                </td>
                                <td>{{ $izvestaj->zaposleni?->puno_ime ?? 'ID: ' . $izvestaj->zaposleni_id }}</td>
                                <td class="text-muted">{{ \Illuminate\Support\Str::limit($izvestaj->opis, 55) }}</td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('izvestajs.show', $izvestaj) }}" class="btn btn-outline-secondary btn-sm">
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
