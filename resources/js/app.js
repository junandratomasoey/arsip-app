import './bootstrap';

/*
 * Interaksi kecil halaman publik (tanpa library tambahan):
 *  - [data-rotate-words]  : kata di judul berganti tiap beberapa detik
 *  - [data-count-to]      : angka statistik menghitung naik saat tampil
 *  - [data-tabs]          : tab sederhana (tombol [data-tab] -> panel [data-panel])
 * Dijalankan saat halaman dimuat dan setiap navigasi wire:navigate.
 */
const reduceMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function initRotators(root = document) {
    root.querySelectorAll('[data-rotate-words]:not([data-ready])').forEach((el) => {
        el.dataset.ready = '1';
        let words;
        try {
            words = JSON.parse(el.dataset.rotateWords);
        } catch {
            return;
        }
        if (!Array.isArray(words) || words.length < 2 || reduceMotion()) return;

        let index = 0;
        const timer = setInterval(() => {
            if (!el.isConnected) return clearInterval(timer);
            el.classList.add('is-out');
            setTimeout(() => {
                index = (index + 1) % words.length;
                el.textContent = words[index];
                el.classList.remove('is-out');
            }, 350);
        }, 2600);
    });
}

function initCounters(root = document) {
    const counters = root.querySelectorAll('[data-count-to]:not([data-ready])');
    if (!counters.length) return;

    const run = (el) => {
        const target = parseInt(el.dataset.countTo, 10) || 0;
        const format = (n) => n.toLocaleString('id-ID');
        if (reduceMotion() || target === 0) {
            el.textContent = format(target);
            return;
        }
        const duration = 1100;
        const start = performance.now();
        const step = (now) => {
            const t = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - t, 3);
            el.textContent = format(Math.round(target * eased));
            if (t < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };

    const observer = 'IntersectionObserver' in window
        ? new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    observer.unobserve(entry.target);
                    run(entry.target);
                }
            });
        }, { threshold: 0.4 })
        : null;

    counters.forEach((el) => {
        el.dataset.ready = '1';
        observer ? observer.observe(el) : run(el);
    });
}

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-tabs] [data-tab]');
    if (!button) return;
    const group = button.closest('[data-tabs]');
    const name = button.dataset.tab;
    group.querySelectorAll('[data-tab]').forEach((b) => {
        const active = b.dataset.tab === name;
        b.setAttribute('aria-selected', active ? 'true' : 'false');
        b.classList.toggle('is-active', active);
    });
    group.querySelectorAll('[data-panel]').forEach((panel) => {
        panel.hidden = panel.dataset.panel !== name;
    });
});

const init = () => {
    initRotators();
    initCounters();
};

document.addEventListener('DOMContentLoaded', init);
document.addEventListener('livewire:navigated', init);
