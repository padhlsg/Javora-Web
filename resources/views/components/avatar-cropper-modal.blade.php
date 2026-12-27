@props(['user'])

<div
    id="avatar-cropper-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/65 p-4 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-labelledby="avatar-modal-title"
>
    <div class="w-full max-w-md rounded-3xl bg-white p-5 sm:p-6 shadow-2xl ring-1 ring-slate-200">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 id="avatar-modal-title" class="text-base sm:text-lg font-extrabold text-javora-600">
                    Ubah Foto Profil
                </h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Pilih gambar lalu geser &amp; perbesar untuk mengatur posisi crop.
                </p>
            </div>
            <button
                type="button"
                id="avatar-modal-close"
                aria-label="Tutup modal foto profil"
                class="inline-flex h-8 w-8 items-center justify-center rounded-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-600 cursor-pointer"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>

        <input
            type="file"
            id="avatar-file-input"
            accept="image/jpeg,image/png,image/webp"
            class="hidden"
        >

        {{-- Area Pilih Gambar Awal --}}
        <div id="avatar-dropzone"
            class="mt-4 flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-sky-200 bg-javora-50/60 px-5 py-8 text-center transition hover:border-javora-accent-400 hover:bg-javora-50 cursor-pointer">
            <x-user-avatar :user="$user" text-class="text-2xl" class="h-16 w-16 rounded-2xl bg-javora-600 text-white shadow-md ring-2 ring-javora-accent-400/70" />
            <p class="mt-3 text-xs sm:text-sm font-extrabold text-javora-600">
                Klik atau seret gambar ke sini
            </p>
            <p class="mt-1 text-[11px] text-slate-500">
                JPG, PNG, atau WebP • Maksimal 2 MB
            </p>
        </div>

        {{-- Area Cropper Interaktif (Muncul setelah gambar dipilih) --}}
        <div id="avatar-editor" class="mt-4 hidden space-y-4">
            <div class="flex flex-col items-center">
                <div class="relative h-64 w-64 sm:h-72 sm:w-72 overflow-hidden rounded-2xl bg-slate-900 ring-2 ring-javora-600/20 shadow-inner select-none touch-none">
                    <canvas
                        id="avatar-crop-canvas"
                        width="320"
                        height="320"
                        class="h-full w-full cursor-grab active:cursor-grabbing"
                    ></canvas>
                    {{-- Panduan frame kotak & sudut ala cropper --}}
                    <div class="pointer-events-none absolute inset-3 rounded-xl border border-white/50 shadow-[0_0_0_9999px_rgba(8,21,41,0.35)]"></div>
                </div>
                <p class="mt-2 text-[11px] font-medium text-slate-500">
                    Geser gambar untuk memposisikan • Scroll atau geser slider untuk zoom
                </p>
            </div>

            {{-- Kontrol Zoom & Putar --}}
            <div class="rounded-2xl bg-slate-50 p-3 ring-1 ring-slate-200/80 space-y-2.5">
                <div class="flex items-center gap-2.5">
                    <button type="button" id="avatar-zoom-out" title="Perkecil"
                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-xs font-extrabold text-javora-600 hover:bg-javora-50 cursor-pointer">
                        −
                    </button>
                    <input
                        type="range"
                        id="avatar-zoom-range"
                        min="1"
                        max="3"
                        step="0.02"
                        value="1"
                        class="flex-1 accent-javora-accent-500 cursor-pointer"
                    >
                    <button type="button" id="avatar-zoom-in" title="Perbesar"
                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-xs font-extrabold text-javora-600 hover:bg-javora-50 cursor-pointer">
                        +
                    </button>
                    <span id="avatar-zoom-label" class="w-10 text-right text-[11px] font-bold text-slate-600">100%</span>
                </div>

                <div class="flex items-center justify-between gap-2 pt-1 border-t border-slate-200/70">
                    <button type="button" id="avatar-change-btn"
                        class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-[11px] font-bold text-javora-600 transition hover:bg-javora-50 cursor-pointer">
                        Ganti Gambar
                    </button>
                    <div class="flex items-center gap-1.5">
                        <button type="button" id="avatar-rotate-btn"
                            class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-[11px] font-bold text-slate-600 transition hover:bg-javora-50 hover:text-javora-600 cursor-pointer">
                            ↻ Putar 90°
                        </button>
                        <button type="button" id="avatar-reset-btn"
                            class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-[11px] font-bold text-slate-600 transition hover:bg-slate-100 cursor-pointer">
                            Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <p id="avatar-error-msg" class="mt-3 hidden rounded-xl bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-600 ring-1 ring-rose-200"></p>

        {{-- Tombol Footer --}}
        <div class="mt-5 flex flex-wrap items-center justify-between gap-2">
            @if ($user->avatar_path)
                <form method="POST" action="{{ route('profile.avatar.destroy') }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-xs font-bold text-rose-600 transition hover:bg-rose-100 cursor-pointer">
                        Hapus Foto
                    </button>
                </form>
            @else
                <span></span>
            @endif

            <div class="flex items-center gap-2">
                <button type="button" id="avatar-cancel-btn"
                    class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-600 transition hover:bg-slate-50 cursor-pointer">
                    Batal
                </button>
                <button type="button" id="avatar-save-btn" disabled
                    class="inline-flex items-center gap-1.5 rounded-xl bg-javora-600 px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-javora-500 disabled:opacity-45 disabled:cursor-not-allowed cursor-pointer">
                    <span id="avatar-save-label">Simpan Foto</span>
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const modal = document.getElementById('avatar-cropper-modal');
        const triggers = document.querySelectorAll('[data-avatar-modal-trigger]');
        const closeBtn = document.getElementById('avatar-modal-close');
        const cancelBtn = document.getElementById('avatar-cancel-btn');
        const dropzone = document.getElementById('avatar-dropzone');
        const editor = document.getElementById('avatar-editor');
        const fileInput = document.getElementById('avatar-file-input');
        const canvas = document.getElementById('avatar-crop-canvas');
        const zoomRange = document.getElementById('avatar-zoom-range');
        const zoomOutBtn = document.getElementById('avatar-zoom-out');
        const zoomInBtn = document.getElementById('avatar-zoom-in');
        const zoomLabel = document.getElementById('avatar-zoom-label');
        const rotateBtn = document.getElementById('avatar-rotate-btn');
        const resetBtn = document.getElementById('avatar-reset-btn');
        const changeBtn = document.getElementById('avatar-change-btn');
        const saveBtn = document.getElementById('avatar-save-btn');
        const saveLabel = document.getElementById('avatar-save-label');
        const errorMsg = document.getElementById('avatar-error-msg');

        if (!modal || !canvas || !fileInput) return;

        const ctx = canvas.getContext('2d');
        const CANVAS_SIZE = canvas.width;
        const OUTPUT_SIZE = 512;

        let loadedImage = null;
        let zoom = 1;
        let rotation = 0; // degrees: 0, 90, 180, 270
        let offsetX = 0;
        let offsetY = 0;
        let isDragging = false;
        let dragStartX = 0;
        let dragStartY = 0;

        const showError = (text) => {
            if (!errorMsg) return;
            if (!text) {
                errorMsg.classList.add('hidden');
                errorMsg.textContent = '';
                return;
            }
            errorMsg.textContent = text;
            errorMsg.classList.remove('hidden');
        };

        const openModal = () => {
            showError('');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        };

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            showError('');
        };

        const getEffectiveSize = () => {
            if (!loadedImage) return { w: 1, h: 1 };
            const swapped = rotation % 180 !== 0;
            return {
                w: swapped ? loadedImage.naturalHeight : loadedImage.naturalWidth,
                h: swapped ? loadedImage.naturalWidth : loadedImage.naturalHeight,
            };
        };

        const getBaseScale = (targetSize) => {
            const { w, h } = getEffectiveSize();
            return Math.max(targetSize / w, targetSize / h);
        };

        const clampOffsets = () => {
            if (!loadedImage) return;
            const { w, h } = getEffectiveSize();
            const scale = getBaseScale(CANVAS_SIZE) * zoom;
            const drawW = w * scale;
            const drawH = h * scale;
            const maxX = Math.max(0, (drawW - CANVAS_SIZE) / 2);
            const maxY = Math.max(0, (drawH - CANVAS_SIZE) / 2);
            offsetX = Math.min(maxX, Math.max(-maxX, offsetX));
            offsetY = Math.min(maxY, Math.max(-maxY, offsetY));
        };

        const renderToContext = (targetCtx, targetSize, ratio = 1) => {
            targetCtx.clearRect(0, 0, targetSize, targetSize);
            if (!loadedImage) return;

            const scale = getBaseScale(targetSize) * zoom;
            targetCtx.save();
            targetCtx.translate(targetSize / 2 + offsetX * ratio, targetSize / 2 + offsetY * ratio);
            targetCtx.rotate((rotation * Math.PI) / 180);
            targetCtx.scale(scale, scale);
            targetCtx.drawImage(
                loadedImage,
                -loadedImage.naturalWidth / 2,
                -loadedImage.naturalHeight / 2
            );
            targetCtx.restore();
        };

        const draw = () => {
            clampOffsets();
            renderToContext(ctx, CANVAS_SIZE, 1);
            if (zoomRange) zoomRange.value = String(zoom);
            if (zoomLabel) zoomLabel.textContent = Math.round(zoom * 100) + '%';
        };

        const resetTransform = () => {
            zoom = 1;
            rotation = 0;
            offsetX = 0;
            offsetY = 0;
            draw();
        };

        const loadFile = (file) => {
            showError('');
            if (!file) return;

            const allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (!allowed.includes(file.type)) {
                showError('Format file harus JPG, PNG, atau WebP.');
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                showError('Ukuran gambar sumber terlalu besar (maks 5 MB).');
                return;
            }

            const reader = new FileReader();
            reader.onload = (ev) => {
                const img = new Image();
                img.onload = () => {
                    loadedImage = img;
                    dropzone.classList.add('hidden');
                    editor.classList.remove('hidden');
                    saveBtn.disabled = false;
                    resetTransform();
                };
                img.onerror = () => showError('Gagal membaca gambar. Coba file lain.');
                img.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        };

        triggers.forEach((btn) => btn.addEventListener('click', openModal));
        closeBtn?.addEventListener('click', closeModal);
        cancelBtn?.addEventListener('click', closeModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        dropzone?.addEventListener('click', () => fileInput.click());
        changeBtn?.addEventListener('click', () => fileInput.click());

        dropzone?.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropzone.classList.add('border-javora-accent-400', 'bg-javora-50');
        });
        dropzone?.addEventListener('dragleave', () => {
            dropzone.classList.remove('border-javora-accent-400', 'bg-javora-50');
        });
        dropzone?.addEventListener('drop', (e) => {
            e.preventDefault();
            dropzone.classList.remove('border-javora-accent-400', 'bg-javora-50');
            if (e.dataTransfer?.files?.length) {
                loadFile(e.dataTransfer.files[0]);
            }
        });

        fileInput.addEventListener('change', (e) => {
            if (e.target.files?.length) {
                loadFile(e.target.files[0]);
            }
        });

        canvas.addEventListener('pointerdown', (e) => {
            if (!loadedImage) return;
            isDragging = true;
            dragStartX = e.clientX - offsetX;
            dragStartY = e.clientY - offsetY;
            canvas.setPointerCapture(e.pointerId);
        });

        canvas.addEventListener('pointermove', (e) => {
            if (!isDragging) return;
            offsetX = e.clientX - dragStartX;
            offsetY = e.clientY - dragStartY;
            draw();
        });

        const stopDrag = () => {
            isDragging = false;
        };
        canvas.addEventListener('pointerup', stopDrag);
        canvas.addEventListener('pointercancel', stopDrag);

        canvas.addEventListener('wheel', (e) => {
            if (!loadedImage) return;
            e.preventDefault();
            const delta = e.deltaY < 0 ? 0.1 : -0.1;
            zoom = Math.min(3, Math.max(1, Number((zoom + delta).toFixed(2))));
            draw();
        }, { passive: false });

        zoomRange?.addEventListener('input', (e) => {
            zoom = Number(e.target.value);
            draw();
        });

        zoomOutBtn?.addEventListener('click', () => {
            zoom = Math.max(1, Number((zoom - 0.15).toFixed(2)));
            draw();
        });

        zoomInBtn?.addEventListener('click', () => {
            zoom = Math.min(3, Number((zoom + 0.15).toFixed(2)));
            draw();
        });

        rotateBtn?.addEventListener('click', () => {
            if (!loadedImage) return;
            rotation = (rotation + 90) % 360;
            offsetX = 0;
            offsetY = 0;
            draw();
        });

        resetBtn?.addEventListener('click', resetTransform);

        saveBtn?.addEventListener('click', () => {
            if (!loadedImage) return;
            showError('');
            saveBtn.disabled = true;
            if (saveLabel) saveLabel.textContent = 'Menyimpan...';

            const outCanvas = document.createElement('canvas');
            outCanvas.width = OUTPUT_SIZE;
            outCanvas.height = OUTPUT_SIZE;
            const outCtx = outCanvas.getContext('2d');
            outCtx.fillStyle = '#ffffff';
            outCtx.fillRect(0, 0, OUTPUT_SIZE, OUTPUT_SIZE);
            renderToContext(outCtx, OUTPUT_SIZE, OUTPUT_SIZE / CANVAS_SIZE);

            outCanvas.toBlob(async (blob) => {
                if (!blob) {
                    showError('Gagal memproses hasil crop.');
                    saveBtn.disabled = false;
                    if (saveLabel) saveLabel.textContent = 'Simpan Foto';
                    return;
                }

                const formData = new FormData();
                formData.append('avatar', blob, 'avatar.jpg');

                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
                    const res = await fetch("{{ route('profile.avatar.update') }}", {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: formData,
                    });

                    const data = await res.json().catch(() => ({}));

                    if (!res.ok) {
                        const firstError = data?.errors?.avatar?.[0] || data?.message || 'Gagal mengunggah foto.';
                        showError(firstError);
                        saveBtn.disabled = false;
                        if (saveLabel) saveLabel.textContent = 'Simpan Foto';
                        return;
                    }

                    window.location.reload();
                } catch (_) {
                    showError('Koneksi gagal. Silakan coba lagi.');
                    saveBtn.disabled = false;
                    if (saveLabel) saveLabel.textContent = 'Simpan Foto';
                }
            }, 'image/jpeg', 0.92);
        });
    })();
</script>
@endpush
