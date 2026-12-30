@extends('layout')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">

        <div class="text-center mb-4">
            <div class="auth-brand-icon mb-3">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h1 class="auth-title h4 mb-1">Portal Admin</h1>
            <p class="text-muted small mb-0">Masuk untuk mengelola studio, pelanggan, dan reservasi.</p>
        </div>

        @if(session('error'))
            <div class="auth-alert d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="auth-label">Email Admin</label>
                <input type="email"
                       id="email"
                       name="email"
                       class="form-control auth-input @error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       placeholder="Masukkan Email"
                       autocomplete="username"
                       autofocus
                       required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="auth-label">Password</label>
                <div class="input-group auth-input-group">
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control auth-input @error('password') is-invalid @enderror"
                           placeholder="Masukkan password"
                           autocomplete="current-password"
                           required>
                    <button type="button"
                            class="btn auth-toggle-btn btn-password-toggle"
                            data-target="password"
                            aria-label="Tampilkan atau sembunyikan password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-auth-submit w-100 mb-3">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
            </button>
        </form>

        <div class="text-center pt-2 border-top">
            <a href="{{ url('/') }}" class="auth-back-link">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

    </div>
</div>

<script src="{{ asset('js/admin.js') }}"></script>
@endsection