@extends('layouts.app')

@section('title', 'Magacioner — Početna')

@section('content')
    @include('dashboards._kartice')

    <div class="card shadow-sm">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0">Odobrene porudžbine koje čekaju prijem</h2>
            <span class="badge bg-success-subtle text-success rounded-pill">{{ $porudzbineZaPrijem->count() }}</span>
        </div>
        @if ($porudzbineZaPrijem->isEmpty())
            <div class="card-body text-center text-muted py-4">Trenutno nema odobrenih porudžbina na čekanju.</div>
        @else
            <div class="list-group list-group-flush">
                @foreach ($porudzbineZaPrijem as $porudzbina)
                    <div class="list-group-item p-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                        <div>
                            <div class="fw-semibold">
                                Porudžbina #{{ $porudzbina->id }}
                                <span class="text-muted fw-normal small">&middot; {{ $porudzbina->stavkaTransakcijes->first()?->magacin?->naziv ?? 'Magacin' }}</span>
                            </div>
                            <div class="small text-muted">
                                {{ $porudzbina->datum?->format('d.m.Y. H:i') }} &middot; {{ $porudzbina->stavkaTransakcijes->count() }} stavki
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('transakcijas.show', $porudzbina) }}" class="btn btn-outline-secondary btn-sm">Detalji</a>
                            <form action="{{ route('transakcijas.prijem', $porudzbina) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">Evidentiraj prijem robe</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
