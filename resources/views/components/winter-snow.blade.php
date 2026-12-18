@props([
    'density' => 'normal',
])

<canvas
    id="winter-snow-canvas"
    data-density="{{ $density }}"
    class="pointer-events-none fixed inset-0 z-40 h-full w-full"
    aria-hidden="true"
></canvas>

@once
    @push('scripts')
    <script>
        (function () {
            const canvas = document.getElementById('winter-snow-canvas');
            if (!canvas) return;

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                canvas.remove();
                return;
            }

            const ctx = canvas.getContext('2d');
            if (!ctx) return;

            const density = canvas.dataset.density || 'normal';
            let width = 0;
            let height = 0;
            let flakes = [];
            let animId = null;

            const getFlakeCount = () => {
                const isMobile = window.innerWidth < 768;
                if (density === 'subtle') {
                    return isMobile ? 16 : 28;
                }
                return isMobile ? 26 : 52;
            };

            const createFlake = (randomY = false) => {
                const radius = 1.6 + Math.random() * 2.8;
                return {
                    x: Math.random() * width,
                    y: randomY ? Math.random() * height : -10 - Math.random() * 40,
                    r: radius,
                    speedY: 0.45 + (radius / 4.4) * 0.95 + Math.random() * 0.35,
                    drift: (Math.random() - 0.5) * 0.35,
                    phase: Math.random() * Math.PI * 2,
                    phaseSpeed: 0.008 + Math.random() * 0.015,
                    opacity: 0.42 + Math.random() * 0.45,
                    isCrystal: radius > 3.6 && Math.random() > 0.55,
                };
            };

            const resize = () => {
                const dpr = Math.min(window.devicePixelRatio || 1, 2);
                width = window.innerWidth;
                height = window.innerHeight;
                canvas.width = Math.floor(width * dpr);
                canvas.height = Math.floor(height * dpr);
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

                const target = getFlakeCount();
                if (flakes.length === 0) {
                    flakes = Array.from({ length: target }, () => createFlake(true));
                } else if (flakes.length < target) {
                    while (flakes.length < target) flakes.push(createFlake(true));
                } else if (flakes.length > target) {
                    flakes = flakes.slice(0, target);
                }
            };

            const drawCrystal = (x, y, r, opacity) => {
                ctx.save();
                ctx.translate(x, y);
                ctx.strokeStyle = `rgba(125, 211, 252, ${opacity * 0.85})`;
                ctx.lineWidth = 1.1;
                for (let i = 0; i < 3; i++) {
                    ctx.rotate(Math.PI / 3);
                    ctx.beginPath();
                    ctx.moveTo(-r * 1.35, 0);
                    ctx.lineTo(r * 1.35, 0);
                    ctx.stroke();
                }
                ctx.fillStyle = `rgba(255, 255, 255, ${opacity})`;
                ctx.beginPath();
                ctx.arc(0, 0, r * 0.42, 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();
            };

            const tick = () => {
                ctx.clearRect(0, 0, width, height);

                for (let i = 0; i < flakes.length; i++) {
                    const f = flakes[i];
                    f.phase += f.phaseSpeed;
                    f.y += f.speedY;
                    f.x += Math.sin(f.phase) * 0.45 + f.drift;

                    if (f.y > height + 14) {
                        flakes[i] = createFlake(false);
                        continue;
                    }
                    if (f.x > width + 14) f.x = -10;
                    if (f.x < -14) f.x = width + 10;

                    if (f.isCrystal) {
                        drawCrystal(f.x, f.y, f.r, f.opacity);
                    } else {
                        // Soft icy-blue rim + bright snow center so flakes remain visible on both light & dark surfaces
                        ctx.beginPath();
                        ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
                        ctx.fillStyle = `rgba(147, 197, 253, ${f.opacity * 0.45})`;
                        ctx.fill();

                        ctx.beginPath();
                        ctx.arc(f.x, f.y, f.r * 0.68, 0, Math.PI * 2);
                        ctx.fillStyle = `rgba(255, 255, 255, ${Math.min(1, f.opacity + 0.15)})`;
                        ctx.fill();
                    }
                }

                animId = requestAnimationFrame(tick);
            };

            resize();
            window.addEventListener('resize', resize, { passive: true });
            document.addEventListener('visibilitychange', () => {
                if (document.hidden && animId) {
                    cancelAnimationFrame(animId);
                    animId = null;
                } else if (!document.hidden && !animId) {
                    animId = requestAnimationFrame(tick);
                }
            });

            animId = requestAnimationFrame(tick);
        })();
    </script>
    @endpush
@endonce
