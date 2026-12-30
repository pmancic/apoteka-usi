@extends('layouts.app')

@php
    $meta = match ($tip) {
        'porudzbina' => [
            'title' => $isZahtev ? 'Porudžbina robe' : 'Nova porudžbina',
            'btn' => $isZahtev ? 'Pošalji porudžbinu' : 'Potvrdi porudžbinu',
            'icon' => 'bi-bag-plus',
            'badge' => 'bg-warning-subtle text-warning-emphasis',
            'effect' => $isZahtev ? 'Šalje porudžbinu magistru farmacije na odobrenje.' : 'Kreira odobrenu porudžbinu koja čeka prijem u magacin.',
            'check_stock' => false,
        ],
        'prijem' => [
            'title' => 'Prijem robe',
            'btn' => 'Evidentiraj prijem',
            'icon' => 'bi-arrow-down-circle',
            'badge' => 'bg-success-subtle text-success',
            'effect' => 'Automatski uvećava količine u ovom magacinu.',
            'check_stock' => false,
        ],
        'prodaja' => [
            'title' => 'Prodaja robe',
            'btn' => 'Zaključi prodaju',
            'icon' => 'bi-cart-check',
            'badge' => 'bg-primary-subtle text-primary',
            'effect' => 'Automatski umanjuje stanje u ovom magacinu.',
            'check_stock' => true,
        ],
        'rashod' => [
            'title' => 'Rashod robe',
            'btn' => 'Potvrdi rashod',
            'icon' => 'bi-dash-circle',
            'badge' => 'bg-danger-subtle text-danger',
            'effect' => 'Automatski umanjuje stanje u ovom magacinu.',
            'check_stock' => true,
        ],
    };
    $stareStavke = old('stavke', []);
@endphp

@section('title', $meta['title'] . ' — ' . $magacin->naziv)

