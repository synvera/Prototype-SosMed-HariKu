<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hariku')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAFAFA] text-[#111111] antialiased overflow-x-hidden pb-20 lg:pb-0">
    {{-- Mobile & Tablet Top Bar --}}
    <header class="sticky top-0 z-30 flex items-center justify-between border-b border-neutral-200 bg-white/95 px-4 py-3 backdrop-blur lg:hidden">
        <a href="{{ route('home') }}" class="flex items-baseline gap-2">
            <span class="text-xl font-bold tracking-tight text-neutral-950">Hariku</span>
        </a>
        <div class="flex items-center gap-3">
            <a href="{{ route('posts.create') }}"
               class="inline-flex items-center gap-1.5 rounded-full bg-neutral-950 px-3.5 py-1.5 text-xs font-medium text-white hover:bg-neutral-800 transition">
                <span>+ Post</span>
            </a>
        </div>
    </header>

    <div class="mx-auto flex min-h-screen w-full max-w-6xl">
        {{-- Desktop Left Sidebar --}}
        <aside class="hidden lg:flex lg:w-64 lg:shrink-0 lg:flex-col lg:justify-between lg:sticky lg:top-0 lg:h-screen lg:border-r lg:border-neutral-200 lg:bg-white lg:px-6 lg:py-8">
            <div class="space-y-8">
                <div>
                    <a href="{{ route('home') }}" class="block">
                        <span class="text-2xl font-bold tracking-tight text-neutral-950">Hariku</span>
                        <span class="mt-0.5 block text-[11px] uppercase tracking-[0.22em] text-neutral-400">Editorial Feed</span>
                    </a>
                </div>

                <nav class="space-y-1.5" aria-label="Navigasi Utama">
                    <a href="{{ route('home') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition {{ request()->routeIs('home') ? 'bg-neutral-950 font-semibold text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-950' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z" />
                        </svg>
                        <span>Home</span>
                    </a>

                    <a href="{{ route('search.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition {{ request()->routeIs('search.*') ? 'bg-neutral-950 font-semibold text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-950' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
                        </svg>
                        <span>Search</span>
                    </a>

                    <a href="{{ route('posts.create') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition {{ request()->routeIs('posts.create') ? 'bg-neutral-950 font-semibold text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-950' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="3" width="18" height="18" rx="4" />
                            <path stroke-linecap="round" d="M12 8v8M8 12h8" />
                        </svg>
                        <span>Buat Postingan</span>
                    </a>

                    <a href="{{ route('profile.show', auth()->user()->username) }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition {{ request()->routeIs('profile.*') && request()->route('user')?->id === auth()->id() ? 'bg-neutral-950 font-semibold text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-950' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="8" r="4" />
                            <path stroke-linecap="round" d="M4 20c1.8-3.6 5-5.5 8-5.5s6.2 1.9 8 5.5" />
                        </svg>
                        <span>Profil Saya</span>
                    </a>
                </nav>
            </div>

            <div class="border-t border-neutral-200 pt-5">
                <a href="{{ route('profile.show', auth()->user()->username) }}" class="flex items-center gap-3 group">
                    @if (auth()->user()->avatar)
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                             alt="{{ auth()->user()->username }}"
                             class="h-10 w-10 rounded-full border border-neutral-200 object-cover">
                    @else
                        <div class="flex h-10 w-10 items-center justify-center rounded-full border border-neutral-300 bg-neutral-100 text-xs font-semibold uppercase text-neutral-700">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-neutral-950 group-hover:underline">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="truncate text-xs text-neutral-500">&#64;{{ auth()->user()->username }}</p>
                    </div>
                </a>

            </div>
        </aside>

        {{-- Main Content Canvas (dikunci dengan min-w-0 w-full agar tidak pernah melebar di mobile) --}}
        <main class="min-w-0 w-full flex-1 px-4 py-6 sm:px-8 lg:py-10">
            <div class="mx-auto w-full @yield('container_width', 'max-w-2xl')">
                @if (session('status'))
                    <div class="mb-6 flex items-center justify-between rounded-xl border border-neutral-900 bg-neutral-950 px-4 py-3 text-sm text-white">
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <p class="font-semibold">Periksa kembali input Anda:</p>
                        <ul class="mt-1 list-disc list-inside space-y-0.5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    {{-- Mobile & Tablet Bottom Navigation --}}
    <nav class="fixed bottom-0 inset-x-0 z-30 flex items-center justify-around border-t border-neutral-200 bg-white/95 py-2.5 backdrop-blur lg:hidden" aria-label="Navigasi Bawah">
        <a href="{{ route('home') }}"
           class="flex flex-col items-center gap-0.5 text-[11px] {{ request()->routeIs('home') ? 'font-semibold text-neutral-950' : 'text-neutral-500' }}">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z" />
            </svg>
            <span>Home</span>
        </a>

        <a href="{{ route('search.index') }}"
           class="flex flex-col items-center gap-0.5 text-[11px] {{ request()->routeIs('search.*') ? 'font-semibold text-neutral-950' : 'text-neutral-500' }}">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="11" cy="11" r="7" />
                <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
            </svg>
            <span>Search</span>
        </a>

        <a href="{{ route('posts.create') }}"
           class="flex flex-col items-center gap-0.5 text-[11px] {{ request()->routeIs('posts.create') ? 'font-semibold text-neutral-950' : 'text-neutral-500' }}">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <rect x="3" y="3" width="18" height="18" rx="4" />
                <path stroke-linecap="round" d="M12 8v8M8 12h8" />
            </svg>
            <span>Buat</span>
        </a>

        <a href="{{ route('profile.show', auth()->user()->username) }}"
           class="flex flex-col items-center gap-0.5 text-[11px] {{ request()->routeIs('profile.*') ? 'font-semibold text-neutral-950' : 'text-neutral-500' }}">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="12" cy="8" r="4" />
                <path stroke-linecap="round" d="M4 20c1.8-3.6 5-5.5 8-5.5s6.2 1.9 8 5.5" />
            </svg>
            <span>Profil</span>
        </a>
    </nav>
</body>
</html>