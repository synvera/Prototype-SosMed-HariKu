@extends('layouts.app')

@section('title', 'Edit Postingan — Hariku')

@section('content')
    <div class="mb-6 flex items-center justify-between border-b border-neutral-200 pb-4">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-neutral-400">Kelola Postingan</p>
            <h1 class="mt-0.5 text-2xl font-bold tracking-tight text-neutral-950">Edit Postingan</h1>
        </div>
        <a href="{{ route('posts.show', $post) }}"
           class="text-xs font-medium text-neutral-500 hover:text-neutral-950 transition">
            &larr; Kembali ke Detail Postingan
        </a>
    </div>

    <form method="POST" action="{{ route('posts.update', $post) }}" id="edit-post-form" class="rounded-2xl border border-neutral-200 bg-white p-5 sm:p-7 space-y-6">
        @csrf
        @method('PATCH')

        {{-- Pratinjau Media Terlampir (Minimal 1 foto/media harus tersisa) --}}
        @if ($post->media->isNotEmpty())
            @php
                $oldDeleted = collect(old('deleted_media', []))->map(fn ($id) => (int) $id);
            @endphp
            <div>
                <div class="mb-2 flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold uppercase tracking-wider text-neutral-500">Media Terlampir</p>
                    <p class="text-[11px] text-neutral-400">Minimal 1 media harus dipertahankan</p>
                </div>

                <p id="edit-media-warning" class="mb-2.5 hidden rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800">
                    Minimal 1 foto/media harus tersisa pada postingan.
                </p>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3" data-edit-media-grid data-total-media="{{ $post->media->count() }}">
                    @foreach ($post->media as $media)
                        @php
                            $isMarked = $oldDeleted->contains($media->id);
                        @endphp
                        <div data-media-card
                             data-media-id="{{ $media->id }}"
                             class="group relative overflow-hidden rounded-xl border {{ $isMarked ? 'border-red-300 opacity-50' : 'border-neutral-200' }} bg-neutral-100 aspect-square transition">
                            <input type="checkbox"
                                   name="deleted_media[]"
                                   value="{{ $media->id }}"
                                   data-delete-checkbox
                                   {{ $isMarked ? 'checked' : '' }}
                                   class="sr-only">

                            @if ($media->isImage())
                                <img src="{{ asset('storage/' . $media->file_path) }}" alt="Media" class="h-full w-full object-cover">
                            @else
                                <video src="{{ asset('storage/' . $media->file_path) }}" class="h-full w-full object-cover"></video>
                            @endif

                            <button type="button"
                                    data-toggle-delete-media
                                    aria-label="Hapus media ini"
                                    class="absolute top-2 right-2 flex h-7 w-7 items-center justify-center rounded-full {{ $isMarked ? 'bg-neutral-950 text-white' : 'bg-neutral-950/75 text-white hover:bg-red-600' }} text-xs font-bold transition">
                                &times;
                            </button>

                            <span data-deleted-badge
                                  class="{{ $isMarked ? '' : 'hidden' }} pointer-events-none absolute bottom-2 left-2 rounded bg-red-600 px-2 py-0.5 text-[10px] font-semibold text-white">
                                Akan dihapus
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div>
            <label for="caption" class="block text-xs font-semibold uppercase tracking-wider text-neutral-700">
                Caption
            </label>
            <textarea id="caption"
                      name="caption"
                      rows="4"
                      maxlength="2200"
                      class="mt-1.5 w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-neutral-950 focus:border-neutral-950 focus:outline-none">{{ old('caption', $post->caption) }}</textarea>
        </div>

        <div>
            <label for="visibility" class="block text-xs font-semibold uppercase tracking-wider text-neutral-700">
                Visibilitas
            </label>
            <select id="visibility"
                    name="visibility"
                    class="mt-1.5 w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-neutral-950 focus:border-neutral-950 focus:outline-none">
                <option value="public" {{ old('visibility', $post->visibility) === 'public' ? 'selected' : '' }}>Public</option>
                <option value="private" {{ old('visibility', $post->visibility) === 'private' ? 'selected' : '' }}>Private</option>
            </select>
        </div>

        <div class="flex items-center justify-end gap-3 border-t border-neutral-100 pt-5">
            <a href="{{ route('posts.show', $post) }}"
               class="rounded-xl border border-neutral-300 px-4 py-2.5 text-xs font-semibold text-neutral-700 hover:border-neutral-950 transition">
                Batal
            </a>
            <button type="submit"
                    class="rounded-xl bg-neutral-950 px-6 py-2.5 text-xs font-semibold text-white hover:bg-neutral-800 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const grid = document.querySelector('[data-edit-media-grid]');
            if (!grid) return;

            const totalMedia = Number(grid.dataset.totalMedia || 0);
            const warningEl = document.getElementById('edit-media-warning');
            const checkboxes = Array.from(grid.querySelectorAll('[data-delete-checkbox]'));

            const getRemainingCount = () => {
                const checkedCount = checkboxes.filter((cb) => cb.checked).length;
                return totalMedia - checkedCount;
            };

            const syncCardVisual = (card, checked) => {
                const badge = card.querySelector('[data-deleted-badge]');
                const btn = card.querySelector('[data-toggle-delete-media]');

                card.classList.toggle('border-red-300', checked);
                card.classList.toggle('opacity-50', checked);
                card.classList.toggle('border-neutral-200', !checked);

                badge?.classList.toggle('hidden', !checked);

                if (btn) {
                    btn.classList.toggle('bg-neutral-950', checked);
                    btn.classList.toggle('bg-neutral-950/75', !checked);
                    btn.classList.toggle('hover:bg-red-600', !checked);
                }
            };

            grid.addEventListener('click', (event) => {
                const btn = event.target.closest('[data-toggle-delete-media]');
                if (!btn) return;

                const card = btn.closest('[data-media-card]');
                const checkbox = card?.querySelector('[data-delete-checkbox]');
                if (!card || !checkbox) return;

                if (!checkbox.checked && getRemainingCount() <= 1) {
                    warningEl?.classList.remove('hidden');
                    return;
                }

                checkbox.checked = !checkbox.checked;
                warningEl?.classList.add('hidden');
                syncCardVisual(card, checkbox.checked);
            });
        });
    </script>
@endsection