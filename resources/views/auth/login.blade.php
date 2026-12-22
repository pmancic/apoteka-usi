@extends('layouts.app')

@section('title', 'Prijava')

@section('content')
    <div class="row justify-content-center align-items-center py-4">
        <div class="col-md-7 col-lg-5">
            <div class="text-center mb-4">
                <div class="bg-pharmacy-subtle text-pharmacy rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                    <i class="bi bi-capsule fs-2"></i>
                </div>
                <h1 class="h3 fw-bold mb-1">Apoteka USI</h1>
                <p class="text-muted mb-0">Prijavite se svojim korisničkim nalogom</p>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <form action="{{ route('login.attempt') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold">Korisničko ime</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                <input
                                    type="text"
                                    class="form-control @error('username') is-invalid @enderror"
                                    id="username"
                                    name="username"
                                    value="{{ old('username') }}"
                                    placeholder="npr. mpetrovic"
                                    autocomplete="username"
                                    autofocus
                                    required
                                >
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Lozinka</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                                <input
                                    type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    id="password"
                                    name="password"
                                    placeholder="Unesite lozinku"
                                    autocomplete="current-password"
                                    required
                                >
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                            <label class="form-check-label text-muted small" for="remember">
                                Zapamti me na ovom uređaju
                            </label>
                        </div>

                        <button type="submit" class="btn btn-pharmacy w-100 py-2 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Prijavi se
                        </button>
                    </form>
                </div>
            </div>

            @if ($demoNalozi->isNotEmpty())
                <div class="card shadow-sm">
                    <div class="card-header py-2">
                        <span class="small fw-semibold text-muted"><i class="bi bi-info-circle me-1"></i> Test nalozi (lozinka: <code>password</code>)</span>
                    </div>
                    <div class="list-group list-group-flush">
                        @foreach ($demoNalozi as $nalog)
                            <button
                                type="button"
                                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center demo-login-btn"
                                data-username="{{ $nalog->username }}"
                            >
                                <div>
                                    <div class="fw-semibold small">{{ $nalog->puno_ime }}</div>
                                    <div class="text-muted small font-monospace">{{ $nalog->username }}</div>
                                </div>
                                <span class="badge bg-pharmacy-subtle text-pharmacy rounded-pill">{{ $nalog->ulogaLabel() }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.demo-login-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('username').value = btn.dataset.username;
                document.getElementById('password').value = 'password';
                document.getElementById('username').focus();
            });
        });
    </script>
@endpush
