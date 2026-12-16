document.addEventListener('DOMContentLoaded', () => {
    initAjaxInteractions();
    initCarousels();
    initCopyLinks();
    initMediaPreview();
});

/**
 * 1. AJAX Like & Save tanpa reload halaman (tetap fallback ke form submit biasa jika gagal)
 */
function initAjaxInteractions() {
    document.addEventListener('submit', async (event) => {
        const form = event.target.closest('form[data-ajax-interaction]');
        if (!form) return;

        event.preventDefault();

        const button = form.querySelector('button[type="submit"]');
        if (button) button.disabled = true;

        const tokenInput = form.querySelector('input[name="_token"]');
        const methodInput = form.querySelector('input[name="_method"]');
        const httpMethod = methodInput ? methodInput.value.toUpperCase() : 'POST';
        const kind = form.dataset.ajaxInteraction; // 'post-like' | 'post-save' | 'comment-like'

        try {
            const response = await fetch(form.action, {
                method: httpMethod,
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': tokenInput ? tokenInput.value : '',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                form.submit();
                return;
            }

            const data = await response.json();

            if (kind === 'post-like' || kind === 'comment-like') {
                updateLikeFormUI(form, Boolean(data.liked), Number(data.likes_count ?? 0), kind);
            } else if (kind === 'post-save') {
                updateSaveFormUI(form, Boolean(data.saved));
            }
        } catch {
            form.submit();
        } finally {
            if (button) button.disabled = false;
        }
    });
}

function updateLikeFormUI(form, isLiked, count) {
    let methodInput = form.querySelector('input[name="_method"]');
    const button = form.querySelector('button[type="submit"]');
    const textEl = form.querySelector('[data-like-text]');
    const iconEl = form.querySelector('[data-like-icon]');

    if (isLiked) {
        if (!methodInput) {
            methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            form.appendChild(methodInput);
        }
        methodInput.value = 'DELETE';
        button?.classList.remove('text-neutral-600', 'hover:text-neutral-950');
        button?.classList.add('text-neutral-950', 'font-semibold');
        iconEl?.setAttribute('fill', 'currentColor');
    } else {
        methodInput?.remove();
        button?.classList.remove('text-neutral-950', 'font-semibold');
        button?.classList.add('text-neutral-600', 'hover:text-neutral-950');
        iconEl?.setAttribute('fill', 'none');
    }

    if (textEl) {
        textEl.textContent = `${isLiked ? 'Unlike' : 'Like'} (${count})`;
    }
}

function updateSaveFormUI(form, isSaved) {
    let methodInput = form.querySelector('input[name="_method"]');
    const button = form.querySelector('button[type="submit"]');
    const iconEl = form.querySelector('[data-save-icon]');
    const labelEl = form.querySelector('[data-save-label]');

    if (isSaved) {
        if (!methodInput) {
            methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            form.appendChild(methodInput);
        }
        methodInput.value = 'DELETE';
        button?.classList.remove('text-neutral-600', 'hover:text-neutral-950');
        button?.classList.add('text-neutral-950', 'font-semibold');
        iconEl?.setAttribute('fill', 'currentColor');
        if (labelEl) labelEl.textContent = 'Unsave';
    } else {
        methodInput?.remove();
        button?.classList.remove('text-neutral-950', 'font-semibold');
        button?.classList.add('text-neutral-600', 'hover:text-neutral-950');
        iconEl?.setAttribute('fill', 'none');
        if (labelEl) labelEl.textContent = 'Save';
    }
}

/**
 * 2. Carousel Multi-Foto Slider
 */
/**
 * 2. Carousel Multi-Media (Drag / Swipe + Indikator Titik)
 */
function initCarousels() {
    document.querySelectorAll('[data-carousel]').forEach((carousel) => {
        if (carousel.dataset.carouselBound === '1') return;
        carousel.dataset.carouselBound = '1';

        const track = carousel.querySelector('[data-carousel-track]');
        const dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));
        const counter = carousel.querySelector('[data-carousel-counter]');
        const total = track ? track.children.length : 0;

        if (!track || total <= 1) return;

        let currentIndex = Number(carousel.dataset.carouselIndex || 0);
        let isDragging = false;
        let startX = 0;
        let deltaX = 0;
        let movedSignificantly = false;

        const render = (index, animate = true) => {
            currentIndex = Math.max(0, Math.min(index, total - 1));
            carousel.dataset.carouselIndex = String(currentIndex);

            track.style.transition = animate ? 'transform 260ms cubic-bezier(0.22, 1, 0.36, 1)' : 'none';
            track.style.transform = `translateX(-${currentIndex * 100}%)`;

            if (counter) {
                counter.textContent = `${currentIndex + 1} / ${total}`;
            }

            dots.forEach((dot, idx) => {
                if (idx === currentIndex) {
                    dot.classList.remove('w-1.5', 'bg-white/60');
                    dot.classList.add('w-4', 'bg-white');
                } else {
                    dot.classList.remove('w-4', 'bg-white');
                    dot.classList.add('w-1.5', 'bg-white/60');
                }
            });
        };

        dots.forEach((dot) => {
            dot.addEventListener('click', (e) => {
                e.stopPropagation();
                render(Number(dot.dataset.carouselDot), true);
            });
        });

        carousel.addEventListener('pointerdown', (e) => {
            // Abaikan drag jika mulai dari tombol titik atau kontrol video
            if (e.target.closest('[data-carousel-dot]') || e.target.closest('video')) return;
            if (e.pointerType === 'mouse' && e.button !== 0) return;

            isDragging = true;
            movedSignificantly = false;
            startX = e.clientX;
            deltaX = 0;
            track.style.transition = 'none';
            carousel.setPointerCapture?.(e.pointerId);
        });

        carousel.addEventListener('pointermove', (e) => {
            if (!isDragging) return;

            deltaX = e.clientX - startX;
            if (Math.abs(deltaX) > 8) {
                movedSignificantly = true;
            }

            const width = carousel.clientWidth || 1;
            let offsetPx = deltaX;

            // Beri efek tahanan (resistance) di batas awal dan akhir slide
            if ((currentIndex === 0 && deltaX > 0) || (currentIndex === total - 1 && deltaX < 0)) {
                offsetPx = deltaX * 0.3;
            }

            const basePercent = -(currentIndex * 100);
            const deltaPercent = (offsetPx / width) * 100;
            track.style.transform = `translateX(${basePercent + deltaPercent}%)`;
        });

        const finishDrag = (e) => {
            if (!isDragging) return;
            isDragging = false;

            if (e?.pointerId !== undefined && carousel.hasPointerCapture?.(e.pointerId)) {
                carousel.releasePointerCapture(e.pointerId);
            }

            const threshold = 50;
            if (deltaX <= -threshold && currentIndex < total - 1) {
                render(currentIndex + 1, true);
            } else if (deltaX >= threshold && currentIndex > 0) {
                render(currentIndex - 1, true);
            } else {
                render(currentIndex, true);
            }

            deltaX = 0;
        };

        carousel.addEventListener('pointerup', finishDrag);
        carousel.addEventListener('pointercancel', finishDrag);

        carousel.addEventListener('click', (e) => {
            if (movedSignificantly) {
                e.preventDefault();
                e.stopPropagation();
                movedSignificantly = false;
            }
        }, true);

        render(currentIndex, false);
    });
}

