@extends('layouts.app')

@section('title', $transakcija->tipLabel() . ' #' . $transakcija->id)

@section('content')
    @php
        $tipBadge = match ($transakcija->tip) {
            'porudzbina' => ['class' => 'bg-warning-subtle text-warning-emphasis', 'label' => 'Porudžbina', 'doc' => 'Potvrda o porudžbini', 'icon' => 'bi-bag-plus'],
            'prijem' => ['class' => 'bg-success-subtle text-success', 'label' => 'Prijem', 'doc' => 'Potvrda o prijemu robe', 'icon' => 'bi-arrow-down-circle'],
            'prodaja' => ['class' => 'bg-primary-subtle text-primary', 'label' => 'Prodaja', 'doc' => 'Račun kupovine', 'icon' => 'bi-cart-check'],
            'rashod' => ['class' => 'bg-danger-subtle text-danger', 'label' => 'Rashod', 'doc' => 'Potvrda o rashodu robe', 'icon' => 'bi-dash-circle'],
            default => ['class' => 'bg-secondary-subtle text-secondary', 'label' => ucfirst($transakcija->tip), 'doc' => 'Dokument', 'icon' => 'bi-circle'],
        };
    @endphp

    <nav aria-label="breadcrumb" class="mb-3 no-print">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('transakcijas.index') }}" class="text-pharmacy text-decoration-none">Transakcije</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $tipBadge['label'] }} #{{ $transakcija->id }}</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <h1 class="h3 fw-bold mb-0">{{ $tipBadge['doc'] }} #{{ $transakcija->id }}</h1>
            <span class="badge {{ $tipBadge['class'] }} rounded-pill px-3 py-2">
                <i class="bi {{ $tipBadge['icon'] }} me-1"></i>{{ $tipBadge['label'] }}
            </span>
            @if ($transakcija->tip === 'porudzbina')
                <span class="badge {{ $transakcija->statusBadgeClass() }} rounded-pill px-3 py-2">
                    {{ $transakcija->statusLabel() }}
                </span>
            @endif
        </div>
        <div class="d-flex flex-wrap gap-2 no-print">
            @if ($transakcija->tip === 'porudzbina' && $transakcija->status === 'na_cekanju' && auth()->user()->isMagistar())
                <form action="{{ route('transakcijas.odobri', $transakcija) }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check2-circle me-1"></i> Odobri
                    </button>
                </form>
                <form action="{{ route('transakcijas.odbij', $transakcija) }}" method="POST" class="m-0" onsubmit="return confirm('Odbiti ovu porudžbinu?');">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-x-circle me-1"></i> Odbij
                    </button>
                </form>
            @endif
            @if ($transakcija->tip === 'porudzbina' && $transakcija->status === 'odobreno' && auth()->user()->isMagacioner())
                <form action="{{ route('transakcijas.prijem', $transakcija) }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-box-arrow-in-down me-1"></i> Evidentiraj prijem robe
                    </button>
                </form>
            @endif
            <button type="button" onclick="window.print()" class="btn btn-outline-primary">
                <i class="bi bi-printer me-1"></i> Štampaj
            </button>
            @if ($transakcija->mozeIzmeniti(auth()->user()))
                <a href="{{ route('transakcijas.edit', $transakcija) }}" class="btn btn-outline-primary">
                    <i class="bi bi-pencil me-1"></i> Izmeni / dodaj stavke
                </a>
            @endif
            @if ($transakcija->mozeObrisati(auth()->user()))
                <form action="{{ route('transakcijas.destroy', $transakcija) }}" method="POST" class="m-0" onsubmit="return confirm('Brisanjem se vraća stanje zaliha. Obrisati transakciju?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash me-1"></i> Obriši
                    </button>
                </form>
            @endif
            @if (auth()->user()->mozeTipTransakcije($transakcija->tip))
                <a href="{{ route('transakcijas.create', ['tip' => $transakcija->tip]) }}" class="btn btn-pharmacy">
                    <i class="bi bi-plus-lg me-1"></i> Novi {{ mb_strtolower($tipBadge['label']) }}
                </a>
            @endif
            <a href="{{ route('transakcijas.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Nazad
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-info-circle text-pharmacy me-2"></i>Detalji dokumenta
                    </h2>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">Broj</dt>
                        <dd class="col-sm-8 fw-semibold">#{{ $transakcija->id }}</dd>

                        <dt class="col-sm-4 text-muted">Datum</dt>
                        <dd class="col-sm-8">{{ $transakcija->datum?->format('d.m.Y. H:i') ?? '—' }}</dd>

                        <dt class="col-sm-4 text-muted">Tip</dt>
                        <dd class="col-sm-8">{{ $tipBadge['label'] }}</dd>

                        <dt class="col-sm-4 text-muted">Status</dt>
                        <dd class="col-sm-8">{{ $transakcija->statusLabel() }}</dd>

                        <dt class="col-sm-4 text-muted">Zaposleni</dt>
                        <dd class="col-sm-8">
                            @if ($transakcija->zaposleni)
                                <span class="fw-semibold">{{ $transakcija->zaposleni->puno_ime }}</span>
                                <div class="small text-muted">{{ $transakcija->zaposleni->ulogaLabel() }}</div>
                            @else
                                ID: {{ $transakcija->zaposleni_id }}
                            @endif
                        </dd>

                        <dt class="col-sm-4 text-muted">Razlog</dt>
                        <dd class="col-sm-8 mb-0">{{ $transakcija->razlog ?: 'Nije unet razlog.' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-list-ul text-pharmacy me-2"></i>Stavke dokumenta
                    </h2>
                    <span class="badge bg-pharmacy-subtle text-pharmacy rounded-pill">{{ $transakcija->stavkaTransakcijes->count() }}</span>
                </div>

                @if ($transakcija->stavkaTransakcijes->isEmpty())
                    <div class="card-body text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Nema zavedenih stavki za ovu transakciju.
                    </div>
                @else
                    @php
                        $ukupno = 0;
                    @endphp
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Šifra / Roba</th>
                                    <th>Magacin</th>
                                    <th class="text-end">Cena</th>
                                    <th class="text-end">Količina</th>
                                    <th class="text-end pe-4">Iznos</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transakcija->stavkaTransakcijes as $stavka)
                                    @php
                                        $iznos = (float) $stavka->cena * (int) $stavka->kolicina;
                                        $ukupno += $iznos;
                                    @endphp
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-semibold">{{ $stavka->roba?->naziv ?? 'Roba #' . $stavka->roba_id }}</div>
                                            @if ($stavka->roba?->sifra)
                                                <div class="small text-muted font-monospace">{{ $stavka->roba->sifra }}</div>
                                            @endif
                                        </td>
                                        <td class="text-muted">
                                            {{ $stavka->magacin?->naziv ?? 'Magacin #' . $stavka->magacin_id }}
                                        </td>
                                        <td class="text-end text-nowrap">{{ number_format((float) $stavka->cena, 2, ',', '.') }} RSD</td>
                                        <td class="text-end">{{ $stavka->kolicina }}</td>
                                        <td class="text-end pe-4 text-nowrap fw-semibold">{{ number_format($iznos, 2, ',', '.') }} RSD</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="4" class="text-end">Ukupno:</th>
                                    <th class="text-end pe-4 text-pharmacy text-nowrap fs-6">{{ number_format($ukupno, 2, ',', '.') }} RSD</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if ((int) session('transakcija.id') === (int) $transakcija->id)
        @php
            $padez = match ($transakcija->tip) {
                'porudzbina' => ['o' => 'porudžbini', 'kreiran' => 'Porudžbina uspešno kreirana!', 'novi_pitanje' => 'novu porudžbinu', 'novi_btn' => 'Nova porudžbina'],
                'prijem' => ['o' => 'prijemu', 'kreiran' => 'Prijem uspešno kreiran!', 'novi_pitanje' => 'novi prijem', 'novi_btn' => 'Novi prijem'],
                'prodaja' => ['o' => 'prodaji', 'kreiran' => 'Prodaja uspešno kreirana!', 'novi_pitanje' => 'novu prodaju', 'novi_btn' => 'Nova prodaja'],
                'rashod' => ['o' => 'rashodu', 'kreiran' => 'Rashod uspešno kreiran!', 'novi_pitanje' => 'novi rashod', 'novi_btn' => 'Novi rashod'],
                default => ['o' => 'transakciji', 'kreiran' => 'Transakcija uspešno kreirana!', 'novi_pitanje' => 'novu transakciju', 'novi_btn' => 'Nova transakcija'],
            };
        @endphp

        <div class="modal fade no-print" id="postSaveModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Zatvori"></button>
                    </div>
                    <div class="modal-body text-center px-4 pb-4 pt-2">
                        <div id="stepPrintPrompt">
                            <div class="bg-pharmacy-subtle text-pharmacy rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px;">
                                <i class="bi bi-printer fs-4"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-4">Želite li da odštampate potvrdu o {{ $padez['o'] }}?</h3>
                            <div class="d-flex justify-content-center gap-3">
                                <button type="button" class="btn btn-pharmacy px-4" id="btnPrintYes">Da</button>
                                <button type="button" class="btn btn-outline-secondary px-4" id="btnPrintNo">Ne</button>
                            </div>
                        </div>

                        <div id="stepNextPrompt" class="d-none">
                            <div class="bg-success-subtle text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px;">
                                <i class="bi bi-check-lg fs-3"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-2">{{ $padez['kreiran'] }}</h3>
                            <p class="text-muted mb-4">Želite li da napravite {{ $padez['novi_pitanje'] }}?</p>
                            <div class="d-flex justify-content-center flex-wrap gap-2">
                                @if (auth()->user()->mozeTipTransakcije($transakcija->tip))
                                    <a href="{{ route('transakcijas.create', ['tip' => $transakcija->tip]) }}" class="btn btn-pharmacy px-4">
                                        {{ $padez['novi_btn'] }}
                                    </a>
                                @endif
                                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-4">
                                    Nazad na početnu
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const modalEl = document.getElementById('postSaveModal');
                    if (!modalEl || typeof bootstrap === 'undefined') return;

                    const modal = new bootstrap.Modal(modalEl);
                    const stepPrint = document.getElementById('stepPrintPrompt');
                    const stepNext = document.getElementById('stepNextPrompt');

                    const goNext = () => {
                        stepPrint.classList.add('d-none');
                        stepNext.classList.remove('d-none');
                    };

                    document.getElementById('btnPrintYes').addEventListener('click', () => {
                        modal.hide();
                        setTimeout(() => {
                            window.print();
                            goNext();
                            modal.show();
                        }, 250);
                    });

                    document.getElementById('btnPrintNo').addEventListener('click', goNext);

                    modal.show();
                });
            </script>
        @endpush
    @endif
@endsection
