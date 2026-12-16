@extends('layouts.app')

@section('title', 'Home — Hariku')

@section('content')
    <div class="mb-6 flex items-end justify-between border-b border-neutral-200 pb-4">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-neutral-400">Komunitas</p>
            <h1 class="mt-0.5 text-2xl font-bold tracking-tight text-neutral-950">Beranda Hariku</h1>
        </div>
        <a href="{{ route('posts.create') }}"
           class="hidden sm:inline-flex items-center gap-2 rounded-full bg-neutral-950 px-4 py-2 text-xs font-semibold text-white hover:bg-neutral-800 transition">
            <span>+ Buat Postingan</span>
        </a>
    </div>

    @if ($posts->isNotEmpty())
        <div class="space-y-6">
            @foreach ($posts as $post)
                <x-post-card :post="$post" />
            @endforeach
        </div>
    @else
        <div class="rounded-2xl border border-dashed border-neutral-300 bg-white px-6 py-14 text-center">
            <p class="text-sm font-semibold text-neutral-900">Belum ada postingan publik untuk ditampilkan.</p>
            <p class="mt-1 text-xs text-neutral-500">Mulai bagikan foto atau video pertama Anda ke komunitas Hariku.</p>
            <a href="{{ route('posts.create') }}"
               class="mt-5 inline-flex items-center rounded-full bg-neutral-950 px-5 py-2.5 text-xs font-semibold text-white hover:bg-neutral-800 transition">
                Buat Postingan Pertama
            </a>
        </div>
    @endif

    @if ($posts->hasPages())
        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    @endif
@endsection