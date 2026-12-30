@extends('layouts.app')

@section('title', 'Izmena: ' . $transakcija->tipLabel() . ' #' . $transakcija->id)

@section('content')
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('transakcijas.index') }}" class="text-pharmacy text-decoration-none">Transakcije</a></li>
            <li class="breadcrumb-item"><a href="{{ route('transakcijas.show', $transakcija) }}" class="text-pharmacy text-decoration-none">{{ $transakcija->tipLabel() }} #{{ $transakcija->id }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Izmena</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Izmena dokumenta: {{ $transakcija->tipLabel() }} #{{ $transakcija->id }}</h1>
            <p class="text-muted small mb-0">Magacin: <strong>{{ $magacin->naziv }}</strong> &middot; Izmene automatski usklađuju stanje zaliha.</p>
        </div>
        <a href="{{ route('transakcijas.show', $transakcija) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Nazad na detalje
        </a>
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

    <form action="{{ route('transakcijas.update', $transakcija) }}" method="POST" id="transakcijaForm" novalidate>
        @csrf
        @method('PUT')

        <div class="card shadow-sm mb-4">
            <div class="card-header py-3">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-plus-circle text-pharmacy me-2"></i>Dodaj stavku</h2>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 align-items-end">
                    <div class="col-md-6 col-lg-3">
                        <label for="pickerMagacin" class="form-label fw-semibold small mb-1">Magacin</label>
                        <select class="form-select" id="pickerMagacin">
                            @foreach ($magacini as $m)
                                <option value="{{ $m->id }}" @selected($m->id === $magacin->id)>{{ $m->naziv }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label for="pickerRoba" class="form-label fw-semibold small mb-1">Lek / Artikal</label>
                        <select class="form-select" id="pickerRoba">
                            <option value="">— Izaberite artikal —</option>
                            @foreach ($robas as $roba)
                                <option value="{{ $roba->id }}">[{{ $roba->sifra }}] {{ $roba->naziv }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-4 col-lg-2">
                        <label for="pickerCena" class="form-label fw-semibold small mb-1">Cena (RSD)</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="pickerCena" value="0.00">
                    </div>

                    <div class="col-sm-4 col-lg-2">
                        <label for="pickerKolicina" class="form-label fw-semibold small mb-1">Količina</label>
                        <input type="number" step="1" min="1" class="form-control" id="pickerKolicina" value="1">
                    </div>

                    <div class="col-sm-4 col-lg-2">
                        <button type="button" class="btn btn-pharmacy w-100" id="addStavkaBtn">
                            <i class="bi bi-plus-lg me-1"></i> Dodaj
                        </button>
                    </div>
                </div>
                <div class="text-danger small mt-2 d-none" id="itemErrorBox"></div>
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
                            <th>Artikal / Magacin</th>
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
                            value="{{ old('datum', $transakcija->datum?->format('Y-m-d\TH:i')) }}"
                            required
                        >
                    </div>
                    <div class="col-md-8">
                        <label for="razlog" class="form-label fw-semibold small">
                            Razlog / Napomena
                            @if ($transakcija->tip === 'rashod')
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <input
                            type="text"
                            class="form-control @error('razlog') is-invalid @enderror"
                            id="razlog"
                            name="razlog"
                            value="{{ old('razlog', $transakcija->razlog) }}"
                            @required($transakcija->tip === 'rashod')
                        >
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('transakcijas.show', $transakcija) }}" class="btn btn-outline-secondary">Odustani</a>
                    <button type="submit" class="btn btn-pharmacy px-4 fw-semibold">
                        <i class="bi bi-check-lg me-1"></i> Sačuvaj izmene
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        const defaultMagacinId = {{ (int) $magacin->id }};
        const robasData = @json($robasData);
        const magaciniData = @json($magacini->pluck('naziv', 'id'));
        const pickerMagacin = document.getElementById('pickerMagacin');
        const pocetneStavke = @json(old('stavke', $postojeceStavke));

        const pickerRoba = document.getElementById('pickerRoba');
        const pickerCena = document.getElementById('pickerCena');
        const pickerKolicina = document.getElementById('pickerKolicina');
        const itemErrorBox = document.getElementById('itemErrorBox');
        const addStavkaBtn = document.getElementById('addStavkaBtn');
        const stavkeBody = document.getElementById('stavkeBody');
        const itemsCountBadge = document.getElementById('itemsCountBadge');
        const grandTotalEl = document.getElementById('grandTotal');
        const form = document.getElementById('transakcijaForm');

        let stavke = (pocetneStavke || []).map(s => ({
            magacin_id: Number(s.magacin_id || defaultMagacinId),
            roba_id: Number(s.roba_id),
            cena: parseFloat(s.cena) || 0,
            kolicina: parseInt(s.kolicina, 10) || 1,
        }));

        function formatRsd(val) {
            return Number(val || 0).toLocaleString('sr-RS', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' RSD';
        }

        function showError(msg) {
            itemErrorBox.textContent = msg;
            itemErrorBox.classList.remove('d-none');
        }

        function clearError() {
            itemErrorBox.textContent = '';
            itemErrorBox.classList.add('d-none');
        }

        function renderStavke() {
            itemsCountBadge.textContent = stavke.length;

            if (stavke.length === 0) {
                stavkeBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-5">Nema stavki u dokumentu.</td></tr>';
                grandTotalEl.textContent = formatRsd(0);
                return;
            }

            let total = 0;
            stavkeBody.innerHTML = stavke.map((s, idx) => {
                const r = robasData[String(s.roba_id)];
                const iznos = Number(s.cena) * Number(s.kolicina);
                total += iznos;

                return `
                    <tr>
                        <td class="ps-4 font-monospace small">${r ? r.sifra : '—'}</td>
                        <td class="fw-semibold">
                            ${r ? r.naziv : 'Artikal #' + s.roba_id}
                            <div class="small text-muted fw-normal">${magaciniData[String(s.magacin_id)] || ''}</div>
                            <input type="hidden" name="stavke[${idx}][magacin_id]" value="${s.magacin_id}">
                            <input type="hidden" name="stavke[${idx}][roba_id]" value="${s.roba_id}">
                            <input type="hidden" name="stavke[${idx}][cena]" value="${s.cena}">
                        </td>
                        <td class="text-end text-nowrap">${formatRsd(s.cena)}</td>
                        <td class="text-end">
                            <input
                                type="number"
                                step="1"
                                min="1"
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
                    const idx = Number(input.dataset.index);
                    const novaKol = parseInt(input.value, 10);
                    if (Number.isNaN(novaKol) || novaKol < 1) {
                        input.value = stavke[idx].kolicina;
                        return;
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

        pickerRoba.addEventListener('change', () => {
            clearError();
            const r = robasData[String(pickerRoba.value)];
            if (r) {
                pickerCena.value = Number(r.cena || 0).toFixed(2);
            }
        });

        addStavkaBtn.addEventListener('click', () => {
            clearError();
            const robaId = Number(pickerRoba.value);
            const cena = parseFloat(pickerCena.value);
            const kolicina = parseInt(pickerKolicina.value, 10);

            if (!robaId) {
                showError('Izaberite lek ili artikal.');
                return;
            }
            if (Number.isNaN(cena) || cena < 0 || Number.isNaN(kolicina) || kolicina < 1) {
                showError('Unesite validnu cenu i količinu.');
                return;
            }

            const magacinId = Number(pickerMagacin.value) || defaultMagacinId;
            const existingIdx = stavke.findIndex(s => s.roba_id === robaId && s.magacin_id === magacinId);
            if (existingIdx >= 0) {
                stavke[existingIdx].kolicina += kolicina;
                stavke[existingIdx].cena = cena;
            } else {
                stavke.push({ magacin_id: magacinId, roba_id: robaId, cena, kolicina });
            }

            pickerKolicina.value = 1;
            renderStavke();
        });

        form.addEventListener('submit', (e) => {
            if (stavke.length === 0) {
                e.preventDefault();
                showError('Morate imati bar jednu stavku u dokumentu.');
            }
        });

        renderStavke();
    </script>
@endpush
