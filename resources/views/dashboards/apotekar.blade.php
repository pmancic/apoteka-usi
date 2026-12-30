@extends('layouts.app')

@section('title', 'Apotekar — Početna')

@section('content')
    @include('dashboards._kartice')

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">Moje poslednje transakcije</h2>
                    <a href="{{ route('transakcijas.index') }}" class="small text-pharmacy text-decoration-none">Sve</a>
                </div>
                @if ($mojeTransakcije->isEmpty())
                    <div class="card-body text-center text-muted py-4">Još uvek nemate evidentiranih transakcija.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <tbody>
                                @foreach ($mojeTransakcije as $t)
                                    <tr>
                                        <td class="ps-4 text-muted">#{{ $t->id }}</td>
                                        <td>{{ $t->tipLabel() }}</td>
                                        <td class="small text-nowrap">{{ $t->datum?->format('d.m.Y. H:i') }}</td>
                                        <td class="text-end pe-4">
                                            <a href="{{ route('transakcijas.show', $t) }}" class="btn btn-outline-secondary btn-sm">Detalji</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">Moje porudžbine (status odobrenja)</h2>
                    <span class="badge bg-pharmacy-subtle text-pharmacy rounded-pill">{{ $mojiZahtevi->count() }}</span>
                </div>
                @if ($mojiZahtevi->isEmpty())
                    <div class="card-body text-center text-muted py-4">Nemate aktivnih porudžbina.</div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($mojiZahtevi as $zahtev)
                            <a href="{{ route('transakcijas.show', $zahtev) }}" class="list-group-item list-group-item-action p-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold">Porudžbina #{{ $zahtev->id }}</div>
                                    <div class="small text-muted">{{ $zahtev->stavkaTransakcijes->first()?->magacin?->naziv }} &middot; {{ $zahtev->datum?->format('d.m.Y. H:i') }}</div>
                                </div>
                                <span class="badge {{ $zahtev->statusBadgeClass() }} rounded-pill">{{ $zahtev->statusLabel() }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
