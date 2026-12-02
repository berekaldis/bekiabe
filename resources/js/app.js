// Bekiabe Trading PLC — 2026 Smart Public Interactions & Admin Workspace JS

document.addEventListener('DOMContentLoaded', () => {
    initScrollProgress();
    initStickyNavbar();
    initMobileMenu();
    initHeroSlideshow();
    initScrollReveal();
    initCounters();
    initCopyButtons();
    initFaqAccordion();
    initProductQuickView();
    initProductViewToggle();
    initInstantFilters();
    initAdminModals();
    initToastAutoHide();
});

function initScrollProgress() {
    const bar = document.getElementById('scroll-progress');
    if (!bar) return;

    const update = () => {
        const scrollTop = window.scrollY;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const progress = docHeight > 0 ? Math.min(100, (scrollTop / docHeight) * 100) : 0;
        bar.style.width = `${progress}%`;
    };

    window.addEventListener('scroll', update, { passive: true });
    update();
}

function initStickyNavbar() {
    const nav = document.getElementById('site-navbar');
    if (!nav) return;

    const onScroll = () => {
        if (window.scrollY > 24) {
            nav.classList.add('shadow-md', 'bg-[#F3EFE6]/98');
            nav.classList.remove('bg-[#F3EFE6]/90');
        } else {
            nav.classList.remove('shadow-md', 'bg-[#F3EFE6]/98');
            nav.classList.add('bg-[#F3EFE6]/90');
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

function initMobileMenu() {
    const btn = document.getElementById('mobile-menu-toggle');
    const drawer = document.getElementById('mobile-menu-drawer');
    if (!btn || !drawer) return;

    btn.addEventListener('click', () => {
        const expanded = btn.getAttribute('aria-expanded') === 'true';
        btn.setAttribute('aria-expanded', String(!expanded));
        drawer.classList.toggle('hidden');
        btn.textContent = expanded ? 'Menu' : 'Close';
    });
}

function initHeroSlideshow() {
    const container = document.getElementById('hero-slideshow');
    if (!container) return;

    const slides = Array.from(container.querySelectorAll('.hero-slide'));
    const indicators = Array.from(document.querySelectorAll('[data-hero-dot]'));
    const captionEl = document.getElementById('hero-slide-caption');
    const progressEl = document.getElementById('hero-slide-progress');

    if (slides.length <= 1) return;

    let current = 0;
    const intervalMs = 5500;
    let timer = null;

    const goTo = (index) => {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            slide.classList.toggle('is-active', i === current);
        });
        indicators.forEach((dot, i) => {
            dot.classList.toggle('bg-amber-300', i === current);
            dot.classList.toggle('text-stone-950', i === current);
            dot.classList.toggle('border-amber-300', i === current);
            dot.classList.toggle('bg-white/10', i !== current);
            dot.classList.toggle('text-white/85', i !== current);
            dot.classList.toggle('border-white/20', i !== current);
        });
        if (captionEl) {
            captionEl.textContent = slides[current].dataset.caption || '';
        }
        if (progressEl) {
            progressEl.style.transition = 'none';
            progressEl.style.width = '0%';
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    progressEl.style.transition = `width ${intervalMs}ms linear`;
                    progressEl.style.width = '100%';
                });
            });
        }
    };

    const startTimer = () => {
        clearInterval(timer);
        timer = setInterval(() => goTo(current + 1), intervalMs);
    };

    indicators.forEach((dot) => {
        dot.addEventListener('click', () => {
            const idx = Number(dot.dataset.heroDot || 0);
            goTo(idx);
            startTimer();
        });
    });

    goTo(0);
    startTimer();
}

function initScrollReveal() {
    const items = document.querySelectorAll('.reveal');
    if (!items.length) return;

    if (!('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.1, rootMargin: '0px 0px -30px 0px' }
    );

    items.forEach((el) => observer.observe(el));
}

function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;

    const animate = (el) => {
        const target = Number(el.dataset.counter || 0);
        const suffix = el.dataset.suffix || '';
        const duration = 1100;
        const start = performance.now();

        const step = (now) => {
            const t = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - t, 3);
            el.textContent = `${Math.round(target * eased)}${suffix}`;
            if (t < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };

    if (!('IntersectionObserver' in window)) {
        counters.forEach(animate);
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animate(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.4 }
    );

    counters.forEach((c) => observer.observe(c));
}

function initCopyButtons() {
    document.querySelectorAll('[data-copy]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const text = btn.dataset.copy || '';
            if (!text) return;
            const original = btn.textContent;
            try {
                await navigator.clipboard.writeText(text);
                btn.textContent = 'Copied';
                setTimeout(() => {
                    btn.textContent = original;
                }, 1600);
            } catch {
                // fallback silently
            }
        });
    });
}

