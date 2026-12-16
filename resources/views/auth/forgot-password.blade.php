@extends('layouts.guest')

@section('title', 'Lupa Password — Hariku')

@section('content')
    <div class="mb-6">
        <h1 class="text-xl font-bold tracking-tight text-neutral-950">Atur Ulang Password</h1>
        <p class="mt-1 text-sm text-neutral-500">Masukkan email terdaftar untuk menerima tautan reset kata sandi.</p>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-xl border border-neutral-900 bg-neutral-950 px-3.5 py-2.5 text-xs text-white">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-800">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-neutral-700">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="mt-1.5 w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-neutral-950 focus:border-neutral-950 focus:outline-none">
        </div>

        <button type="submit"
                class="w-full rounded-xl bg-neutral-950 px-4 py-2.5 text-sm font-semibold text-white hover:bg-neutral-800 transition">
            Kirim Link Reset Password
        </button>
    </form>

    <p class="mt-6 border-t border-neutral-100 pt-5 text-center text-xs text-neutral-500">
        <a href="{{ route('login') }}" class="font-semibold text-neutral-950 hover:underline">&larr; Kembali ke halaman Login</a>
    </p>
@endsection