/**
 * 3. Salin Tautan Postingan (Copy Link)
 */
function initCopyLinks() {
    document.addEventListener('click', async (event) => {
        const btn = event.target.closest('[data-copy-link]');
        if (!btn) return;

        const url = btn.dataset.copyLink;
        const label = btn.querySelector('[data-copy-label]');
        const originalText = label ? label.textContent : '';

        try {
            await navigator.clipboard.writeText(url);
            if (label) {
                label.textContent = 'Tautan disalin';
                setTimeout(() => {
                    label.textContent = originalText;
                }, 2000);
            }
        } catch {
            window.prompt('Salin tautan postingan ini:', url);
        }
    });
}

/**
 * 4. Live Preview Media saat Upload
 */
/**
 * 4. Live Media Preview pengganti Dropzone saat Upload
 */
function initMediaPreview() {
    const input = document.querySelector('input[data-media-preview-input]');
    const dropzone = document.querySelector('[data-media-dropzone]');
    const wrapper = document.querySelector('[data-media-preview-wrapper]');
    const container = document.querySelector('[data-media-preview-container]');
    const summary = document.querySelector('[data-media-preview-summary]');
    const resetBtn = document.querySelector('[data-media-preview-reset]');

    if (!input || !dropzone || !wrapper || !container) return;

    let activeUrls = [];

    const revokeActiveUrls = () => {
        activeUrls.forEach((url) => URL.revokeObjectURL(url));
        activeUrls = [];
    };

    const showDropzoneState = () => {
        revokeActiveUrls();
        container.innerHTML = '';
        wrapper.classList.add('hidden');
        dropzone.classList.remove('hidden');
    };

    input.addEventListener('change', () => {
        const files = Array.from(input.files || []);

        if (files.length === 0) {
            showDropzoneState();
            return;
        }

        revokeActiveUrls();
        container.innerHTML = '';

        // Atur layout grid: 1 file tampil besar penuh, >1 file tampil grid 2-3 kolom
        container.className = files.length === 1
            ? 'grid grid-cols-1 gap-2 p-2'
            : 'grid grid-cols-2 sm:grid-cols-3 gap-2 p-2';

        files.forEach((file, idx) => {
            const url = URL.createObjectURL(file);
            activeUrls.push(url);

            const item = document.createElement('div');
            item.className = files.length === 1
                ? 'relative overflow-hidden rounded-lg border border-neutral-200 bg-neutral-950'
                : 'relative overflow-hidden rounded-lg border border-neutral-200 bg-neutral-100 aspect-square';

            if (file.type.startsWith('video/')) {
                const video = document.createElement('video');
                video.src = url;
                video.controls = true;
                video.playsInline = true;
                video.className = files.length === 1
                    ? 'max-h-[380px] w-full bg-black object-contain'
                    : 'h-full w-full object-cover';
                item.appendChild(video);
            } else {
                const img = document.createElement('img');
                img.src = url;
                img.alt = file.name;
                img.className = files.length === 1
                    ? 'max-h-[380px] w-full bg-neutral-100 object-contain'
                    : 'h-full w-full object-cover';
                item.appendChild(img);
            }

            const badge = document.createElement('span');
            badge.className = 'absolute bottom-2 left-2 rounded bg-neutral-950/80 px-2 py-0.5 text-[11px] font-medium text-white';
            badge.textContent = files.length > 1
                ? `#${idx + 1} · ${(file.size / (1024 * 1024)).toFixed(1)} MB`
                : `${(file.size / (1024 * 1024)).toFixed(1)} MB`;
            item.appendChild(badge);

            container.appendChild(item);
        });

        if (summary) {
            const isVideo = files[0].type.startsWith('video/');
            summary.textContent = isVideo
                ? `1 video terpilih (${files[0].name})`
                : `${files.length} foto terpilih`;
        }

        dropzone.classList.add('hidden');
        wrapper.classList.remove('hidden');
    });

    resetBtn?.addEventListener('click', () => {
        input.value = '';
        showDropzoneState();
    });
}

