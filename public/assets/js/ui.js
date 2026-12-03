(() => {
    // Animasi hanya untuk pengguna yang tidak meminta reduced motion.
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const ready = (fn) => {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', fn, { once: true });
            return;
        }
        fn();
    };

    ready(() => {
        // Reveal saat scroll. Hanya elemen di bawah fold yang disembunyikan,
        // jadi konten tetap terlihat kalau JavaScript gagal dimuat.
        if ('IntersectionObserver' in window) {
            const nodes = Array.from(document.querySelectorAll('.card, .feature, .stat, .ticket'))
                .filter((el) => el.getBoundingClientRect().top > window.innerHeight * 0.92);

            if (nodes.length > 0) {
                const observer = new IntersectionObserver((entries) => {
                    for (const entry of entries) {
                        if (!entry.isIntersecting) {
                            continue;
                        }
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                }, { rootMargin: '0px 0px -6% 0px', threshold: 0.08 });

                for (const el of nodes) {
                    el.classList.add('reveal');
                    observer.observe(el);
                }
            }
        }

        // Parallax halus pada ilustrasi, hanya pointer presisi.
        if (window.matchMedia('(pointer: fine)').matches) {
            document.querySelectorAll('.hero__art, .auth__art').forEach((el) => {
                let frame = 0;

                const move = (event) => {
                    const rect = el.getBoundingClientRect();
                    const x = (event.clientX - rect.left) / rect.width - 0.5;
                    const y = (event.clientY - rect.top) / rect.height - 0.5;

                    cancelAnimationFrame(frame);
                    frame = requestAnimationFrame(() => {
                        el.style.transform = `translate3d(${(-x * 10).toFixed(2)}px, ${(-y * 8).toFixed(2)}px, 0)`;
                    });
                };

                const reset = () => {
                    cancelAnimationFrame(frame);
                    el.style.transform = '';
                };

                el.addEventListener('pointermove', move, { passive: true });
                el.addEventListener('pointerleave', reset);
            });
        }

        // Tutup popup notifikasi saat klik luar / Escape.
        document.querySelectorAll('.notif-pop').forEach((pop) => {
            document.addEventListener('click', (e) => {
                if (pop.open && !pop.contains(e.target)) pop.open = false;
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && pop.open) pop.open = false;
            });
        });
    });
})();
