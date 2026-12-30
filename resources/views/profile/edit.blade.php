@extends('layouts.app')

@section('title', 'Moj profil')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <h1 class="h3 fw-bold mb-4"><i class="bi bi-person-circle text-pharmacy me-2"></i>Moj profil</h1>

            <div class="card shadow-sm mb-4">
                <div class="card-header py-3">
                    <h2 class="h6 fw-bold mb-0">Osnovni podaci</h2>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('profile.update') }}" novalidate>
                        @csrf
                        @method('PATCH')

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="ime" class="form-label fw-semibold">Ime</label>
                                <input id="ime" name="ime" type="text" class="form-control @error('ime') is-invalid @enderror" value="{{ old('ime', $user->ime) }}" required>
                                @error('ime')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="prezime" class="form-label fw-semibold">Prezime</label>
                                <input id="prezime" name="prezime" type="text" class="form-control @error('prezime') is-invalid @enderror" value="{{ old('prezime', $user->prezime) }}" required>
                                @error('prezime')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold">Korisničko ime</label>
                            <input id="username" name="username" type="text" class="form-control @error('username') is-invalid @enderror" value="{{ old('username', $user->username) }}" required>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <button type="submit" class="btn btn-pharmacy">Sačuvaj</button>
                            @if (session('status') === 'profile-updated')
                                <span class="text-success small">Sačuvano.</span>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header py-3">
                    <h2 class="h6 fw-bold mb-0">Promena lozinke</h2>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('password.update') }}" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-semibold">Trenutna lozinka</label>
                            <input id="current_password" name="current_password" type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" required>
                            @error('current_password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Nova lozinka</label>
                            <input id="password" name="password" type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" required>
                            @error('password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold">Potvrdi novu lozinku</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" required>
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <button type="submit" class="btn btn-pharmacy">Promeni lozinku</button>
                            @if (session('status') === 'password-updated')
                                <span class="text-success small">Lozinka je promenjena.</span>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
