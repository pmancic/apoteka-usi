@extends('layouts.app')

@section('title', 'Odabir magacina')

@php
    $nazivi = [
        'porudzbina' => 'Poručivanje',
        'prijem' => 'Prijem robe',
        'prodaja' => 'Prodaja',
        'rashod' => 'Rashod',
    ];
@endphp

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="text-center mb-4">
                <h1 class="h3 fw-bold mb-1">Odabir magacina:</h1>
                <p class="text-muted small mb-0">{{ $nazivi[$tip] ?? 'Transakcija' }}</p>
            </div>

            <div class="d-flex justify-content-end mb-2">
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Nazad</a>
            </div>

            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Naziv</th>
                                <th>Lokacija</th>
                                <th class="text-end pe-4"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($magacini as $magacin)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $magacin->naziv }}</td>
                                    <td class="text-muted">{{ $magacin->adresa }}</td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('transakcijas.create', ['tip' => $tip, 'magacin_id' => $magacin->id]) }}" class="btn btn-pharmacy btn-sm">Izaberi</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Trenutno nema dostupnih magacina u sistemu.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
