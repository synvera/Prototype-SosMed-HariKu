@extends('layouts.guest')

@section('title', 'Selamat Datang — Hariku')
@section('auth-screen', 'true')

@section('content')
    <section class="relative flex min-h-screen min-h-svh w-full flex-col overflow-hidden bg-[#F5F3EE] px-6 pb-[max(1.5rem,env(safe-area-inset-bottom))] pt-8 text-[#2C2A27] sm:px-10">
        <div class="relative mx-auto flex w-full max-w-2xl flex-1 flex-col">

            <div class="flex flex-1 flex-col items-center justify-center py-10 text-center">
                <div class="relative mb-8 grid h-48 w-48 place-items-center sm:h-56 sm:w-56">
                    <img src="{{ asset('image/logo_hariku.png') }}"
                         alt="Logo Hariku"
                         class="relative h-80 w-80 object-contain sm:h-40 sm:w-40">
                </div>
                <h1 class="mt-3 text-4xl font-bold leading-tight tracking-tight text-[#2C2A27] sm:text-5xl">
                    Welcome to Hariku
                </h1>
                <p class="mt-3 max-w-sm text-sm leading-relaxed text-[#625E58]">
                    Ruang untuk menyimpan momen dan berbagi cerita visualmu.
                </p>
            </div>

            <div class="flex w-full flex-col gap-3">
                <a href="{{ route('register') }}"
                   class="flex w-full items-center justify-center rounded-full bg-[#E9DDB8] px-5 py-4 text-sm font-bold text-[#39352B] transition hover:bg-[#DCD7E9] focus:outline-none focus:ring-2 focus:ring-[#9389B5] focus:ring-offset-2 focus:ring-offset-[#F5F3EE]">
                    Buat Akun
                </a>
                <a href="{{ route('login') }}"
                   class="flex w-full items-center justify-center rounded-full border border-[#D8D2C5] bg-[#FBFAF7] px-5 py-4 text-sm font-semibold text-[#51496C] transition hover:border-[#AFA8C5] hover:bg-[#EAE7F2] focus:outline-none focus:ring-2 focus:ring-[#9389B5] focus:ring-offset-2 focus:ring-offset-[#F5F3EE]">
                    Log In
                </a>
                <p class="pt-2 text-center text-[11px] text-[#77736C]">
                    Dengan melanjutkan, kamu menyetujui ketentuan penggunaan Hariku.
                </p>
            </div>
        </div>
    </section>
@endsection