function initFaqAccordion() {
    document.querySelectorAll('[data-faq-btn]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const panel = btn.nextElementSibling;
            const label = btn.querySelector('[data-faq-state]');
            if (!panel) return;
            const isOpen = !panel.classList.contains('hidden');
            panel.classList.toggle('hidden');
            if (label) {
                label.textContent = isOpen ? 'Open' : 'Close';
            }
        });
    });
}

function initProductQuickView() {
    const modal = document.getElementById('product-quickview-modal');
    if (!modal) return;

    const img = modal.querySelector('[data-qv-image]');
    const category = modal.querySelector('[data-qv-category]');
    const title = modal.querySelector('[data-qv-title]');
    const price = modal.querySelector('[data-qv-price]');
    const stock = modal.querySelector('[data-qv-stock]');
    const desc = modal.querySelector('[data-qv-description]');
    const quoteLink = modal.querySelector('[data-qv-quote]');

    const closeModal = () => {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    };

    document.querySelectorAll('[data-quick-view]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const data = JSON.parse(trigger.dataset.quickView || '{}');
            if (img) {
                img.src = data.image || '';
                img.alt = data.name || 'Product';
            }
            if (category) category.textContent = data.category || 'Ingredient';
            if (title) title.textContent = data.name || '';
            if (price) price.textContent = data.price || '';
            if (stock) stock.textContent = data.stock || '';
            if (desc) desc.textContent = data.description || '';
            if (quoteLink) {
                quoteLink.href = `/contact?product=${encodeURIComponent(data.name || '')}`;
            }

            if (typeof window.gtag === 'function') {
                window.gtag('event', 'view_item', {
                    item_name: data.name || '',
                    item_category: data.category || '',
                });
            }

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        });
    });

    modal.querySelectorAll('[data-qv-close]').forEach((el) => {
        el.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
}

function initProductViewToggle() {
    const gridBtn = document.getElementById('view-grid-btn');
    const listBtn = document.getElementById('view-list-btn');
    const container = document.getElementById('products-grid');
    if (!gridBtn || !listBtn || !container) return;

    const setMode = (mode) => {
        if (mode === 'list') {
            container.classList.remove('sm:grid-cols-2', 'lg:grid-cols-3');
            container.classList.add('grid-cols-1');
            container.querySelectorAll('[data-product-card]').forEach((c) => {
                c.classList.add('md:flex', 'md:flex-row');
                const media = c.querySelector('[data-product-media]');
                if (media) {
                    media.classList.remove('aspect-[4/3]');
                    media.classList.add('md:w-72', 'md:shrink-0', 'h-56', 'md:h-auto');
                }
            });
            listBtn.classList.add('bg-stone-900', 'text-white');
            gridBtn.classList.remove('bg-stone-900', 'text-white');
        } else {
            container.classList.add('sm:grid-cols-2', 'lg:grid-cols-3');
            container.classList.remove('grid-cols-1');
            container.querySelectorAll('[data-product-card]').forEach((c) => {
                c.classList.remove('md:flex', 'md:flex-row');
                const media = c.querySelector('[data-product-media]');
                if (media) {
                    media.classList.add('aspect-[4/3]');
                    media.classList.remove('md:w-72', 'md:shrink-0', 'h-56', 'md:h-auto');
                }
            });
            gridBtn.classList.add('bg-stone-900', 'text-white');
            listBtn.classList.remove('bg-stone-900', 'text-white');
        }
    };

    gridBtn.addEventListener('click', () => setMode('grid'));
    listBtn.addEventListener('click', () => setMode('list'));
}

function initInstantFilters() {
    const searchInput = document.getElementById('live-ingredient-search');
    const grid = document.getElementById('products-grid');
    const countEl = document.getElementById('live-ingredient-count');
    if (searchInput && grid) {
        const cards = Array.from(grid.querySelectorAll('[data-product-card]'));
        const filterCards = () => {
            const term = searchInput.value.trim().toLowerCase();
            let visible = 0;
            cards.forEach((card) => {
                const hay = (card.dataset.searchText || '').toLowerCase();
                const match = term === '' || hay.includes(term);
                card.classList.toggle('hidden', !match);
                if (match) visible++;
            });
            if (countEl) {
                countEl.textContent = `${visible} ingredient${visible === 1 ? '' : 's'} shown`;
            }
        };
        searchInput.addEventListener('input', filterCards);
    }
}

function initAdminModals() {
    const closeAllModals = () => {
        document.querySelectorAll('[data-modal]').forEach((m) => m.classList.add('hidden'));
        document.body.classList.remove('overflow-hidden');
    };

    document.querySelectorAll('[data-modal-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.dataset.modalOpen);
            if (!target) return;
            target.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = btn.closest('[data-modal]');
            if (modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        });
    });

    document.querySelectorAll('[data-modal]').forEach((modal) => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAllModals();
        }
    });
}

function initToastAutoHide() {
    const toast = document.getElementById('flash-toast');
    if (!toast) return;
    setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-y-2');
        setTimeout(() => toast.remove(), 350);
    }, 4500);
}
