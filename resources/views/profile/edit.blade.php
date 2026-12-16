@extends('layouts.app')

@section('title', 'Edit Profil — Hariku')

@section('content')
    <div class="mb-6 flex items-center justify-between border-b border-neutral-200 pb-4">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-neutral-400">Pengaturan Akun</p>
            <h1 class="mt-0.5 text-2xl font-bold tracking-tight text-neutral-950">Edit Profil</h1>
        </div>
        <a href="{{ route('profile.show', $user->username) }}"
           class="text-xs font-medium text-neutral-500 hover:text-neutral-950 transition">
            &larr; Kembali ke Profil
        </a>
    </div>

    <div class="rounded-2xl border border-neutral-200 bg-white p-5 sm:p-7">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PATCH')

            <div class="flex items-center gap-4 pb-2">
                @if ($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}"
                         alt="Avatar saat ini"
                         class="h-16 w-16 rounded-full border border-neutral-200 object-cover">
                @else
                    <div class="flex h-16 w-16 items-center justify-center rounded-full border border-neutral-300 bg-neutral-100 text-lg font-bold uppercase text-neutral-700">
                        {{ mb_substr($user->name, 0, 1) }}
                    </div>
                @endif

                <div class="flex-1">
                    <label for="avatar" class="block text-xs font-semibold uppercase tracking-wider text-neutral-700">
                        Foto Profil (Avatar)
                    </label>
                    <input id="avatar"
                           type="file"
                           name="avatar"
                           accept="image/jpeg,image/png,image/webp"
                           class="mt-1.5 block w-full text-xs text-neutral-600 file:mr-3 file:rounded-lg file:border-0 file:bg-neutral-950 file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-neutral-800">
                    <p class="mt-1 text-[11px] text-neutral-400">JPG, PNG, atau WEBP maksimal 2MB.</p>
                </div>
            </div>

            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-neutral-700">
                    Nama Lengkap
                </label>
                <input id="name"
                       type="text"
                       name="name"
                       value="{{ old('name', $user->name) }}"
                       required
                       class="mt-1.5 w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-neutral-950 focus:border-neutral-950 focus:outline-none">
            </div>

            <div>
                <label for="username" class="block text-xs font-semibold uppercase tracking-wider text-neutral-700">
                    Username
                </label>
                <input id="username"
                       type="text"
                       name="username"
                       value="{{ old('username', $user->username) }}"
                       required
                       class="mt-1.5 w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-neutral-950 focus:border-neutral-950 focus:outline-none">
            </div>

            <div>
                <label for="bio" class="block text-xs font-semibold uppercase tracking-wider text-neutral-700">
                    Bio
                </label>
                <textarea id="bio"
                          name="bio"
                          rows="3"
                          maxlength="300"
                          placeholder="Ceritakan sedikit tentang diri Anda..."
                          class="mt-1.5 w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-neutral-950 focus:border-neutral-950 focus:outline-none">{{ old('bio', $user->bio) }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-neutral-100 pt-5">
                <a href="{{ route('profile.show', $user->username) }}"
                   class="rounded-xl border border-neutral-300 px-4 py-2.5 text-xs font-semibold text-neutral-700 hover:border-neutral-950 transition">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-xl bg-neutral-950 px-6 py-2.5 text-xs font-semibold text-white hover:bg-neutral-800 transition">
                    Simpan Profil
                </button>
            </div>
        </form>
    </div>
@endsection