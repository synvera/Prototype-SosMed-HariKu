@extends('layouts.app')

@section('title', 'Pencarian & Eksplorasi — Hariku')

@section('content')
    <div class="mb-6 border-b border-neutral-200 pb-4">
        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-neutral-400">Discovery</p>
        <h1 class="mt-0.5 text-2xl font-bold tracking-tight text-neutral-950">Cari Pengguna &amp; Postingan</h1>
    </div>

    {{-- Form Pencarian --}}
    <form method="GET" action="{{ route('search.index') }}" class="mb-7">
        <div class="flex items-center gap-2">
            <input type="text"
                   name="q"
                   value="{{ $query }}"
                   maxlength="100"
                   placeholder="Cari username, nama, atau caption postingan..."
                   class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm text-neutral-950 placeholder-neutral-400 focus:border-neutral-950 focus:outline-none">
            <button type="submit"
                    class="shrink-0 rounded-xl bg-neutral-950 px-5 py-2.5 text-sm font-semibold text-white hover:bg-neutral-800 transition">
                Cari
            </button>
            @if ($query !== '')
                <a href="{{ route('search.index') }}"
                   class="shrink-0 rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-xs font-semibold text-neutral-700 hover:border-neutral-950 transition">
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- Bagian Akun --}}
    <section class="mb-8">
        <h2 class="mb-3 text-xs font-bold uppercase tracking-wider text-neutral-500">
            {{ $query !== '' ? 'Pengguna Ditemukan' : 'Rekomendasi Akun' }}
        </h2>

        @if ($users->isNotEmpty())
            <div class="divide-y divide-neutral-200 rounded-2xl border border-neutral-200 bg-white">
                @foreach ($users as $foundUser)
                    <div class="flex items-center justify-between gap-4 px-4 py-3.5 sm:px-5">
                        <a href="{{ route('profile.show', $foundUser->username) }}" class="flex items-center gap-3 min-w-0 group">
                            @if ($foundUser->avatar)
                                <img src="{{ asset('storage/' . $foundUser->avatar) }}"
                                     alt="{{ $foundUser->username }}"
                                     class="h-10 w-10 shrink-0 rounded-full border border-neutral-200 object-cover">
                            @else
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-neutral-300 bg-neutral-100 text-xs font-semibold uppercase text-neutral-700">
                                    {{ mb_substr($foundUser->name, 0, 1) }}
                                </div>
                            @endif

                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-neutral-950 group-hover:underline">
                                    {{ $foundUser->name }}
                                </p>
                                <p class="truncate text-xs text-neutral-500">
                                    &#64;{{ $foundUser->username }} &middot; {{ $foundUser->followers_count }} followers
                                </p>
                            </div>
                        </a>

                        @if ($foundUser->id !== auth()->id())
                            <div class="shrink-0">
                                @if ($foundUser->is_followed)
                                    <form method="POST" action="{{ route('users.unfollow', $foundUser->username) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-full border border-neutral-300 bg-white px-4 py-1.5 text-xs font-semibold text-neutral-900 hover:border-neutral-950 transition">
                                            Following
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('users.follow', $foundUser->username) }}">
                                        @csrf
                                        <button type="submit"
                                                class="rounded-full bg-neutral-950 px-4 py-1.5 text-xs font-semibold text-white hover:bg-neutral-800 transition">
                                            Follow
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-neutral-200 bg-white px-5 py-8 text-center text-xs text-neutral-500">
                Tidak ada pengguna yang cocok.
            </div>
        @endif
    </section>

    {{-- Bagian Postingan Publik (Kartu Ringkas: Thumbnail + Username + Caption Terpotong) --}}
    <section>
        <h2 class="mb-3 text-xs font-bold uppercase tracking-wider text-neutral-500">
            {{ $query !== '' ? 'Hasil Postingan' : 'Eksplorasi Publik Terbaru' }}
        </h2>

        @if ($posts->isNotEmpty())
            <div class="space-y-3">
                @foreach ($posts as $post)
                    @php
                        $cover = $post->media->first();
                    @endphp
                    <a href="{{ route('posts.show', $post) }}"
                       class="group flex items-center gap-3.5 rounded-2xl border border-neutral-200 bg-white p-[2px] transition hover:border-neutral-950 sm:gap-4 sm:p-3.5">
                        {{-- Thumbnail Postingan --}}
                        <div class="relative h-20 w-20 shrink-0 overflow-hidden rounded-xl border border-neutral-200 bg-neutral-100 sm:h-24 sm:w-24">
                            @if ($cover && $cover->isImage())
                                <img src="{{ asset('storage/' . $cover->file_path) }}"
                                     alt="Thumbnail postingan {{ $post->user->username }}"
                                     loading="lazy"
                                     class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            @elseif ($cover && $cover->isVideo())
                                <video src="{{ asset('storage/' . $cover->file_path) }}"
                                       muted
                                       preload="metadata"
                                       class="h-full w-full object-cover"></video>
                                <span class="absolute bottom-1 right-1 rounded bg-neutral-950/80 px-1.5 py-0.5 text-[9px] font-semibold uppercase text-white">
                                    Video
                                </span>
                            @else
                                <div class="flex h-full w-full items-center justify-center p-2 text-center text-[10px] font-medium text-neutral-400">
                                    Tanpa Media
                                </div>
                            @endif

                            @if ($post->media->count() > 1)
                                <span class="absolute top-1 right-1 rounded bg-neutral-950/80 px-1.5 py-0.5 text-[9px] font-semibold text-white">
                                    1/{{ $post->media->count() }}
                                </span>
                            @endif
                        </div>

                        {{-- Username & Caption Terpotong --}}
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-neutral-950 group-hover:underline">
                                &#64;{{ $post->user->username }}
                            </p>
                            <p class="mt-1 break-words text-xs leading-relaxed text-neutral-600">
                                {{ $post->caption ? \Illuminate\Support\Str::words($post->caption, 14, '...') : '(Tanpa caption)' }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($posts instanceof \Illuminate\Contracts\Pagination\Paginator && $posts->hasPages())
                <div class="mt-6">
                    {{ $posts->links() }}
                </div>
            @endif
        @else
            <div class="rounded-2xl border border-neutral-200 bg-white px-5 py-8 text-center text-xs text-neutral-500">
                Belum ada postingan publik yang cocok.
            </div>
        @endif
    </section>
@endsection