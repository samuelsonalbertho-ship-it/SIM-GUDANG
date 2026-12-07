import gsap from 'gsap';
import { animate } from 'motion';
import Lenis from 'lenis';

export function initSiminvAnimations() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) return;

    // 1. Lenis Smooth Scrolling
    const lenis = new Lenis({
        duration: 1.0,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
        prevent: (node) => Boolean(node.closest('[role="dialog"], .overflow-y-auto, .overflow-x-auto')),
    });

    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    // 2. GSAP Entrance Animations (cards & table rows fade-up stagger 0.05s)
    const cards = document.querySelectorAll('.sim-card');
    if (cards.length > 0) {
        gsap.from(cards, {
            y: 12,
            opacity: 0,
            duration: 0.4,
            stagger: 0.05,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
        });
    }

    const rows = document.querySelectorAll('.sim-tbody > .sim-tr');
    if (rows.length > 0) {
        gsap.from(rows, {
            y: 8,
            opacity: 0,
            duration: 0.3,
            stagger: 0.05,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
        });
    }

    const toasts = document.querySelectorAll('.sim-toast');
    if (toasts.length > 0) {
        gsap.from(toasts, {
            y: -8,
            opacity: 0,
            duration: 0.35,
            stagger: 0.05,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
        });
    }

    // 2b. Dashboard chart bars grow smoothly from bottom
    const chartBars = document.querySelectorAll('.sim-chart-bar');
    if (chartBars.length > 0) {
        gsap.from(chartBars, {
            scaleY: 0,
            transformOrigin: 'bottom',
            duration: 0.55,
            stagger: 0.04,
            ease: 'power2.out',
            clearProps: 'transform',
        });
    }

    // 3. Counting-up animation for Dashboard metrics (exact final text preserved)
    const counters = document.querySelectorAll('[data-count-to]');
    counters.forEach((el) => {
        const target = parseFloat(el.dataset.countTo || '0');
        const finalText = el.dataset.countText || el.textContent.trim();
        const prefix = el.dataset.countPrefix || '';
        if (Number.isNaN(target) || target <= 0) {
            el.textContent = prefix + finalText;
            return;
        }

        const state = { val: 0 };
        const formatter = new Intl.NumberFormat('en-US');
        gsap.to(state, {
            val: target,
            duration: 0.85,
            ease: 'power2.out',
            onUpdate: () => {
                el.textContent = prefix + formatter.format(Math.round(state.val));
            },
            onComplete: () => {
                el.textContent = prefix + finalText;
            },
        });
    });

    // 4. Motion Micro-interactions: buttons scale 1.03x on hover
    const btnSelector = '.sim-btn-primary, .sim-btn-secondary, .sim-btn-danger, .sim-btn-action, .sim-btn-action-danger';
    document.querySelectorAll(btnSelector).forEach((btn) => {
        btn.addEventListener('mouseenter', () => {
            if (btn.disabled) return;
            animate(btn, { scale: 1.03 }, { duration: 0.15, easing: 'ease-out' });
        });
        btn.addEventListener('mouseleave', () => {
            animate(btn, { scale: 1 }, { duration: 0.15, easing: 'ease-out' });
        });
        btn.addEventListener('mousedown', () => {
            if (btn.disabled) return;
            animate(btn, { scale: 0.98 }, { duration: 0.1, easing: 'ease-out' });
        });
        btn.addEventListener('mouseup', () => {
            if (btn.disabled) return;
            animate(btn, { scale: 1.03 }, { duration: 0.12, easing: 'ease-out' });
        });
    });

    // 5. Motion Micro-interactions: summary cards lift 4px on hover
    document.querySelectorAll('.sim-card-hover').forEach((card) => {
        card.addEventListener('mouseenter', () => {
            animate(card, { y: -4 }, { duration: 0.18, easing: 'ease-out' });
        });
        card.addEventListener('mouseleave', () => {
            animate(card, { y: 0 }, { duration: 0.18, easing: 'ease-out' });
        });
    });

    // 6. Subtle page transition on internal navigation
    const main = document.querySelector('main');
    if (main) {
        gsap.from(main, {
            opacity: 0,
            y: 6,
            duration: 0.25,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
        });

        document.addEventListener('click', (e) => {
            const link = e.target.closest('a[href]');
            if (!link) return;
            const href = link.getAttribute('href');
            if (
                !href ||
                href.startsWith('#') ||
                href.startsWith('javascript:') ||
                href.startsWith('mailto:') ||
                href.startsWith('tel:') ||
                link.target === '_blank' ||
                link.hasAttribute('download') ||
                e.metaKey || e.ctrlKey || e.shiftKey || e.altKey
            ) {
                return;
            }
            if (link.origin === window.location.origin) {
                animate(main, { opacity: 0.6 }, { duration: 0.12, easing: 'ease-out' });
            }
        });
    }

    // 7. Automatic loading state on POST form submit (prevents double-submit)
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        const method = (form.getAttribute('method') || 'GET').toUpperCase();
        if (method === 'GET' || form.target === '_blank' || form.hasAttribute('data-no-loading')) return;

        const btn = e.submitter || form.querySelector('button[type="submit"]');
        if (!btn || btn.disabled) return;

        btn.disabled = true;
        btn.classList.add('opacity-80', 'cursor-wait');
        const spinner = document.createElement('span');
        spinner.className = 'inline-block w-3.5 h-3.5 border-2 border-current border-t-transparent rounded-full animate-spin shrink-0';
        spinner.setAttribute('aria-hidden', 'true');
        btn.prepend(spinner);
    });
}
