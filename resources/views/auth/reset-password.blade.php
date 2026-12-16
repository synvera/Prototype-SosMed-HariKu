@extends('layouts.guest')

@section('title', 'Buat Password Baru — Hariku')

@section('content')
    <div class="mb-6">
        <h1 class="text-xl font-bold tracking-tight text-neutral-950">Buat Password Baru</h1>
        <p class="mt-1 text-sm text-neutral-500">Tetapkan password baru yang kuat untuk akun Anda.</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-800">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-neutral-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required
                   class="mt-1.5 w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-neutral-950 focus:border-neutral-950 focus:outline-none">
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-neutral-700">Password Baru</label>
            <input id="password" type="password" name="password" required
                   class="mt-1.5 w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-neutral-950 focus:border-neutral-950 focus:outline-none">
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-neutral-700">Konfirmasi Password Baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                   class="mt-1.5 w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-neutral-950 focus:border-neutral-950 focus:outline-none">
        </div>

        <button type="submit"
                class="w-full rounded-xl bg-neutral-950 px-4 py-2.5 text-sm font-semibold text-white hover:bg-neutral-800 transition">
            Simpan Password Baru
        </button>
    </form>
@endsection