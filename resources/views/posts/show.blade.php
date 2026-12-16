@extends('layouts.app')

@section('title', 'Postingan @' . $post->user->username . ' — Hariku')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <a href="{{ route('profile.show', $post->user->username) }}"
           class="inline-flex items-center gap-1.5 text-xs font-medium text-neutral-500 hover:text-neutral-950 transition">
            <span>&larr; Profil &#64;{{ $post->user->username }}</span>
        </a>

        @if ($isOwner)
            <div class="flex items-center gap-2">
                <a href="{{ route('posts.edit', $post) }}"
                   class="rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-xs font-semibold text-neutral-800 hover:border-neutral-950 transition">
                    Edit Postingan
                </a>
                <form method="POST" action="{{ route('posts.destroy', $post) }}"
                      onsubmit="return confirm('Hapus postingan ini secara permanen?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100 transition">
                        Hapus Postingan
                    </button>
                </form>
            </div>
        @endif
    </div>

    <article class="overflow-hidden rounded-2xl border border-neutral-200 bg-white">
        {{-- Header Pembuat --}}
        <header class="flex items-center justify-between px-5 py-4">
            <a href="{{ route('profile.show', $post->user->username) }}" class="flex items-center gap-3 group">
                @if ($post->user->avatar)
                    <img src="{{ asset('storage/' . $post->user->avatar) }}"
                         alt="Avatar {{ $post->user->username }}"
                         class="h-10 w-10 rounded-full border border-neutral-200 object-cover">
                @else
                    <div class="flex h-10 w-10 items-center justify-center rounded-full border border-neutral-300 bg-neutral-100 text-xs font-semibold uppercase text-neutral-700">
                        {{ mb_substr($post->user->name, 0, 1) }}
                    </div>
                @endif

                <div>
                    <p class="text-sm font-semibold text-neutral-950 group-hover:underline">{{ $post->user->name }}</p>
                    <p class="text-xs text-neutral-500">&#64;{{ $post->user->username }} &middot; {{ $post->created_at->diffForHumans() }}</p>
                </div>
            </a>

            <div class="flex items-center gap-2">
                <span class="rounded-full border border-neutral-200 bg-neutral-100 px-2.5 py-0.5 text-[11px] font-semibold uppercase tracking-wider text-neutral-700">
                    {{ $post->visibility }}
                </span>
                <span class="rounded-full border border-neutral-200 bg-white px-2.5 py-0.5 text-[11px] uppercase tracking-wider text-neutral-500">
                    {{ $post->media_category }}
                </span>
            </div>
        </header>

        {{-- Media Viewer (Drag Carousel dengan Titik Indikator / Single Photo / Video) --}}
        @if ($post->media->isNotEmpty())
            <div class="border-y border-neutral-100 bg-neutral-950">
                @if ($post->media->count() > 1)
                    <div data-carousel data-carousel-index="0" class="relative overflow-hidden select-none touch-pan-y cursor-grab active:cursor-grabbing">
                        <div data-carousel-track class="flex transition-transform duration-300 ease-out will-change-transform">
                            @foreach ($post->media as $idx => $media)
                                <div class="w-full shrink-0 bg-neutral-100">
                                    @if ($media->isImage())
                                        <img src="{{ asset('storage/' . $media->file_path) }}"
                                             alt="{{ $post->caption ?: 'Media postingan' }}"
                                             draggable="false"
                                             class="max-h-[620px] w-full object-contain bg-neutral-50 pointer-events-none">
                                        <div class="flex items-center justify-between border-t border-neutral-200 bg-white px-5 py-2 text-xs">
                                            <span class="text-neutral-500">Slide {{ $idx + 1 }} dari {{ $post->media->count() }}</span>
                                            <a href="{{ route('posts.media.download', ['post' => $post->id, 'media' => $media->id]) }}"
                                               class="font-semibold text-neutral-950 hover:underline">
                                                Download Foto
                                            </a>
                                        </div>
                                    @elseif ($media->isVideo())
                                        <video src="{{ asset('storage/' . $media->file_path) }}"
                                               controls
                                               playsinline
                                               preload="metadata"
                                               class="max-h-[620px] w-full bg-black object-contain"></video>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <span data-carousel-counter class="pointer-events-none absolute top-3 right-3 rounded-full bg-neutral-950/75 px-2.5 py-1 text-[11px] font-medium text-white">
                            1 / {{ $post->media->count() }}
                        </span>

                        <div class="absolute bottom-12 inset-x-0 flex items-center justify-center gap-1.5">
                            @foreach ($post->media as $idx => $media)
                                <button type="button"
                                        data-carousel-dot="{{ $idx }}"
                                        aria-label="Slide {{ $idx + 1 }}"
                                        class="h-1.5 rounded-full transition-all {{ $idx === 0 ? 'w-4 bg-white' : 'w-1.5 bg-white/60' }}"></button>
                            @endforeach
                        </div>
                    </div>
                @else
                    @php
                        $singleMedia = $post->media->first();
                    @endphp
                    @if ($singleMedia->isImage())
                        <div class="bg-neutral-100">
                            <img src="{{ asset('storage/' . $singleMedia->file_path) }}"
                                 alt="Media postingan"
                                 class="max-h-[640px] w-full object-contain mx-auto">
                        </div>
                        <div class="flex items-center justify-between border-t border-neutral-200 bg-white px-5 py-2 text-xs">
                            <span class="text-neutral-500">Slide 1 dari 1</span>
                            <a href="{{ route('posts.media.download', ['post' => $post->id, 'media' => $singleMedia->id]) }}"
                               class="font-semibold text-neutral-950 hover:underline">
                                Download Foto
                            </a>
                        </div>
                    @else
                        <video src="{{ asset('storage/' . $singleMedia->file_path) }}"
                               controls
                               playsinline
                               class="max-h-[640px] w-full bg-black"></video>
                    @endif
                @endif
            </div>
        @endif

        {{-- Caption & Action Bar --}}
        <div class="px-5 py-4 space-y-4">
            @if ($post->caption)
                <p class="text-sm leading-relaxed text-neutral-900 whitespace-pre-line">{{ $post->caption }}</p>
            @endif

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-neutral-100 pt-3 text-xs">
                <div class="flex items-center gap-5">
                    {{-- Like / Unlike --}}
                    @if ($post->is_liked)
                        <form method="POST" action="{{ route('posts.unlike', $post) }}" data-ajax-interaction="post-like" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1.5 font-semibold text-neutral-950">
                                <svg data-like-icon class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.5s-7-4.5-9-9.2C1.4 7.7 4 4.5 7.5 4.5c2 0 3.6 1 4.5 2.5.9-1.5 2.5-2.5 4.5-2.5 3.5 0 6.1 3.2 4.5 6.8-2 4.7-9 9.2-9 9.2z" />
                                </svg>
                                <span data-like-text>Unlike ({{ $post->likes_count }})</span>
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('posts.like', $post) }}" data-ajax-interaction="post-like" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1.5 text-neutral-600 hover:text-neutral-950">
                                <svg data-like-icon class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.5s-7-4.5-9-9.2C1.4 7.7 4 4.5 7.5 4.5c2 0 3.6 1 4.5 2.5.9-1.5 2.5-2.5 4.5-2.5 3.5 0 6.1 3.2 4.5 6.8-2 4.7-9 9.2-9 9.2z" />
                                </svg>
                                <span data-like-text>Like ({{ $post->likes_count }})</span>
                            </button>
                        </form>
                    @endif

                    {{-- Save / Unsave --}}
                    @if ($post->is_saved)
                        <form method="POST" action="{{ route('posts.unsave', $post) }}" data-ajax-interaction="post-save" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1.5 font-semibold text-neutral-950">
                                <svg data-save-icon class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 4h12v16l-6-4-6 4V4z" />
                                </svg>
                                <span data-save-label>Unsave</span>
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('posts.save', $post) }}" data-ajax-interaction="post-save" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1.5 text-neutral-600 hover:text-neutral-950">
                                <svg data-save-icon class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 4h12v16l-6-4-6 4V4z" />
                                </svg>
                                <span data-save-label>Save</span>
                            </button>
                        </form>
                    @endif

                    <span class="text-neutral-500">Komentar: {{ $post->comments_count }}</span>
                </div>

                <button type="button"
                        data-copy-link="{{ route('posts.show', $post) }}"
                        class="rounded-lg border border-neutral-200 px-3 py-1.5 font-medium text-neutral-700 hover:border-neutral-950 hover:text-neutral-950 transition">
                    <span data-copy-label>Salin Link Postingan</span>
                </button>
            </div>
        </div>
    </article>

    {{-- Bagian Komentar & Balasan --}}
    <section class="mt-6 rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6">
        <h2 class="text-sm font-bold uppercase tracking-wider text-neutral-900">
            Komentar ({{ $post->comments_count }})
        </h2>

        <form method="POST" action="{{ route('posts.comments.store', $post) }}" class="mt-4 space-y-2.5">
            @csrf
            <textarea name="body"
                      rows="2"
                      maxlength="1000"
                      required
                      placeholder="Tulis komentar yang sopan dan relevan..."
                      class="w-full rounded-xl border border-neutral-300 bg-neutral-50 px-3.5 py-2.5 text-sm text-neutral-950 placeholder-neutral-400 focus:border-neutral-950 focus:bg-white focus:outline-none"></textarea>
            <div class="flex justify-end">
                <button type="submit"
                        class="rounded-xl bg-neutral-950 px-4 py-2 text-xs font-semibold text-white hover:bg-neutral-800 transition">
                    Kirim Komentar
                </button>
            </div>
        </form>

        <div class="mt-6 divide-y divide-neutral-100">
            @forelse ($post->rootComments as $comment)
                <div class="py-4 first:pt-2 last:pb-0">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 text-xs">
                                <a href="{{ route('profile.show', $comment->user->username) }}" class="font-semibold text-neutral-950 hover:underline">
                                    &#64;{{ $comment->user->username }}
                                </a>
                                <span class="text-neutral-400">&middot; {{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="mt-1 text-sm text-neutral-800 whitespace-pre-line">{{ $comment->body }}</p>

                            <div class="mt-2 flex items-center gap-4 text-xs">
                                {{-- Like Komentar --}}
                                @if ($comment->is_liked)
                                    <form method="POST" action="{{ route('comments.unlike', $comment) }}" data-ajax-interaction="comment-like" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-semibold text-neutral-950">
                                            <span data-like-text>Unlike ({{ $comment->likes_count }})</span>
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('comments.like', $comment) }}" data-ajax-interaction="comment-like" class="inline">
                                        @csrf
                                        <button type="submit" class="text-neutral-500 hover:text-neutral-950">
                                            <span data-like-text>Like ({{ $comment->likes_count }})</span>
                                        </button>
                                    </form>
                                @endif

                                @if (auth()->id() === $comment->user_id || $isOwner)
                                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Form Balas Komentar --}}
                    <form method="POST" action="{{ route('posts.comments.store', $post) }}" class="mt-3 ml-4 flex items-center gap-2 border-l-2 border-neutral-200 pl-3">
                        @csrf
                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                        <input type="text"
                               name="body"
                               maxlength="1000"
                               required
                               placeholder="Balas &#64;{{ $comment->user->username }}..."
                               class="flex-1 rounded-lg border border-neutral-200 bg-neutral-50 px-3 py-1.5 text-xs text-neutral-950 placeholder-neutral-400 focus:border-neutral-950 focus:bg-white focus:outline-none">
                        <button type="submit"
                                class="rounded-lg bg-neutral-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-neutral-700 transition">
                            Balas
                        </button>
                    </form>

                    {{-- Daftar Balasan (Replies) --}}
                    @if ($comment->replies->isNotEmpty())
                        <div class="mt-3 ml-4 space-y-3 border-l-2 border-neutral-200 pl-4">
                            @foreach ($comment->replies as $reply)
                                <div>
                                    <div class="flex items-center gap-2 text-xs">
                                        <a href="{{ route('profile.show', $reply->user->username) }}" class="font-semibold text-neutral-950 hover:underline">
                                            &#64;{{ $reply->user->username }}
                                        </a>
                                        <span class="text-neutral-400">&middot; {{ $reply->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="mt-0.5 text-sm text-neutral-800 whitespace-pre-line">{{ $reply->body }}</p>

                                    <div class="mt-1.5 flex items-center gap-4 text-xs">
                                        @if ($reply->is_liked)
                                            <form method="POST" action="{{ route('comments.unlike', $reply) }}" data-ajax-interaction="comment-like" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-semibold text-neutral-950">
                                                    <span data-like-text>Unlike ({{ $reply->likes_count }})</span>
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('comments.like', $reply) }}" data-ajax-interaction="comment-like" class="inline">
                                                @csrf
                                                <button type="submit" class="text-neutral-500 hover:text-neutral-950">
                                                    <span data-like-text>Like ({{ $reply->likes_count }})</span>
                                                </button>
                                            </form>
                                        @endif

                                        @if (auth()->id() === $reply->user_id || $isOwner)
                                            <form method="POST" action="{{ route('comments.destroy', $reply) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <p class="py-6 text-center text-xs text-neutral-400">Belum ada komentar. Jadilah yang pertama memberi tanggapan.</p>
            @endforelse
        </div>
    </section>
@endsection