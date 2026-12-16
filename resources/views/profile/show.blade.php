@extends('layouts.app')

@section('title', $profileUser->name . ' (@' . $profileUser->username . ') — Hariku')
@section('container_width', 'max-w-4xl')

@section('content')
    {{-- Header Profil Editorial --}}
    <section class="w-full overflow-hidden rounded-2xl border border-neutral-200 bg-white p-4 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 sm:gap-6">
            <div class="flex min-w-0 items-start gap-3.5 sm:gap-6">
                @if ($profileUser->avatar)
                    <button type="button"
                            data-avatar-popup-trigger
                            data-avatar-src="{{ asset('storage/' . $profileUser->avatar) }}"
                            data-avatar-name="{{ $profileUser->name }}"
                            data-avatar-username="{{ $profileUser->username }}"
                            aria-label="Lihat foto profil {{ $profileUser->name }}"
                            class="group relative h-16 w-16 sm:h-24 sm:w-24 shrink-0 cursor-pointer overflow-hidden rounded-full border border-neutral-200 focus:outline-none focus:ring-2 focus:ring-neutral-950">
                        <img src="{{ asset('storage/' . $profileUser->avatar) }}"
                             alt="Avatar {{ $profileUser->username }}"
                             class="h-full w-full object-cover transition duration-200 group-hover:scale-105">
                    </button>
                @else
                    <div class="flex h-16 w-16 sm:h-24 sm:w-24 shrink-0 items-center justify-center rounded-full border border-neutral-300 bg-neutral-100 text-xl sm:text-2xl font-bold uppercase text-neutral-700">
                        {{ mb_substr($profileUser->name, 0, 1) }}
                    </div>
                @endif

                <div class="min-w-0 flex-1">
                    <h1 class="truncate text-lg sm:text-2xl font-bold tracking-tight text-neutral-950">
                        {{ $profileUser->name }}
                    </h1>
                    <p class="truncate text-xs sm:text-sm text-neutral-500">&#64;{{ $profileUser->username }}</p>

                    @if ($profileUser->bio)
                        <p class="mt-2.5 max-w-xl break-words text-xs sm:text-sm leading-relaxed text-neutral-800 whitespace-pre-line">
                            {{ $profileUser->bio }}
                        </p>
                    @endif

                    <div class="mt-3.5 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-neutral-600">
                        <span class="font-semibold text-neutral-950">Postingan Publik: {{ $publicPostsCount }}</span>
                        <a href="{{ route('profile.followers', $profileUser->username) }}" class="font-semibold text-neutral-950 hover:underline">
                            Followers: {{ $followersCount }}
                        </a>
                        <a href="{{ route('profile.following', $profileUser->username) }}" class="font-semibold text-neutral-950 hover:underline">
                            Following: {{ $followingCount }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="flex w-full shrink-0 flex-col gap-2 sm:w-auto sm:flex-row">
                @if ($isOwner)
                    <a href="{{ route('profile.edit') }}"
                       class="inline-flex w-full items-center justify-center rounded-full border border-neutral-300 bg-white px-5 py-2 text-xs font-semibold text-neutral-900 transition hover:border-neutral-950 sm:w-auto">
                        Edit Profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-full border border-red-200 bg-white px-5 py-2 text-xs font-semibold text-red-700 transition hover:border-red-300 hover:bg-red-50 sm:w-auto">
                            Keluar
                        </button>
                    </form>
                @else
                    @if ($isFollowing)
                        <form method="POST" action="{{ route('users.unfollow', $profileUser->username) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-full sm:w-auto rounded-full border border-neutral-300 bg-white px-5 py-2 text-xs font-semibold text-neutral-900 hover:border-neutral-950 transition">
                                Following (Unfollow)
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('users.follow', $profileUser->username) }}">
                            @csrf
                            <button type="submit"
                                    class="w-full sm:w-auto rounded-full bg-neutral-950 px-5 py-2 text-xs font-semibold text-white hover:bg-neutral-800 transition">
                                Follow
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        </div>
    </section>

    {{-- Tab Navigasi Profil --}}
    <div class="mt-5 w-full border-b border-neutral-200">
        <div class="{{ $isOwner ? 'grid grid-cols-4 sm:flex sm:items-center sm:gap-2' : 'flex items-center' }}">
            <a href="{{ route('profile.show', ['user' => $profileUser->username, 'tab' => 'public']) }}"
               class="border-b-2 px-1.5 sm:px-4 py-3 text-center text-[11px] sm:text-xs font-semibold transition {{ $activeTab === 'public' ? 'border-neutral-950 text-neutral-950' : 'border-transparent text-neutral-500 hover:text-neutral-900' }}">
                Public<span class="hidden sm:inline"> Posts</span>
            </a>

            @if ($isOwner)
                <a href="{{ route('profile.show', ['user' => $profileUser->username, 'tab' => 'private']) }}"
                   class="border-b-2 px-1.5 sm:px-4 py-3 text-center text-[11px] sm:text-xs font-semibold transition {{ $activeTab === 'private' ? 'border-neutral-950 text-neutral-950' : 'border-transparent text-neutral-500 hover:text-neutral-900' }}">
                    Private<span class="hidden sm:inline"> Posts</span>
                </a>

                <a href="{{ route('profile.show', ['user' => $profileUser->username, 'tab' => 'liked']) }}"
                   class="border-b-2 px-1.5 sm:px-4 py-3 text-center text-[11px] sm:text-xs font-semibold transition {{ $activeTab === 'liked' ? 'border-neutral-950 text-neutral-950' : 'border-transparent text-neutral-500 hover:text-neutral-900' }}">
                    Liked<span class="hidden sm:inline"> Posts</span>
                </a>

                <a href="{{ route('profile.show', ['user' => $profileUser->username, 'tab' => 'saved']) }}"
                   class="border-b-2 px-1.5 sm:px-4 py-3 text-center text-[11px] sm:text-xs font-semibold transition {{ $activeTab === 'saved' ? 'border-neutral-950 text-neutral-950' : 'border-transparent text-neutral-500 hover:text-neutral-900' }}">
                    Saved<span class="hidden sm:inline"> Posts</span>
                </a>
            @endif
        </div>
    </div>

    {{-- Grid Postingan Profil --}}
    <section class="mt-5 w-full">
        @if ($posts->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                @foreach ($posts as $post)
                    @php
                        $cover = $post->media->first();
                    @endphp
                    <a href="{{ route('posts.show', $post) }}"
                       class="group relative flex min-w-0 flex-col overflow-hidden rounded-xl border border-neutral-200 bg-white hover:border-neutral-950 transition">
                        <div class="relative aspect-square w-full overflow-hidden bg-neutral-100">
                            @if ($cover && $cover->isImage())
                                <img src="{{ asset('storage/' . $cover->file_path) }}"
                                     alt="{{ $post->caption ?: 'Postingan' }}"
                                     loading="lazy"
                                     class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            @elseif ($cover && $cover->isVideo())
                                <video src="{{ asset('storage/' . $cover->file_path) }}"
                                       muted
                                       preload="metadata"
                                       class="h-full w-full object-cover"></video>
                                <span class="absolute top-2.5 right-2.5 rounded-full bg-neutral-950/80 px-2 py-0.5 text-[10px] font-semibold uppercase text-white">
                                    Video
                                </span>
                            @else
                                <div class="flex h-full w-full items-center justify-center p-4 text-center text-xs text-neutral-500">
                                    {{ Str::limit($post->caption ?: '(Tanpa media)', 80) }}
                                </div>
                            @endif

                            @if ($post->media->count() > 1)
                                <span class="absolute top-2.5 right-2.5 rounded-full bg-neutral-950/80 px-2 py-0.5 text-[10px] font-semibold text-white">
                                    1/{{ $post->media->count() }}
                                </span>
                            @endif

                            @if ($post->visibility === 'private')
                                <span class="absolute top-2.5 left-2.5 rounded-full bg-neutral-950/85 px-2.5 py-0.5 text-[10px] font-semibold uppercase text-white">
                                    Private
                                </span>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-3.5">
                            <p class="line-clamp-2 break-words text-xs text-neutral-800">
                                <span class="font-semibold">[{{ strtoupper($post->visibility) }}]</span>
                                {{ $post->caption ?: '(Tanpa caption)' }}
                            </p>
                            <div class="mt-2.5 flex items-center justify-between text-[11px] text-neutral-400">
                                <span>{{ $post->likes_count ?? 0 }} likes &middot; {{ $post->comments_count ?? 0 }} komentar</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-neutral-300 bg-white px-6 py-14 text-center">
                <p class="text-sm font-medium text-neutral-700">Belum ada postingan pada tab ini.</p>
            </div>
        @endif
    </section>

    {{-- Pop-up Foto Profil Saja (Bulat, Tanpa Emblem, Dengan Backdrop Blur) --}}
    <div data-avatar-popup-modal
         role="dialog"
         aria-modal="true"
         aria-hidden="true"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4 backdrop-blur-md">
        <div class="h-60 w-60 sm:h-72 sm:w-72 shrink-0 overflow-hidden rounded-full border border-white/20 bg-neutral-900 shadow-2xl">
            <img data-avatar-popup-img
                 src=""
                 alt="Foto profil"
                 class="h-full w-full object-cover">
        </div>
    </div>
@endsection