function initAvatarPopup() {
    const triggers = document.querySelectorAll('[data-avatar-popup-trigger]');
    const modal = document.querySelector('[data-avatar-popup-modal]');
    if (!triggers.length || !modal) return;

    const imgEl = modal.querySelector('[data-avatar-popup-img]');
    const nameEl = modal.querySelector('[data-avatar-popup-name]');
    const handleEl = modal.querySelector('[data-avatar-popup-handle]');
    const closeBtn = modal.querySelector('[data-avatar-popup-close]');

    let lastTrigger = null;

    const openModal = (trigger) => {
        const src = trigger.dataset.avatarSrc;
        if (!src) return;

        lastTrigger = trigger;
        if (imgEl) {
            imgEl.src = src;
            imgEl.alt = `Foto profil ${trigger.dataset.avatarName || ''}`;
        }
        if (nameEl) nameEl.textContent = trigger.dataset.avatarName || '';
        if (handleEl) handleEl.textContent = trigger.dataset.avatarUsername ? `@${trigger.dataset.avatarUsername}` : '';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.setAttribute('aria-hidden', 'false');
        closeBtn?.focus();
    };

    const closeModal = () => {
        if (modal.classList.contains('hidden')) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.setAttribute('aria-hidden', 'true');
        if (imgEl) imgEl.src = '';
        lastTrigger?.focus();
        lastTrigger = null;
    };

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', () => openModal(trigger));
    });

    closeBtn?.addEventListener('click', closeModal);

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeModal();
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initAvatarPopup();
});