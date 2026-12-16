@extends('layouts.guest')

@section('title', 'Selamat Datang — Hariku')

@section('content')
    <section class="flex min-h-full flex-1 flex-col bg-[#F5F3EE] px-5 py-8 text-[#2C2A27] sm:px-8">
        <div class="mx-auto flex w-full max-w-2xl flex-1 flex-col gap-6">
            <header>
                <span class="inline-flex items-center gap-2 rounded-full border border-[#D8D4E3] bg-[#EAE7F2] px-3 py-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#51496C]">
                    Langkah pertama
                </span>
                <h1 class="mt-4 text-2xl font-bold tracking-tight sm:text-3xl">
                    Selamat datang di Hariku, {{ auth()->user()->name }}
                </h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-[#625E58]">
                    Sebelum mulai berbagi, luangkan waktu untuk memahami cara Hariku menjaga privasi dan kenyamanan komunitas.
                </p>
            </header>

            <section aria-labelledby="guidelines-heading" class="overflow-hidden rounded-2xl border border-[#E2DED4] bg-[#FBFAF7] shadow-sm">
                <div class="border-b border-[#E2DED4] px-5 py-4 sm:px-6">
                    <h2 id="guidelines-heading" class="text-sm font-bold text-[#2C2A27]">Panduan penggunaan</h2>
                    <p class="mt-1 text-xs text-[#77736C]">Hal penting sebelum Anda mulai</p>
                </div>

                <ol class="divide-y divide-[#EEEAE1] px-5 sm:px-6">
                    <li class="flex gap-4 py-4">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-[#EAE7F2] text-[11px] font-bold text-[#51496C]">01</span>
                        <p class="text-sm leading-relaxed text-[#625E58]">
                            <strong class="font-semibold text-[#39352B]">Atur privasi unggahan.</strong>
                            Postingan publik dapat dilihat komunitas, sedangkan postingan privat hanya dapat dilihat oleh Anda.
                        </p>
                    </li>
                    <li class="flex gap-4 py-4">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-[#F1EBD9] text-[11px] font-bold text-[#665B3F]">02</span>
                        <p class="text-sm leading-relaxed text-[#625E58]">
                            <strong class="font-semibold text-[#39352B]">Hormati karya dan privasi.</strong>
                            Bagikan konten yang Anda miliki atau berhak bagikan. Foto publik dapat diunduh; video tidak menyediakan unduhan langsung.
                        </p>
                    </li>
                    <li class="flex gap-4 py-4">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-[#EAE7F2] text-[11px] font-bold text-[#51496C]">03</span>
                        <p class="text-sm leading-relaxed text-[#625E58]">
                            <strong class="font-semibold text-[#39352B]">Berinteraksi dengan bijak.</strong>
                            Gunakan Like untuk menunjukkan apresiasi dan Save untuk menyimpan postingan ke arsip pribadi Anda.
                        </p>
                    </li>
                </ol>
            </section>

            @if ($errors->any())
                <div role="alert" class="rounded-xl border border-[#E6D4C7] bg-[#F8F0EA] px-4 py-3 text-sm text-[#55463D]">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('onboarding.complete') }}" class="mt-auto space-y-4">
                @csrf

                <label for="accept_terms" class="flex cursor-pointer items-start gap-3 rounded-xl border border-[#D8D4E3] bg-[#F1EFF6] p-4 transition has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-[#9389B5]/40">
                    <input id="accept_terms"
                           type="checkbox"
                           name="accept_terms"
                           value="1"
                           required
                           @checked(old('accept_terms'))
                           class="mt-0.5 h-4 w-4 shrink-0 rounded border-[#BEB7A4] bg-[#FBFAF7] text-[#766C9B] focus:ring-[#9389B5]">
                    <span class="text-sm leading-relaxed text-[#51496C]">
                        Saya telah membaca dan memahami panduan penggunaan Hariku di atas.
                        <span class="mt-1 block text-xs text-[#77736C]">Persetujuan diperlukan untuk melanjutkan.</span>
                    </span>
                </label>

                <button type="submit"
                        class="w-full rounded-xl bg-[#E9DDB8] px-4 py-3 text-sm font-semibold text-[#39352B] transition hover:bg-[#DCD7E9] focus:outline-none focus:ring-2 focus:ring-[#9389B5] focus:ring-offset-2 focus:ring-offset-[#F5F3EE]">
                    Saya Setuju &amp; Mulai
                </button>
            </form>
        </div>
    </section>
@endsection