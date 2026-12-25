@extends('layouts.auth')

@section('title', 'Login Admin')

@section('content')
    <div class="rounded-lg border border-outline-variant bg-surface p-6 shadow-sm sm:p-8">
        <div class="flex items-center gap-2 text-label-md uppercase tracking-wider text-primary">
            <i data-lucide="lock" class="h-4 w-4" aria-hidden="true"></i>
            <span>Akses Terbatas Pengelola Resmi</span>
        </div>
        <h1 class="mt-3 font-headline text-headline-sm text-secondary">Login Administrator</h1>
        <p class="mt-2 text-body-md text-on-surface-variant">Masuk menggunakan akun pengelola resmi untuk mengakses panel manajemen portal akademik dan kemitraan industri.</p>

        @if (session('error'))
            <div class="mt-5 flex items-start gap-2.5 rounded-md bg-error-container px-4 py-3 text-body-md text-on-error-container" role="alert">
                <i data-lucide="alert-triangle" class="mt-0.5 h-4 w-4 shrink-0" aria-hidden="true"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if (session('status'))
            <div class="mt-5 rounded-md bg-success-container px-4 py-3 text-body-md text-on-success-container" role="status">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.attempt') }}" class="mt-6 space-y-5" novalidate>
            @csrf

            <div>
                <label for="email" class="field-label">Alamat Email</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-outline">
                        <i data-lucide="mail" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           placeholder="nama@politeknikciptateknologi.ac.id"
                           class="field-input pl-10 @error('email') field-input-error @enderror">
                </div>
                @error('email')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div x-data="{ showPassword: false }">
                <label for="password" class="field-label">Kata Sandi</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-outline">
                        <i data-lucide="lock" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                    <input id="password" :type="showPassword ? 'text' : 'password'" type="password" name="password" required autocomplete="current-password"
                           placeholder="Masukkan kata sandi"
                           class="field-input pl-10 pr-11 @error('password') field-input-error @enderror">
                    <button type="button" @click="showPassword = ! showPassword"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-on-surface-variant hover:text-primary"
                            :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'">
                        <i data-lucide="eye" x-show="! showPassword" class="h-4 w-4" aria-hidden="true"></i>
                        <i data-lucide="eye-off" x-show="showPassword" x-cloak class="h-4 w-4" aria-hidden="true"></i>
                    </button>
                </div>
                @error('password')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <label for="remember" class="inline-flex items-center gap-2 text-body-md text-on-surface-variant">
                    <input id="remember" type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary">
                    <span>Ingat saya di perangkat ini</span>
                </label>
                <span class="text-body-sm text-on-surface-variant">Bantuan IT: Ext. 105</span>
            </div>

            <button type="submit" class="btn-primary w-full px-6 py-3">
                <i data-lucide="log-in" class="h-4 w-4" aria-hidden="true"></i>
                Masuk ke Dashboard
            </button>
        </form>
    </div>

    <a href="{{ route('home') }}" class="mt-6 inline-flex w-full items-center justify-center gap-1.5 text-label-md text-on-surface-variant transition-colors hover:text-primary">
        <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i>
        Kembali ke Beranda Portal
    </a>
@endsection
