@extends('layouts.guest')

@section('title', 'Daftar — Hariku')
@section('auth-screen', 'true')

@section('content')
    <section class="relative flex min-h-screen min-h-svh w-full flex-col overflow-hidden bg-[#F5F3EE] text-[#2C2A27]">
        <header class="relative flex min-h-[30svh] shrink-0 flex-col justify-end overflow-hidden bg-[#EAE7F2] px-6 pb-11 pt-7 sm:px-10">
            <div class="relative mx-auto w-full max-w-2xl">
                <a href="{{ route('welcome') }}" class="inline-flex items-center gap-2 text-sm font-medium text-[#55514C] transition hover:text-[#2C2A27]">
                    <span aria-hidden="true">&larr;</span>
                    Kembali
                </a>
                <h1 class="mt-4 text-2xl font-bold leading-tight tracking-tight sm:text-3xl">Create Your Account</h1>
                <p class="mt-1.5 max-w-md text-xs leading-relaxed text-[#625E58] sm:text-sm">
                    Buat akun dan mulai abadikan cerita visualmu.
                </p>
            </div>
        </header>

        <div class="relative -mt-6 flex flex-1 flex-col rounded-t-[2rem] border-t border-[#E2DED4] bg-[#FBFAF7] px-6 pb-[max(1.5rem,env(safe-area-inset-bottom))] pt-6 sm:px-10">
            <div class="flex w-full flex-1 flex-col">
                @if ($errors->any())
                    <div class="mb-3 rounded-xl border border-[#E6D4C7] bg-[#F8F0EA] px-3.5 py-2.5 text-xs text-[#55463D]">
                        <ul class="list-inside list-disc space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="flex w-full flex-1 flex-col gap-3">
                    @csrf

                    <div>
                        <label for="username" class="block text-xs font-semibold uppercase tracking-wider text-[#4C4944]">
                            Username
                        </label>
                        <input id="username"
                               type="text"
                               name="username"
                               value="{{ old('username') }}"
                               required
                               autocomplete="username"
                               placeholder="Pilih username"
                               class="mt-1 w-full rounded-xl border border-[#D8D2C5] bg-[#F7F5F0] px-3.5 py-2.5 text-sm text-[#2C2A27] placeholder-[#77736C] outline-none transition focus:border-[#9389B5] focus:ring-2 focus:ring-[#9389B5]/20">
                        <p class="mt-1 text-[11px] text-[#77736C]">
                            Huruf kecil, angka, titik, atau garis bawah.
                        </p>
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#4C4944]">
                            Email
                        </label>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autocomplete="email"
                               placeholder="nama@email.com"
                               class="mt-1 w-full rounded-xl border border-[#D8D2C5] bg-[#F7F5F0] px-3.5 py-2.5 text-sm text-[#2C2A27] placeholder-[#77736C] outline-none transition focus:border-[#9389B5] focus:ring-2 focus:ring-[#9389B5]/20">
                        <button id="gmail-suggestion"
                                type="button"
                                hidden
                                class="mt-2 rounded-full border border-[#D8D4E3] bg-[#EAE7F2] px-3 py-1.5 text-xs font-medium text-[#51496C] transition hover:bg-[#DCD7E9] focus:outline-none focus:ring-2 focus:ring-[#9389B5]/30">
                            <span class="font-semibold">@gmail.com</span>
                        </button>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#4C4944]">
                            Password
                        </label>
                        <div class="relative mt-1">
                            <input id="password"
                                   type="password"
                                   name="password"
                                   required
                                   autocomplete="new-password"
                                   placeholder="Buat password"
                                   class="w-full rounded-xl border border-[#D8D2C5] bg-[#F7F5F0] py-2.5 pl-3.5 pr-11 text-sm text-[#2C2A27] placeholder-[#77736C] outline-none transition focus:border-[#9389B5] focus:ring-2 focus:ring-[#9389B5]/20">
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

                    <button type="submit"
                            class="mt-auto w-full rounded-xl bg-[#E9DDB8] px-4 py-3 text-sm font-bold text-[#39352B] transition hover:bg-[#DCD7E9] focus:outline-none focus:ring-2 focus:ring-[#9389B5] focus:ring-offset-2 focus:ring-offset-[#FBFAF7]">
                        Get Started
                    </button>
                </form>

                <p class="mt-4 border-t border-[#E2DED4] pt-3 text-center text-xs text-[#625E58]">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-[#766C9B] transition hover:text-[#51496C] hover:underline">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </div>
    </section>

    <script>
        const emailInput = document.getElementById('email');
        const gmailSuggestion = document.getElementById('gmail-suggestion');

        const updateGmailSuggestion = () => {
            const email = emailInput.value.trim();
            gmailSuggestion.hidden = email.length === 0 || /@gmail\.com$/i.test(email);
        };

        emailInput.addEventListener('input', updateGmailSuggestion);
        updateGmailSuggestion();

        gmailSuggestion.addEventListener('click', () => {
            const email = emailInput.value.trim();
            const atIndex = email.lastIndexOf('@');

            emailInput.value = atIndex === email.length - 1
                ? `${email}gmail.com`
                : atIndex >= 0
                    ? `${email.slice(0, atIndex)}@gmail.com`
                    : `${email}@gmail.com`;

            emailInput.focus();
            emailInput.setSelectionRange(emailInput.value.length, emailInput.value.length);
            updateGmailSuggestion();
        });
    </script>
@endsection
