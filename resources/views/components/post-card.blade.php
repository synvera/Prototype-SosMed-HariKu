@props(['post'])

<article class="overflow-hidden rounded-2xl border border-neutral-200 bg-white transition hover:border-neutral-300">
    {{-- Card Header --}}
    <header class="flex items-center justify-between px-4 py-3.5 sm:px-5">
        <a href="{{ route('profile.show', $post->user->username) }}" class="flex items-center gap-3 min-w-0 group">
            @if ($post->user->avatar)
                <img src="{{ asset('storage/' . $post->user->avatar) }}"
                     alt="Avatar {{ $post->user->username }}"
                     class="h-9 w-9 shrink-0 rounded-full border border-neutral-200 object-cover">
            @else
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-neutral-300 bg-neutral-100 text-xs font-semibold uppercase text-neutral-700">
                    {{ mb_substr($post->user->name, 0, 1) }}
                </div>
            @endif

            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-neutral-950 group-hover:underline">
                    {{ $post->user->name }}
                </p>
                <p class="truncate text-xs text-neutral-500">
                    &#64;{{ $post->user->username }} &middot; {{ $post->created_at->diffForHumans() }}
                </p>
            </div>
        </a>

        <div class="flex items-center gap-2 shrink-0">
            @if ($post->visibility === 'private')
                <span class="rounded-full border border-neutral-300 bg-neutral-100 px-2.5 py-0.5 text-[11px] font-medium text-neutral-700">
                    Private
                </span>
            @endif
            <a href="{{ route('posts.show', $post) }}"
               class="rounded-lg px-2.5 py-1 text-xs font-medium text-neutral-500 hover:bg-neutral-100 hover:text-neutral-950 transition">
                Detail
            </a>
        </div>
    </header>

    {{-- Media Viewport (Single Photo / Video / Drag Carousel dengan Titik Indikator) --}}
    @if ($post->media->isNotEmpty())
        <div class="border-y border-neutral-100 bg-neutral-950">
            @if ($post->media->count() > 1)
                <div data-carousel data-carousel-index="0" class="relative overflow-hidden select-none touch-pan-y cursor-grab active:cursor-grabbing">
                    <div data-carousel-track class="flex transition-transform duration-300 ease-out will-change-transform">
                        @foreach ($post->media as $media)
                            <div class="w-full shrink-0 bg-neutral-100">
                                @if ($media->isImage())
                                    <img src="{{ asset('storage/' . $media->file_path) }}"
                                         alt="{{ $post->caption ?: 'Media postingan' }}"
                                         loading="lazy"
                                         draggable="false"
                                         class="max-h-[540px] w-full object-cover pointer-events-none">
                                @elseif ($media->isVideo())
                                    <video src="{{ asset('storage/' . $media->file_path) }}"
                                           controls
                                           playsinline
                                           preload="metadata"
                                           class="max-h-[540px] w-full bg-black object-contain"></video>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <span data-carousel-counter class="pointer-events-none absolute top-3 right-3 rounded-full bg-neutral-950/75 px-2.5 py-1 text-[11px] font-medium text-white">
                        1 / {{ $post->media->count() }}
                    </span>

                    <div class="absolute bottom-3 inset-x-0 flex items-center justify-center gap-1.5">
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
                    <a href="{{ route('posts.show', $post) }}" class="block bg-neutral-100">
                        <img src="{{ asset('storage/' . $singleMedia->file_path) }}"
                             alt="Postingan {{ $post->user->username }}"
                             loading="lazy"
                             class="max-h-[540px] w-full object-contain bg-neutral-100">
                    </a>
                @else
                    <video src="{{ asset('storage/' . $singleMedia->file_path) }}"
                           controls
                           playsinline
                           preload="metadata"
                           class="max-h-[540px] w-full bg-black"></video>
                @endif
            @endif
        </div>
    @endif

    {{-- Caption & Action Bar --}}
    <div class="px-4 py-3.5 sm:px-5 space-y-3">
        @if ($post->caption)
            <p class="text-sm leading-relaxed text-neutral-900 whitespace-pre-line">{{ $post->caption }}</p>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-2 pt-1 border-t border-neutral-100 text-xs">
            <div class="flex items-center gap-4">
                {{-- Like / Unlike --}}
                @if ($post->is_liked)
                    <form method="POST" action="{{ route('posts.unlike', $post) }}" data-ajax-interaction="post-like" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1.5 py-1 font-semibold text-neutral-950 transition">
                            <svg data-like-icon class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.5s-7-4.5-9-9.2C1.4 7.7 4 4.5 7.5 4.5c2 0 3.6 1 4.5 2.5.9-1.5 2.5-2.5 4.5-2.5 3.5 0 6.1 3.2 4.5 6.8-2 4.7-9 9.2-9 9.2z" />
                            </svg>
                            <span data-like-text>Unlike ({{ $post->likes_count }})</span>
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('posts.like', $post) }}" data-ajax-interaction="post-like" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 py-1 text-neutral-600 hover:text-neutral-950 transition">
                            <svg data-like-icon class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.5s-7-4.5-9-9.2C1.4 7.7 4 4.5 7.5 4.5c2 0 3.6 1 4.5 2.5.9-1.5 2.5-2.5 4.5-2.5 3.5 0 6.1 3.2 4.5 6.8-2 4.7-9 9.2-9 9.2z" />
                            </svg>
                            <span data-like-text>Like ({{ $post->likes_count }})</span>
                        </button>
                    </form>
                @endif

                {{-- Komentar --}}
                <a href="{{ route('posts.show', $post) }}"
                   class="inline-flex items-center gap-1.5 py-1 text-neutral-600 hover:text-neutral-950 transition">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16v10H8l-4 4V6z" />
                    </svg>
                    <span>Komentar ({{ $post->comments_count }})</span>
                </a>

                {{-- Save / Unsave --}}
                @if ($post->is_saved)
                    <form method="POST" action="{{ route('posts.unsave', $post) }}" data-ajax-interaction="post-save" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1.5 py-1 font-semibold text-neutral-950 transition">
                            <svg data-save-icon class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 4h12v16l-6-4-6 4V4z" />
                            </svg>
                            <span data-save-label>Unsave</span>
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('posts.save', $post) }}" data-ajax-interaction="post-save" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 py-1 text-neutral-600 hover:text-neutral-950 transition">
                            <svg data-save-icon class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 4h12v16l-6-4-6 4V4z" />
                            </svg>
                            <span data-save-label>Save</span>
                        </button>
                    </form>
                @endif
            </div>

            <div class="flex items-center gap-3">
                {{-- Download khusus Foto --}}
                @php
                    $firstImage = $post->media->first(fn ($m) => $m->isImage());
                @endphp
                @if ($firstImage)
                    <a href="{{ route('posts.media.download', ['post' => $post->id, 'media' => $firstImage->id]) }}"
                       class="text-neutral-500 hover:text-neutral-950 underline-offset-2 hover:underline transition">
                        Download Foto
                    </a>
                @endif

                {{-- Copy Link --}}
                <button type="button"
                        data-copy-link="{{ route('posts.show', $post) }}"
                        class="text-neutral-500 hover:text-neutral-950 transition">
                    <span data-copy-label>Salin Link</span>
                </button>
            </div>
        </div>
    </div>
</article>