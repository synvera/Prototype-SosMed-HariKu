@extends('layouts.app')

@section('title', $title . ' (@' . $profileUser->username . ') — Hariku')

@section('content')
    <div class="mb-6 flex items-center justify-between border-b border-neutral-200 pb-4">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-neutral-400">&#64;{{ $profileUser->username }}</p>
            <h1 class="mt-0.5 text-2xl font-bold tracking-tight text-neutral-950">{{ $title }}</h1>
        </div>
        <a href="{{ route('profile.show', $profileUser->username) }}"
           class="text-xs font-medium text-neutral-500 hover:text-neutral-950 transition">
            &larr; Kembali ke Profil
        </a>
    </div>

    @if ($users->isNotEmpty())
        <div class="divide-y divide-neutral-200 rounded-2xl border border-neutral-200 bg-white">
            @foreach ($users as $listedUser)
                <div class="flex items-center justify-between gap-4 px-4 py-3.5 sm:px-5">
                    <a href="{{ route('profile.show', $listedUser->username) }}" class="flex items-center gap-3 min-w-0 group">
                        @if ($listedUser->avatar)
                            <img src="{{ asset('storage/' . $listedUser->avatar) }}"
                                 alt="{{ $listedUser->username }}"
                                 class="h-10 w-10 shrink-0 rounded-full border border-neutral-200 object-cover">
                        @else
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-neutral-300 bg-neutral-100 text-xs font-semibold uppercase text-neutral-700">
                                {{ mb_substr($listedUser->name, 0, 1) }}
                            </div>
                        @endif

                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-neutral-950 group-hover:underline">
                                {{ $listedUser->name }}
                            </p>
                            <p class="truncate text-xs text-neutral-500">&#64;{{ $listedUser->username }}</p>
                        </div>
                    </a>

                    @if ($listedUser->id !== auth()->id())
                        <div class="shrink-0">
                            @if ($listedUser->is_followed)
                                <form method="POST" action="{{ route('users.unfollow', $listedUser->username) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-full border border-neutral-300 bg-white px-4 py-1.5 text-xs font-semibold text-neutral-900 hover:border-neutral-950 transition">
                                        Following
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('users.follow', $listedUser->username) }}">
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
        <div class="rounded-2xl border border-neutral-200 bg-white px-5 py-10 text-center text-xs text-neutral-500">
            Belum ada pengguna dalam daftar ini.
        </div>
    @endif
@endsection