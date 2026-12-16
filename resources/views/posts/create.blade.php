@extends('layouts.app')

@section('title', 'Buat Postingan — Hariku')

@section('content')
    <div class="mb-6 border-b border-neutral-200 pb-4">
        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-neutral-400">Publikasi Baru</p>
        <h1 class="mt-0.5 text-2xl font-bold tracking-tight text-neutral-950">Buat Postingan Baru</h1>
    </div>

    <div class="rounded-2xl border border-neutral-200 bg-white p-5 sm:p-7">
        <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label for="media" class="block text-xs font-semibold uppercase tracking-wider text-neutral-700">
                    Pilih Foto atau Video
                </label>
                <p class="mt-1 text-xs text-neutral-500">
                    Foto tunggal atau carousel hingga 10 gambar (JPG, PNG, WEBP &middot; maks 5MB/file), atau 1 video (MP4, MOV, WEBM &middot; maks 100MB).
                </p>

                <input id="media"
                       type="file"
                       name="media[]"
                       multiple
                       required
                       data-media-preview-input
                       accept="image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/webm"
                       class="sr-only">

                {{-- State 1: Dropzone Awal (hilang otomatis saat file dipilih) --}}
                <label for="media"
                       data-media-dropzone
                       class="mt-3 flex cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-neutral-300 bg-neutral-50 px-4 py-10 text-center hover:border-neutral-950 hover:bg-neutral-100/60 transition">
                    <svg class="h-7 w-7 text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0l-4 4m4-4l4 4M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2" />
                    </svg>
                    <span class="mt-2 text-xs font-semibold text-neutral-900">Klik untuk memilih file dari perangkat</span>
                    <span class="mt-0.5 text-[11px] text-neutral-500">Video tidak dapat digabung dengan foto</span>
                </label>

                {{-- State 2: Pratinjau Media Pengganti Dropzone --}}
                <div data-media-preview-wrapper class="mt-3 hidden overflow-hidden rounded-xl border border-neutral-200 bg-neutral-50">
                    <div data-media-preview-container class="grid gap-2 p-2"></div>

                    <div class="flex items-center justify-between border-t border-neutral-200 bg-white px-3.5 py-2.5 text-xs">
                        <span data-media-preview-summary class="font-medium text-neutral-600"></span>
                        <div class="flex items-center gap-2">
                            <label for="media"
                                   class="cursor-pointer rounded-lg border border-neutral-300 bg-white px-3 py-1 font-semibold text-neutral-800 hover:border-neutral-950 transition">
                                Ganti File
                            </label>
                            <button type="button"
                                    data-media-preview-reset
                                    class="rounded-lg border border-red-200 bg-red-50 px-3 py-1 font-semibold text-red-700 hover:bg-red-100 transition">
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <label for="caption" class="block text-xs font-semibold uppercase tracking-wider text-neutral-700">
                    Caption
                </label>
                <textarea id="caption"
                          name="caption"
                          rows="4"
                          maxlength="2200"
                          placeholder="Tulis cerita atau catatan di balik momen ini..."
                          class="mt-1.5 w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-neutral-950 placeholder-neutral-400 focus:border-neutral-950 focus:outline-none">{{ old('caption') }}</textarea>
            </div>

            <div>
                <label for="visibility" class="block text-xs font-semibold uppercase tracking-wider text-neutral-700">
                    Visibilitas Postingan
                </label>
                <select id="visibility"
                        name="visibility"
                        class="mt-1.5 w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-neutral-950 focus:border-neutral-950 focus:outline-none">
                    <option value="public" {{ old('visibility', 'public') === 'public' ? 'selected' : '' }}>
                        Public &mdash; Tampil di beranda dan pencarian komunitas
                    </option>
                    <option value="private" {{ old('visibility') === 'private' ? 'selected' : '' }}>
                        Private &mdash; Hanya dapat dilihat oleh Anda sendiri
                    </option>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-neutral-100 pt-5">
                <a href="{{ route('home') }}"
                   class="rounded-xl border border-neutral-300 px-4 py-2.5 text-xs font-semibold text-neutral-700 hover:border-neutral-950 hover:text-neutral-950 transition">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-xl bg-neutral-950 px-6 py-2.5 text-xs font-semibold text-white hover:bg-neutral-800 transition">
                    Terbitkan Postingan
                </button>
            </div>
        </form>
    </div>
@endsection