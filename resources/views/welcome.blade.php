@extends('layouts.app')

@section('title', 'Početna')

@section('content')
    <div class="p-4 p-md-5 mb-4 rounded-4 text-white shadow-sm" style="background: linear-gradient(135deg, #0d5c56 0%, #0f766e 60%, #14b8a6 100%);">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-white text-pharmacy mb-3 px-3 py-2 rounded-pill fw-semibold">
                    <i class="bi bi-heart-pulse me-1"></i> Apoteka USI
                </span>
                <h1 class="display-6 fw-bold mb-3">Sistem za upravljanje apotekom i magacinima</h1>
                <p class="lead mb-4 opacity-75">
                    Centralizovano praćenje artikala, zaliha po magacinima, transakcija (prijem, prodaja, rashod) i izveštaja.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('robas.create') }}" class="btn btn-light text-pharmacy fw-semibold px-4">
                        <i class="bi bi-plus-circle me-1"></i> Nova roba
                    </a>
                    <a href="{{ route('transakcijas.create') }}" class="btn btn-outline-light fw-semibold px-4">
                        <i class="bi bi-arrow-left-right me-1"></i> Nova transakcija
                    </a>
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-flex justify-content-center">
                <div class="bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 180px; height: 180px;">
                    <i class="bi bi-capsule-pill" style="font-size: 5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('robas.index') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm h-100 hover-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="bg-pharmacy-subtle text-pharmacy rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="bi bi-box-seam fs-4"></i>
                            </span>
                            <i class="bi bi-arrow-right text-muted"></i>
                        </div>
                        <h5 class="card-title fw-bold mb-1">Roba</h5>
                        <p class="card-text text-muted small mb-0">Katalog artikala sa šiframa, nazivima, opisima i stanjem po magacinima.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('magacins.index') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm h-100 hover-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="bg-primary-subtle text-primary rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="bi bi-building fs-4"></i>
                            </span>
                            <i class="bi bi-arrow-right text-muted"></i>
                        </div>
                        <h5 class="card-title fw-bold mb-1">Magacini</h5>
                        <p class="card-text text-muted small mb-0">Pregled svih magacina, njihovih adresa i trenutnih zaliha robe.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('transakcijas.index') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm h-100 hover-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="bg-warning-subtle text-warning-emphasis rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="bi bi-arrow-left-right fs-4"></i>
                            </span>
                            <i class="bi bi-arrow-right text-muted"></i>
                        </div>
                        <h5 class="card-title fw-bold mb-1">Transakcije</h5>
                        <p class="card-text text-muted small mb-0">Evidencija prijema, prodaje i rashoda sa stavkama transakcija.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('izvestajs.index') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm h-100 hover-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="bg-danger-subtle text-danger rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="bi bi-file-earmark-text fs-4"></i>
                            </span>
                            <i class="bi bi-arrow-right text-muted"></i>
                        </div>
                        <h5 class="card-title fw-bold mb-1">Izveštaji</h5>
                        <p class="card-text text-muted small mb-0">Kreiranje i pregled izveštaja po tipu transakcije i zaposlenom.</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
@endsection