@section('content')
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('transakcijas.index') }}" class="text-pharmacy text-decoration-none">Transakcije</a></li>
            <li class="breadcrumb-item"><a href="{{ route('transakcijas.create', ['tip' => $tip]) }}" class="text-pharmacy text-decoration-none">Izbor magacina</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $meta['title'] }}</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                <span class="badge {{ $meta['badge'] }} rounded-pill px-3 py-2">
                    <i class="bi {{ $meta['icon'] }} me-1"></i>{{ $meta['title'] }}
                </span>
                <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                    <i class="bi bi-building text-pharmacy me-1"></i>{{ $magacin->naziv }}
                </span>
            </div>
            <h1 class="h3 fw-bold mb-1">{{ $meta['title'] }} — {{ $magacin->naziv }}</h1>
            <p class="text-muted small mb-0">{{ $meta['effect'] }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('transakcijas.create', ['tip' => $tip]) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left-right me-1"></i> Promeni magacin
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Početna
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Proverite unete podatke:</div>
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('transakcijas.store') }}" method="POST" id="transakcijaForm" novalidate>
        @csrf
        <input type="hidden" name="tip" value="{{ $tip }}">

        <div class="card shadow-sm mb-4">
            <div class="card-header py-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-search text-pharmacy me-2"></i>Stanje u magacinu i dodavanje stavke</h2>
                <div class="input-group input-group-sm" style="max-width: 280px;">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" id="robaSearch" placeholder="Pretraga po šifri ili nazivu...">
                </div>
            </div>
            <div class="card-body p-4">
                @if ($robas->isEmpty())
                    <div class="text-center text-muted py-3">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        U ovom magacinu trenutno nema raspoloživih artikala.
                    </div>
                @else
                    <div class="table-responsive border rounded mb-3" style="max-height: 220px; overflow-y: auto;">
                        <table class="table table-hover table-sm align-middle mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th class="ps-3">Šifra</th>
                                    <th>Artikal</th>
                                    <th class="text-end">Cena</th>
                                    <th class="text-end pe-3">Na stanju</th>
                                </tr>
                            </thead>
                            <tbody id="stockTableBody"></tbody>
                        </table>
                    </div>

                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label for="pickerRoba" class="form-label fw-semibold small mb-1">Izabrani artikal</label>
                            <select class="form-select" id="pickerRoba">
                                <option value="">— Izaberite iz tabele iznad ili liste —</option>
                                @foreach ($robas as $roba)
                                    @php
                                        $qty = $robasData[$roba->id]['kolicina'] ?? 0;
                                    @endphp
                                    <option value="{{ $roba->id }}">
                                        [{{ $roba->sifra }}] {{ $roba->naziv }} ({{ $qty }} kom)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-4 col-md-2">
                            <label for="pickerCena" class="form-label fw-semibold small mb-1">Cena (RSD)</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="pickerCena" value="0.00">
                        </div>

                        <div class="col-sm-4 col-md-2">
                            <label for="pickerKolicina" class="form-label fw-semibold small mb-1">Količina</label>
                            <input type="number" step="1" min="1" class="form-control" id="pickerKolicina" value="1">
                        </div>

                        <div class="col-sm-4 col-md-3">
                            <button type="button" class="btn btn-pharmacy w-100" id="addStavkaBtn">
                                <i class="bi bi-plus-lg me-1"></i> Dodaj stavku
                            </button>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center mt-2 small text-muted">
                        <div id="selectedInfo">Kliknite na red u tabeli ili izaberite artikal iz liste.</div>
                        <div>Iznos stavke: <strong id="linePreview" class="text-dark">0,00 RSD</strong></div>
                    </div>
                    <div class="text-danger small mt-2 d-none" id="itemErrorBox"></div>
                @endif
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-list-check text-pharmacy me-2"></i>Stavke dokumenta</h2>
                <span class="badge bg-pharmacy-subtle text-pharmacy rounded-pill" id="itemsCountBadge">0</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Šifra</th>
                            <th>Artikal</th>
                            <th class="text-end">Jed. cena</th>
                            <th class="text-end" style="width: 130px;">Količina</th>
                            <th class="text-end">Iznos</th>
                            <th class="pe-4 text-end"></th>
                        </tr>
                    </thead>
                    <tbody id="stavkeBody"></tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="4" class="text-end">Ukupno:</th>
                            <th class="text-end text-pharmacy fs-6 text-nowrap" id="grandTotal">0,00 RSD</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="datum" class="form-label fw-semibold small">Datum i vreme <span class="text-danger">*</span></label>
                        <input
                            type="datetime-local"
                            class="form-control @error('datum') is-invalid @enderror"
                            id="datum"
                            name="datum"
                            value="{{ old('datum', now()->format('Y-m-d\TH:i')) }}"
                            required
                        >
                    </div>
                    <div class="col-md-8">
                        <label for="razlog" class="form-label fw-semibold small">
                            Razlog / Napomena
                            @if ($tip === 'rashod')
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <input
                            type="text"
                            class="form-control @error('razlog') is-invalid @enderror"
                            id="razlog"
                            name="razlog"
                            value="{{ old('razlog') }}"
                            placeholder="{{ $tip === 'rashod' ? 'npr. Istekao rok trajanja / oštećena ambalaža' : 'Opciono...' }}"
                            @required($tip === 'rashod')
                        >
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center gap-2 mt-4">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                        Otkaži {{ mb_strtolower($tip === 'porudzbina' ? 'porudžbinu' : $tip) }}
                    </a>
                    <button type="submit" class="btn btn-pharmacy px-4 fw-semibold">
                        <i class="bi bi-check-lg me-1"></i> {{ $meta['btn'] }}
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        const magacinId = {{ (int) $magacin->id }};
        const robasData = @json($robasData);
        const checkStock = @json($meta['check_stock']);
        const stareStavke = @json($stareStavke);

        const robaSearch = document.getElementById('robaSearch');
        const stockTableBody = document.getElementById('stockTableBody');
        const pickerRoba = document.getElementById('pickerRoba');
        const pickerCena = document.getElementById('pickerCena');
        const pickerKolicina = document.getElementById('pickerKolicina');
        const linePreview = document.getElementById('linePreview');
        const selectedInfo = document.getElementById('selectedInfo');
        const itemErrorBox = document.getElementById('itemErrorBox');
        const addStavkaBtn = document.getElementById('addStavkaBtn');
        const stavkeBody = document.getElementById('stavkeBody');
        const itemsCountBadge = document.getElementById('itemsCountBadge');
        const grandTotalEl = document.getElementById('grandTotal');
        const form = document.getElementById('transakcijaForm');

        let stavke = [];

        function formatRsd(val) {
            return Number(val || 0).toLocaleString('sr-RS', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' RSD';
        }

        function showError(msg) {
            if (!itemErrorBox) return;
            itemErrorBox.textContent = msg;
            itemErrorBox.classList.remove('d-none');
        }

        function clearError() {
            if (!itemErrorBox) return;
            itemErrorBox.textContent = '';
            itemErrorBox.classList.add('d-none');
        }

        function updateLinePreview() {
            if (!linePreview) return;
            const cena = parseFloat(pickerCena?.value) || 0;
            const kolicina = parseInt(pickerKolicina?.value, 10) || 0;
            linePreview.textContent = formatRsd(cena * kolicina);
        }

        function selectRoba(robaId) {
            if (!pickerRoba) return;
            pickerRoba.value = String(robaId || '');
            clearError();
            const r = robasData[String(pickerRoba.value)];
            if (!r) {
                selectedInfo.textContent = 'Kliknite na red u tabeli ili izaberite artikal iz liste.';
                pickerCena.value = '0.00';
                updateLinePreview();
                renderStockTable();
                return;
            }
            pickerCena.value = Number(r.cena || 0).toFixed(2);
            const qtyCls = r.kolicina > 0 ? 'text-success' : 'text-danger';
            const rok = r.rok_trajanja ? ` · Rok trajanja: <strong>${r.rok_trajanja}</strong>` : '';
            selectedInfo.innerHTML = `Na stanju u ovom magacinu: <strong class="${qtyCls}">${r.kolicina} kom</strong>${rok}`;
            updateLinePreview();
            renderStockTable();
        }

        function renderStockTable() {
            if (!stockTableBody) return;
            const query = (robaSearch?.value || '').trim().toLowerCase();
            const list = Object.values(robasData).filter(r => {
                if (!query) return true;
                return r.naziv.toLowerCase().includes(query) || r.sifra.toLowerCase().includes(query);
            });

            if (list.length === 0) {
                stockTableBody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-3">Nema pronađenih artikala.</td></tr>';
                return;
            }

            stockTableBody.innerHTML = list.map(r => {
                const qtyClass = r.kolicina === 0
                    ? 'bg-danger-subtle text-danger'
                    : (r.kolicina <= r.min_kolicina ? 'bg-warning-subtle text-warning-emphasis' : 'bg-success-subtle text-success');
                const expiryTag = r.istekao_rok
                    ? '<span class="badge bg-danger ms-1">istekao rok</span>'
                    : (r.uskoro_istice ? '<span class="badge bg-warning text-dark ms-1">ističe</span>' : '');
                const activeClass = String(pickerRoba?.value) === String(r.id) ? 'table-active' : '';

                return `
                    <tr class="stock-row ${activeClass}" style="cursor: pointer;" data-roba-id="${r.id}">
                        <td class="ps-3 font-monospace small">${r.sifra}</td>
                        <td><span class="fw-semibold small">${r.naziv}</span>${expiryTag}</td>
                        <td class="text-end small text-nowrap">${formatRsd(r.cena)}</td>
                        <td class="text-end pe-3"><span class="badge ${qtyClass} rounded-pill">${r.kolicina} kom</span></td>
                    </tr>
                `;
            }).join('');

            stockTableBody.querySelectorAll('.stock-row').forEach(row => {
                row.addEventListener('click', () => selectRoba(row.dataset.robaId));
            });
        }

        function renderStavke() {
            itemsCountBadge.textContent = stavke.length;

            if (stavke.length === 0) {
                stavkeBody.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Još uvek niste dodali nijednu stavku.
                        </td>
                    </tr>
                `;
                grandTotalEl.textContent = formatRsd(0);
                return;
            }

            let total = 0;
            stavkeBody.innerHTML = stavke.map((s, idx) => {
                const r = robasData[String(s.roba_id)];
                const iznos = Number(s.cena) * Number(s.kolicina);
                total += iznos;
                const maxAttr = checkStock && r ? `max="${r.kolicina}"` : '';

                return `
                    <tr>
                        <td class="ps-4 font-monospace small">${r ? r.sifra : '—'}</td>
                        <td class="fw-semibold">
                            ${r ? r.naziv : 'Artikal #' + s.roba_id}
                            <input type="hidden" name="stavke[${idx}][magacin_id]" value="${magacinId}">
                            <input type="hidden" name="stavke[${idx}][roba_id]" value="${s.roba_id}">
                            <input type="hidden" name="stavke[${idx}][cena]" value="${s.cena}">
                        </td>
                        <td class="text-end text-nowrap">${formatRsd(s.cena)}</td>
                        <td class="text-end">
                            <input
                                type="number"
                                step="1"
                                min="1"
                                ${maxAttr}
                                name="stavke[${idx}][kolicina]"
                                value="${s.kolicina}"
                                data-index="${idx}"
                                class="form-control form-control-sm text-end qty-inline-input"
                            >
                        </td>
                        <td class="text-end text-nowrap fw-semibold">${formatRsd(iznos)}</td>
                        <td class="pe-4 text-end">
                            <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 remove-btn" data-index="${idx}">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');

            grandTotalEl.textContent = formatRsd(total);

            stavkeBody.querySelectorAll('.qty-inline-input').forEach(input => {
                input.addEventListener('change', () => {
                    clearError();
                    const idx = Number(input.dataset.index);
                    const novaKol = parseInt(input.value, 10);
                    if (Number.isNaN(novaKol) || novaKol < 1) {
                        input.value = stavke[idx].kolicina;
                        return;
                    }
                    if (checkStock) {
                        const r = robasData[String(stavke[idx].roba_id)];
                        const dostupno = Number(r?.kolicina || 0);
                        if (novaKol > dostupno) {
                            showError(`Nema dovoljno robe na stanju. Dostupno: ${dostupno} kom.`);
                            input.value = stavke[idx].kolicina;
                            return;
                        }
                    }
                    stavke[idx].kolicina = novaKol;
                    renderStavke();
                });
            });

            stavkeBody.querySelectorAll('.remove-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    stavke.splice(Number(btn.dataset.index), 1);
                    renderStavke();
                });
            });
        }

        if (robaSearch) robaSearch.addEventListener('input', renderStockTable);
        if (pickerRoba) pickerRoba.addEventListener('change', () => selectRoba(pickerRoba.value));
        if (pickerCena) pickerCena.addEventListener('input', updateLinePreview);
        if (pickerKolicina) pickerKolicina.addEventListener('input', updateLinePreview);

        if (addStavkaBtn) {
            addStavkaBtn.addEventListener('click', () => {
                clearError();
                const robaId = Number(pickerRoba.value);
                const cena = parseFloat(pickerCena.value);
                const kolicina = parseInt(pickerKolicina.value, 10);

                if (!robaId) {
                    showError('Izaberite lek ili artikal.');
                    return;
                }
                if (Number.isNaN(cena) || cena < 0) {
                    showError('Unesite validnu cenu.');
                    return;
                }
                if (Number.isNaN(kolicina) || kolicina < 1) {
                    showError('Količina mora biti najmanje 1.');
                    return;
                }

                const existingIdx = stavke.findIndex(s => s.roba_id === robaId);
                const novaKolicina = (existingIdx >= 0 ? stavke[existingIdx].kolicina : 0) + kolicina;

                if (checkStock) {
                    const dostupno = Number((robasData[String(robaId)] || {}).kolicina || 0);
                    if (novaKolicina > dostupno) {
                        showError(`Nema dovoljno robe na stanju. Dostupno: ${dostupno} kom, traženo ukupno: ${novaKolicina} kom.`);
                        return;
                    }
                }

                if (existingIdx >= 0) {
                    stavke[existingIdx].kolicina = novaKolicina;
                    stavke[existingIdx].cena = cena;
                } else {
                    stavke.push({ roba_id: robaId, cena, kolicina });
                }

                pickerKolicina.value = 1;
                updateLinePreview();
                renderStavke();
            });
        }

        form.addEventListener('submit', (e) => {
            if (stavke.length === 0) {
                e.preventDefault();
                showError('Morate dodati bar jednu stavku u dokument.');
            }
        });

        if (Array.isArray(stareStavke) && stareStavke.length > 0) {
            stavke = stareStavke.map(s => ({
                roba_id: Number(s.roba_id),
                cena: parseFloat(s.cena) || 0,
                kolicina: parseInt(s.kolicina, 10) || 1,
            }));
        }

        renderStockTable();
        renderStavke();
    </script>
@endpush
