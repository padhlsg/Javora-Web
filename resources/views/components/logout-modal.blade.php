<div id="logout-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="logout-modal-title">
    {{-- Backdrop gelap + blur dengan animasi fade --}}
    <div id="logout-modal-backdrop"
        class="fixed inset-0 bg-slate-950/75 backdrop-blur-md opacity-0 transition-opacity duration-200 ease-out">
    </div>

    {{-- Dialog Card dengan animasi scale + slide --}}
    <div id="logout-modal-panel"
        class="relative z-10 w-full max-w-sm rounded-3xl bg-white p-6 sm:p-7 shadow-2xl shadow-slate-950/40 ring-1 ring-white/20 text-center opacity-0 scale-95 translate-y-3 transition-all duration-200 ease-out">
        {{-- Tombol tutup pojok kanan atas --}}
        <button type="button"
            data-logout-close
            aria-label="Tutup"
            class="absolute top-4 right-4 flex h-8 w-8 items-center justify-center rounded-full text-slate-400 transition hover:bg-slate-100 hover:text-slate-600 cursor-pointer">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6 6 18" />
                <path d="m6 6 12 12" />
            </svg>
        </button>

        {{-- Ikon dengan halo lembut --}}
        <div class="relative mx-auto flex h-16 w-16 items-center justify-center">
            <span class="absolute inset-0 rounded-full bg-rose-500/15 animate-ping" style="animation-duration: 2.4s;"></span>
            <span class="relative flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-rose-500 to-rose-600 text-white shadow-lg shadow-rose-500/30">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    <polyline points="16 17 21 12 16 7" />
                    <line x1="21" x2="9" y1="12" y2="12" />
                </svg>
            </span>
        </div>

        <h2 id="logout-modal-title" class="mt-5 text-xl font-extrabold tracking-tight text-javora-600">
            Yakin Mau Keluar?
        </h2>
        <p class="mt-2 text-sm text-slate-500 leading-relaxed">
            Sesi akunmu akan diakhiri. Tenang, semua <span class="font-semibold text-javora-600">XP, Level &amp; Draft kuis</span> kamu tetap tersimpan aman.
        </p>

        <div class="mt-6 grid grid-cols-2 gap-3">
            <button
                type="button"
                data-logout-close
                class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-100 active:scale-[0.98] cursor-pointer"
            >
                Batal
            </button>

            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button
                    type="submit"
                    class="w-full rounded-xl bg-gradient-to-r from-rose-600 to-rose-500 px-4 py-3 text-sm font-bold text-white shadow-md shadow-rose-600/25 transition hover:from-rose-700 hover:to-rose-600 active:scale-[0.98] cursor-pointer"
                >
                    Ya, Keluar
                </button>
            </form>
        </div>
    </div>
</div>

@once
    @push('scripts')
    <script>
        (function () {
            const modal = document.getElementById('logout-modal');
            const backdrop = document.getElementById('logout-modal-backdrop');
            const panel = document.getElementById('logout-modal-panel');
            if (!modal || !backdrop || !panel) return;

            let closeTimer = null;

            const openModal = () => {
                if (closeTimer) clearTimeout(closeTimer);
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');

                requestAnimationFrame(() => {
                    backdrop.classList.remove('opacity-0');
                    backdrop.classList.add('opacity-100');
                    panel.classList.remove('opacity-0', 'scale-95', 'translate-y-3');
                    panel.classList.add('opacity-100', 'scale-100', 'translate-y-0');
                });
            };

            const closeModal = () => {
                backdrop.classList.remove('opacity-100');
                backdrop.classList.add('opacity-0');
                panel.classList.remove('opacity-100', 'scale-100', 'translate-y-0');
                panel.classList.add('opacity-0', 'scale-95', 'translate-y-3');

                closeTimer = setTimeout(() => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    document.body.classList.remove('overflow-hidden');
                }, 200);
            };

            document.querySelectorAll('[data-logout-trigger]').forEach((btn) => {
                btn.addEventListener('click', openModal);
            });

            modal.querySelectorAll('[data-logout-close]').forEach((btn) => {
                btn.addEventListener('click', closeModal);
            });

            backdrop.addEventListener('click', closeModal);

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });
        })();
    </script>
    @endpush
@endonce
