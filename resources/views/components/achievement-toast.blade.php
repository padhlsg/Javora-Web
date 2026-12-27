@props(['badges' => []])

@if (count($badges) > 0)
    <div
        id="achievement-toast-root"
        role="status"
        aria-live="polite"
        aria-atomic="true"
        class="pointer-events-none fixed top-4 inset-x-4 sm:top-auto sm:left-auto sm:bottom-6 sm:right-6 z-50 flex justify-center sm:justify-end"
    >
        <div
            id="achievement-toast-card"
            class="pointer-events-auto relative w-full max-w-sm overflow-hidden rounded-2xl border border-sky-300/25 bg-[#081529]/95 p-4 text-white shadow-2xl shadow-sky-950/50 backdrop-blur-md transition-all duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] -translate-y-4 sm:translate-y-0 sm:translate-x-10 opacity-0 scale-95"
        >
            {{-- Diagonal light sweep ala Steam / PlayStation --}}
            <div
                id="achievement-shine-layer"
                class="pointer-events-none absolute inset-y-0 left-0 w-1/2 bg-gradient-to-r from-transparent via-white/20 to-transparent opacity-0"
            ></div>

            {{-- Subtle ambient glow --}}
            <div class="pointer-events-none absolute -top-10 -left-10 h-28 w-28 rounded-full bg-javora-accent-500/25 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-10 -right-10 h-28 w-28 rounded-full bg-sky-400/20 blur-2xl"></div>

            <div class="relative z-10 flex items-start gap-3.5">
                {{-- Emblem Badge dengan Halo Ring --}}
                <div class="relative flex h-13 w-13 shrink-0 items-center justify-center">
                    <span
                        id="achievement-ring"
                        class="absolute inset-0 rounded-2xl border-2 border-javora-accent-400/80 opacity-0"
                    ></span>
                    <div
                        id="achievement-icon-box"
                        class="relative flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-javora-accent-400 to-javora-accent-600 text-2xl shadow-lg shadow-javora-accent-500/35 ring-1 ring-white/25"
                    >
                        <span id="achievement-icon">🏆</span>
                    </div>
                </div>

                <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-[0.16em] text-sky-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-javora-accent-400 animate-pulse"></span>
                            Pencapaian Terbuka
                            <span id="achievement-counter" class="hidden rounded-full bg-white/10 px-1.5 py-0.5 text-[9px] text-white/80"></span>
                        </span>

                        <button
                            type="button"
                            id="achievement-close-btn"
                            aria-label="Tutup notifikasi pencapaian"
                            class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-white/10 hover:text-white cursor-pointer"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        </button>
                    </div>

                    <h3 id="achievement-title" class="mt-1 text-sm font-extrabold text-white truncate"></h3>
                    <p id="achievement-desc" class="mt-0.5 text-xs text-slate-300 leading-snug"></p>

                    <div class="mt-2.5 flex items-center justify-between gap-2">
                        <a href="{{ route('profile') }}"
                            class="inline-flex items-center gap-1 text-[11px] font-bold text-javora-accent-400 transition hover:text-javora-accent-100">
                            <span>Lihat Lencana di Profil</span>
                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Progress bar waktu tampil --}}
            <div class="mt-3 h-1 w-full overflow-hidden rounded-full bg-white/10">
                <div
                    id="achievement-progress-bar"
                    class="h-full w-full rounded-full bg-gradient-to-r from-javora-accent-500 to-sky-400"
                ></div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        (function () {
            const queue = @json($badges);
            if (!Array.isArray(queue) || queue.length === 0) return;

            const iconMap = {
                flag: '🚩',
                check: '✓',
                star: '★',
                flame: '🔥',
                trophy: '🏆',
                bolt: '⚡',
            };

            const card = document.getElementById('achievement-toast-card');
            const shine = document.getElementById('achievement-shine-layer');
            const ring = document.getElementById('achievement-ring');
            const iconBox = document.getElementById('achievement-icon-box');
            const iconEl = document.getElementById('achievement-icon');
            const titleEl = document.getElementById('achievement-title');
            const descEl = document.getElementById('achievement-desc');
            const counterEl = document.getElementById('achievement-counter');
            const progressBar = document.getElementById('achievement-progress-bar');
            const closeBtn = document.getElementById('achievement-close-btn');

            if (!card || !titleEl || !descEl || !iconEl) return;

            const DISPLAY_MS = 4200;
            const GAP_MS = 380;
            let index = 0;
            let hideTimer = null;
            let nextTimer = null;
            let paused = false;

            const playUnlockChime = () => {
                try {
                    const AudioCtx = window.AudioContext || window.webkitAudioContext;
                    if (!AudioCtx) return;
                    const ctx = new AudioCtx();
                    const now = ctx.currentTime;

                    [587.33, 880].forEach((freq, i) => {
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.type = 'triangle';
                        osc.frequency.setValueAtTime(freq, now + i * 0.09);
                        gain.gain.setValueAtTime(0.0001, now + i * 0.09);
                        gain.gain.exponentialRampToValueAtTime(0.08, now + i * 0.09 + 0.02);
                        gain.gain.exponentialRampToValueAtTime(0.0001, now + i * 0.09 + 0.35);
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.start(now + i * 0.09);
                        osc.stop(now + i * 0.09 + 0.38);
                    });

                    setTimeout(() => ctx.close().catch(() => {}), 700);
                } catch (_) {}
            };

            const restartAnimation = (el, className) => {
                if (!el) return;
                el.classList.remove(className);
                void el.offsetWidth;
                el.classList.add(className);
            };

            const hideCard = (onHidden) => {
                clearTimeout(hideTimer);
                card.classList.add('-translate-y-4', 'sm:translate-y-0', 'sm:translate-x-10', 'opacity-0', 'scale-95');
                card.classList.remove('translate-y-0', 'sm:translate-x-0', 'opacity-100', 'scale-100');
                nextTimer = setTimeout(onHidden, GAP_MS);
            };

            const showCurrent = () => {
                if (index >= queue.length) return;

                const badge = queue[index];
                iconEl.textContent = iconMap[badge.icon] || '🔖';
                titleEl.textContent = badge.title || '';
                descEl.textContent = badge.description || '';

                if (counterEl) {
                    if (queue.length > 1) {
                        counterEl.textContent = (index + 1) + ' / ' + queue.length;
                        counterEl.classList.remove('hidden');
                    } else {
                        counterEl.classList.add('hidden');
                    }
                }

                card.classList.remove('-translate-y-4', 'sm:translate-x-10', 'opacity-0', 'scale-95');
                card.classList.add('translate-y-0', 'sm:translate-x-0', 'opacity-100', 'scale-100');

                if (progressBar) {
                    progressBar.style.setProperty('--achievement-duration', DISPLAY_MS + 'ms');
                    progressBar.style.animationPlayState = 'running';
                }

                restartAnimation(shine, 'animate-achievement-shine');
                restartAnimation(iconBox, 'animate-badge-icon-pop');
                restartAnimation(ring, 'animate-badge-ring-pop');
                restartAnimation(progressBar, 'animate-achievement-progress');

                playUnlockChime();

                clearTimeout(hideTimer);
                hideTimer = setTimeout(() => {
                    if (paused) return;
                    advanceQueue();
                }, DISPLAY_MS);
            };

            const advanceQueue = () => {
                hideCard(() => {
                    index += 1;
                    if (index < queue.length) {
                        showCurrent();
                    }
                });
            };

            card.addEventListener('mouseenter', () => {
                paused = true;
                clearTimeout(hideTimer);
                if (progressBar) progressBar.style.animationPlayState = 'paused';
            });

            card.addEventListener('mouseleave', () => {
                if (!paused) return;
                paused = false;
                if (progressBar) progressBar.style.animationPlayState = 'running';
                clearTimeout(hideTimer);
                hideTimer = setTimeout(advanceQueue, 1800);
            });

            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    clearTimeout(hideTimer);
                    clearTimeout(nextTimer);
                    paused = false;
                    advanceQueue();
                });
            }

            setTimeout(showCurrent, 320);
        })();
    </script>
    @endpush
@endif
