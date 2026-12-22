@extends('layouts.app')

@section('title', 'Transakcije')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">
                <i class="bi bi-arrow-left-right text-pharmacy me-2"></i>Transakcije
            </h1>
            <p class="text-muted mb-0">Evidencija porudžbina, prijema, prodaje i rashoda robe</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @foreach (auth()->user()->dozvoljeniTipoviTransakcija() as $tip)
                @php
                    $meta = match ($tip) {
                        'porudzbina' => ['btn' => 'btn-outline-warning text-dark', 'label' => auth()->user()->isApotekar() ? 'Zahtev za porudžbinu' : 'Porudžbina', 'icon' => 'bi-bag-plus'],
                        'prijem' => ['btn' => 'btn-outline-success', 'label' => 'Prijem', 'icon' => 'bi-arrow-down-circle'],
                        'prodaja' => ['btn' => 'btn-outline-primary', 'label' => 'Prodaja', 'icon' => 'bi-cart-check'],
                        'rashod' => ['btn' => 'btn-outline-danger', 'label' => 'Rashod', 'icon' => 'bi-dash-circle'],
                    };
                @endphp
                <a href="{{ route('transakcijas.create', ['tip' => $tip]) }}" class="btn {{ $meta['btn'] }} btn-sm">
                    <i class="bi {{ $meta['icon'] }} me-1"></i> {{ $meta['label'] }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('transakcijas.index') }}" class="row g-2 align-items-end">
                <div class="col-sm-6 col-md-3">
                    <label for="tip" class="form-label small fw-semibold mb-1">Tip</label>
                    <select class="form-select form-select-sm" id="tip" name="tip">
                        <option value="">Svi tipovi</option>
                        <option value="porudzbina" @selected($filterTip === 'porudzbina')>Porudžbina</option>
                        <option value="prijem" @selected($filterTip === 'prijem')>Prijem</option>
                        <option value="prodaja" @selected($filterTip === 'prodaja')>Prodaja</option>
                        <option value="rashod" @selected($filterTip === 'rashod')>Rashod</option>
                    </select>
                </div>
                <div class="col-sm-6 col-md-3">
                    <label for="status" class="form-label small fw-semibold mb-1">Status</label>
                    <select class="form-select form-select-sm" id="status" name="status">
                        <option value="">Svi statusi</option>
                        <option value="na_cekanju" @selected($filterStatus === 'na_cekanju')>Na čekanju</option>
                        <option value="odobreno" @selected($filterStatus === 'odobreno')>Odobreno (čeka prijem)</option>
                        <option value="odbijeno" @selected($filterStatus === 'odbijeno')>Odbijeno</option>
                        <option value="zavrseno" @selected($filterStatus === 'zavrseno')>Završeno</option>
                    </select>
                </div>
                <div class="col-sm-6 col-md-2">
                    <label for="od" class="form-label small fw-semibold mb-1">Od datuma</label>
                    <input type="date" class="form-control form-control-sm" id="od" name="od" value="{{ $filterOd }}">
                </div>
                <div class="col-sm-6 col-md-2">
                    <label for="do" class="form-label small fw-semibold mb-1">Do datuma</label>
                    <input type="date" class="form-control form-control-sm" id="do" name="do" value="{{ $filterDo }}">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-pharmacy btn-sm flex-grow-1">Filtriraj</button>
                    <a href="{{ route('transakcijas.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Lista transakcija</span>
            <span class="badge bg-pharmacy-subtle text-pharmacy rounded-pill">{{ $transakcijas->count() }}</span>
        </div>

        @if ($transakcijas->isEmpty())
            <div class="card-body text-center py-5">
                <i class="bi bi-arrow-left-right text-muted" style="font-size: 2.5rem;"></i>
                <p class="text-muted mt-3 mb-3">Nema evidentiranih transakcija za izabrane kriterijume.</p>
                <a href="{{ route('transakcijas.create') }}" class="btn btn-pharmacy btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Nova transakcija
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Datum</th>
                            <th>Tip / Status</th>
                            <th>Zaposleni</th>
                            <th class="text-end">Stavki</th>
                            <th class="text-end">Iznos</th>
                            <th>Razlog</th>
                            <th class="text-end pe-4">Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transakcijas as $transakcija)
                            @php
                                $tipBadge = match ($transakcija->tip) {
                                    'porudzbina' => ['class' => 'bg-warning-subtle text-warning-emphasis', 'label' => 'Porudžbina', 'icon' => 'bi-bag-plus'],
                                    'prijem' => ['class' => 'bg-success-subtle text-success', 'label' => 'Prijem', 'icon' => 'bi-arrow-down-circle'],
                                    'prodaja' => ['class' => 'bg-primary-subtle text-primary', 'label' => 'Prodaja', 'icon' => 'bi-cart-check'],
                                    'rashod' => ['class' => 'bg-danger-subtle text-danger', 'label' => 'Rashod', 'icon' => 'bi-dash-circle'],
                                    default => ['class' => 'bg-secondary-subtle text-secondary', 'label' => ucfirst($transakcija->tip), 'icon' => 'bi-circle'],
                                };
                            @endphp
                            <tr>
                                <td class="ps-4 text-muted">#{{ $transakcija->id }}</td>
                                <td class="text-nowrap">{{ $transakcija->datum?->format('d.m.Y. H:i') ?? '—' }}</td>
                                <td>
                                    <span class="badge {{ $tipBadge['class'] }} rounded-pill px-3">
                                        <i class="bi {{ $tipBadge['icon'] }} me-1"></i>{{ $tipBadge['label'] }}
                                    </span>
                                    @if ($transakcija->tip === 'porudzbina')
                                        <div class="small mt-1"><span class="badge {{ $transakcija->statusBadgeClass() }}">{{ $transakcija->statusLabel() }}</span></div>
                                    @endif
                                </td>
                                <td>{{ $transakcija->zaposleni?->puno_ime ?? 'ID: ' . $transakcija->zaposleni_id }}</td>
                                <td class="text-end">{{ $transakcija->stavkaTransakcijes->count() }}</td>
                                <td class="text-end text-nowrap fw-semibold">
                                    {{ number_format($transakcija->ukupnaVrednost(), 2, ',', '.') }} RSD
                                </td>
                                <td class="text-muted small">
                                    {{ $transakcija->razlog ? \Illuminate\Support\Str::limit($transakcija->razlog, 35) : '—' }}
                                </td>
                                <td class="text-end pe-4 text-nowrap">
                                    @if ($transakcija->mozeIzmeniti(auth()->user()))
                                        <a href="{{ route('transakcijas.edit', $transakcija) }}" class="btn btn-outline-primary btn-sm" title="Izmeni / dodaj stavke">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('transakcijas.show', $transakcija) }}" class="btn btn-outline-secondary btn-sm">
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
