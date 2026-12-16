@extends('layouts.guest')

@section('title', 'Masuk — Hariku')
@section('auth-screen', 'true')

@section('content')
    <section class="relative flex min-h-screen min-h-svh w-full flex-col overflow-hidden bg-[#F5F3EE] text-[#2C2A27]">
        <header class="relative flex min-h-[34svh] shrink-0 flex-col justify-end overflow-hidden bg-[#EAE7F2] px-6 pb-12 pt-8 sm:px-10">
            <div class="relative mx-auto w-full max-w-2xl">
                <a href="{{ route('welcome') }}" class="inline-flex items-center gap-2 text-sm font-medium text-[#55514C] transition hover:text-[#2C2A27]">
                    <span aria-hidden="true">&larr;</span>
                    Kembali
                </a>
                <h1 class="mt-5 text-3xl font-bold leading-tight tracking-tight sm:text-4xl">Welcome Back</h1>
                <p class="mt-2 max-w-md text-sm leading-relaxed text-[#625E58]">
                    Masuk untuk melanjutkan momen dan cerita visualmu.
                </p>
            </div>
        </header>

        <div class="relative -mt-6 flex flex-1 flex-col rounded-t-[2rem] border-t border-[#E2DED4] bg-[#FBFAF7] px-6 pb-[max(1.5rem,env(safe-area-inset-bottom))] pt-7 sm:px-10">
            <div class="flex w-full flex-1 flex-col">
                @if (session('status'))
                    <div class="mb-4 rounded-xl border border-[#D8D4E3] bg-[#F0EEF5] px-3.5 py-2.5 text-xs font-medium text-[#51496C]">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-[#E6D4C7] bg-[#F8F0EA] px-3.5 py-2.5 text-xs text-[#55463D]">
                        <ul class="list-inside list-disc space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="flex w-full flex-1 flex-col gap-4">
                    @csrf

                    <div>
                        <label for="login" class="block text-xs font-semibold uppercase tracking-wider text-[#4C4944]">
                            Username atau Email
                        </label>
                        <input id="login"
                               type="text"
                               name="login"
                               value="{{ old('login') }}"
                               required
                               autofocus
                               autocomplete="username"
                               placeholder="Masukkan username atau email"
                               class="mt-1.5 w-full rounded-xl border border-[#D8D2C5] bg-[#F7F5F0] px-3.5 py-3 text-sm text-[#2C2A27] placeholder-[#77736C] outline-none transition focus:border-[#9389B5] focus:ring-2 focus:ring-[#9389B5]/20">
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#4C4944]">
                                Password
                            </label>
                            <a href="{{ route('password.request') }}"
                               class="text-xs font-medium text-[#766C9B] transition hover:text-[#51496C] hover:underline">
                                Lupa password?
                            </a>
                        </div>

                        <div class="relative mt-1.5">
                            <input id="password"
                                   type="password"
                                   name="password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="Masukkan password"
                                   class="w-full rounded-xl border border-[#D8D2C5] bg-[#F7F5F0] py-3 pl-3.5 pr-11 text-sm text-[#2C2A27] placeholder-[#77736C] outline-none transition focus:border-[#9389B5] focus:ring-2 focus:ring-[#9389B5]/20">
                            <button type="button"
                                    data-toggle-password="password"
                                    aria-label="Tampilkan password"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-[#77736C] transition hover:text-[#766C9B]">
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12z"/>
                                    <circle cx="12" cy="12" r="2.75"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <label for="remember" class="inline-flex cursor-pointer items-center gap-2 pt-1 text-xs text-[#4C4944]">
                        <input id="remember"
                               type="checkbox"
                               name="remember"
                               {{ old('remember') ? 'checked' : '' }}
                               class="h-4 w-4 rounded border-[#D8D2C5] bg-[#F7F5F0] text-[#766C9B] focus:ring-[#9389B5]">
                        <span>Ingat sesi saya</span>
                    </label>

                    <button type="submit"
                            class="mt-auto w-full rounded-xl bg-[#E9DDB8] px-4 py-3.5 text-sm font-bold text-[#39352B] transition hover:bg-[#DCD7E9] focus:outline-none focus:ring-2 focus:ring-[#9389B5] focus:ring-offset-2 focus:ring-offset-[#FBFAF7]">
                        Log In
                    </button>
                </form>

                <p class="mt-5 border-t border-[#E2DED4] pt-4 text-center text-xs text-[#625E58]">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-[#766C9B] transition hover:text-[#51496C] hover:underline">
                        Daftar sekarang
                    </a>
                </p>
            </div>
        </div>
    </section>
@endsection
