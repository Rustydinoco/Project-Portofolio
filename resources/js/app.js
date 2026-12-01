import Alpine from 'alpinejs';

const csrfToken = () =>
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

window.portfolioApp = function portfolioApp() {
    return {
        readerMode: localStorage.getItem('portfolio_reader_mode') || 'hr',
        setReaderMode(mode) {
            this.readerMode = mode === 'tech' ? 'tech' : 'hr';
            localStorage.setItem('portfolio_reader_mode', this.readerMode);
        },
    };
};

window.projectStatusBoard = function projectStatusBoard(endpoint) {
    return {
        statuses: {},
        loaded: false,
        async init() {
            try {
                const res = await fetch(endpoint, { headers: { Accept: 'application/json' } });
                if (res.ok) {
                    const data = await res.json();
                    this.statuses = data.projects || {};
                }
            } catch {
                // Keep graceful fallback state
            } finally {
                this.loaded = true;
            }
        },
        statusFor(key) {
            if (!this.loaded) return 'checking';
            return this.statuses[key]?.status || 'unconfigured';
        },
        metaFor(key) {
            return this.statuses[key]?.meta || {};
        },
    };
};

window.urlShortenerLab = function urlShortenerLab(shortenUrl, statsUrl) {
    return {
        url: '',
        alias: '',
        submitting: false,
        errorMessage: '',
        createdLink: null,
        copied: false,
        loadingStats: false,
        stats: { total_clicks: 0, links: [], recent_clicks: [] },
        pollTimer: null,
        observer: null,
        isVisible: false,
        async init() {
            await this.fetchStats();

            if ('IntersectionObserver' in window) {
                this.observer = new IntersectionObserver(
                    (entries) => {
                        this.isVisible = Boolean(entries[0]?.isIntersecting);
                    },
                    { threshold: 0.1 },
                );
                this.observer.observe(this.$el);
            } else {
                this.isVisible = true;
            }

            this.pollTimer = setInterval(() => {
                if (!document.hidden && this.isVisible) {
                    this.fetchStats();
                }
            }, 5000);
        },
        destroy() {
            if (this.pollTimer) clearInterval(this.pollTimer);
            if (this.observer) this.observer.disconnect();
        },
        async shorten() {
            this.errorMessage = '';
            this.submitting = true;
            this.copied = false;
            try {
                const payload = { url: this.url };
                if (this.alias.trim() !== '') {
                    payload.alias = this.alias.trim();
                }
                const res = await fetch(shortenUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                    },
                    body: JSON.stringify(payload),
                });
                const data = await res.json();
                if (!res.ok) {
                    const firstError = data?.errors ? Object.values(data.errors)[0]?.[0] : null;
                    this.errorMessage = firstError || data?.message || 'Gagal membuat short link.';
                    return;
                }
                this.createdLink = data;
                this.url = '';
                this.alias = '';
                await this.fetchStats();
            } catch {
                this.errorMessage = 'Terjadi kesalahan jaringan. Coba lagi.';
            } finally {
                this.submitting = false;
            }
        },
        async fetchStats() {
            this.loadingStats = true;
            try {
                const res = await fetch(statsUrl, { headers: { Accept: 'application/json' } });
                if (res.ok) {
                    this.stats = await res.json();
                }
            } catch {
                // Keep last known stats
            } finally {
                this.loadingStats = false;
            }
        },
        async copyUrl(text) {
            try {
                await navigator.clipboard.writeText(text);
                this.copied = true;
                setTimeout(() => { this.copied = false; }, 1800);
            } catch {
                this.copied = false;
            }
        },
        formatTime(iso) {
            if (!iso) return '';
            const d = new Date(iso);
            return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        },
    };
};

window.techRadarBoard = function techRadarBoard(initialPosts, reactedSlugs) {
    const inFlight = new Set();

    return {
        posts: initialPosts,
        reacted: reactedSlugs || [],
        search: '',
        activeTag: '',
        get filteredPosts() {
            const q = this.search.trim().toLowerCase();
            return this.posts.filter((post) => {
                const matchesTag = this.activeTag === '' || post.tags.includes(this.activeTag);
                if (!matchesTag) return false;
                if (q === '') return true;
                const hay = [post.title, post.summary, post.takeaway, ...post.tags].join(' ').toLowerCase();
                return hay.includes(q);
            });
        },
        hasReacted(slug) {
            return this.reacted.includes(slug);
        },
        async react(slug) {
            if (this.hasReacted(slug) || inFlight.has(slug)) return;
            inFlight.add(slug);
            try {
                const res = await fetch(`/api/radar/${encodeURIComponent(slug)}/react`, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                    },
                });
                if (res.ok) {
                    const data = await res.json();
                    const target = this.posts.find((p) => p.slug === slug);
                    if (target) target.insightful_count = data.insightful_count;
                    if (!this.reacted.includes(slug)) this.reacted.push(slug);
                }
            } catch {
                // Ignore transient errors
            } finally {
                inFlight.delete(slug);
            }
        },
    };
};

window.pixelPortrait = function pixelPortrait(src, pixelSrc = null) {
    return {
        src,
        pixelSrc,
        hasSprite: Boolean(pixelSrc),
        pixelated: false,
        hovered: false,
        ready: false,
        get isPixelMode() {
            return Boolean(this.src) && (this.pixelated || this.hovered);
        },
        toggle() {
            if (!this.src) return;
            this.pixelated = !this.pixelated;
        },
        init() {
            if (!this.src) return;

            if (this.hasSprite) {
                this.ready = true;
                return;
            }

            const img = new Image();
            img.onload = () => {
                const canvas = this.$refs.canvas;
                if (!canvas) return;

                const targetW = 352;
                const targetH = 440;
                const sampleW = 44;
                const sampleH = 55;
                const targetRatio = targetW / targetH;
                const imgRatio = img.naturalWidth / img.naturalHeight;

                let sx = 0;
                const sy = 0;
                let sw = img.naturalWidth;
                let sh = img.naturalHeight;

                if (imgRatio > targetRatio) {
                    sh = img.naturalHeight;
                    sw = sh * targetRatio;
                    sx = (img.naturalWidth - sw) / 2;
                } else {
                    sw = img.naturalWidth;
                    sh = sw / targetRatio;
                }

                const offscreen = document.createElement('canvas');
                offscreen.width = sampleW;
                offscreen.height = sampleH;
                const offCtx = offscreen.getContext('2d');
                if (!offCtx) return;

                offCtx.imageSmoothingEnabled = true;
                offCtx.drawImage(img, sx, sy, sw, sh, 0, 0, sampleW, sampleH);

                canvas.width = targetW;
                canvas.height = targetH;
                const ctx = canvas.getContext('2d');
                if (!ctx) return;

                ctx.imageSmoothingEnabled = false;
                ctx.drawImage(offscreen, 0, 0, sampleW, sampleH, 0, 0, targetW, targetH);
                this.ready = true;
            };
            img.src = this.src;
        },
    };
};

window.pixelPet = function pixelPet() {
    let posX = 24;
    let rafId = null;
    let lastDraw = 0;
    let frameTimer = null;
    let behaviorTimer = null;
    let heartTimer = null;
    let onResize = null;
    let onTreat = null;
    let onSync = null;

    return {
        dir: 1,
        state: 'walk',
        frame: 0,
        pets: 0,
        showHeart: false,
        emitStatus() {
            window.dispatchEvent(
                new CustomEvent('neko:status', {
                    detail: { state: this.state, pets: this.pets },
                }),
            );
        },
        init() {
            const walker = this.$refs.walker;
            const clampMax = () => Math.max(16, window.innerWidth - 64);

            onResize = () => {
                const maxX = clampMax();
                if (posX > maxX && walker) {
                    posX = maxX;
                    walker.style.transform = `translate3d(${Math.round(posX)}px, 0, 0)`;
                }
            };
            window.addEventListener('resize', onResize, { passive: true });

            onTreat = () => this.pet();
            onSync = () => this.emitStatus();
            window.addEventListener('neko:treat', onTreat);
            window.addEventListener('neko:sync', onSync);

            const step = (timestamp) => {
                if (document.hidden) {
                    lastDraw = timestamp;
                    rafId = requestAnimationFrame(step);
                    return;
                }

                if (lastDraw === 0) {
                    lastDraw = timestamp;
                }

                // Authentic 8-bit ~24fps step without triggering Alpine reactive proxies
                const elapsed = timestamp - lastDraw;
                if (elapsed >= 42) {
                    const dt = Math.min(0.1, elapsed / 1000);
                    lastDraw = timestamp;

                    if (this.state === 'walk' && walker) {
                        const maxX = clampMax();
                        posX += this.dir * 48 * dt;
                        if (posX >= maxX) {
                            posX = maxX;
                            this.dir = -1;
                        } else if (posX <= 16) {
                            posX = 16;
                            this.dir = 1;
                        }
                        walker.style.transform = `translate3d(${Math.round(posX)}px, 0, 0)`;
                    }
                }

                rafId = requestAnimationFrame(step);
            };

            rafId = requestAnimationFrame(step);

            frameTimer = setInterval(() => {
                if (!document.hidden && this.state === 'walk') {
                    this.frame = this.frame === 0 ? 1 : 0;
                }
            }, 220);

            this.emitStatus();
            this.scheduleNextBehavior();
        },
        scheduleNextBehavior() {
            const delay = 5000 + Math.floor(Math.random() * 3000);
            behaviorTimer = setTimeout(() => {
                if (this.state === 'walk') {
                    this.state = 'sit';
                    this.emitStatus();
                    const sitDuration = 1800 + Math.floor(Math.random() * 1000);
                    behaviorTimer = setTimeout(() => {
                        if (Math.random() < 0.35) {
                            this.dir = this.dir === 1 ? -1 : 1;
                        }
                        if (this.state === 'sit') {
                            this.state = 'walk';
                            this.emitStatus();
                        }
                        this.scheduleNextBehavior();
                    }, sitDuration);
                } else {
                    this.scheduleNextBehavior();
                }
            }, delay);
        },
        pet() {
            if (heartTimer) clearTimeout(heartTimer);
            this.pets += 1;
            this.showHeart = true;
            this.state = 'hop';
            this.emitStatus();

            heartTimer = setTimeout(() => {
                this.showHeart = false;
                this.state = 'walk';
                this.emitStatus();
            }, 1100);
        },
        destroy() {
            if (rafId !== null) cancelAnimationFrame(rafId);
            if (frameTimer) clearInterval(frameTimer);
            if (behaviorTimer) clearTimeout(behaviorTimer);
            if (heartTimer) clearTimeout(heartTimer);
            if (onResize) window.removeEventListener('resize', onResize);
            if (onTreat) window.removeEventListener('neko:treat', onTreat);
            if (onSync) window.removeEventListener('neko:sync', onSync);
        },
    };
};

window.nekoDock = function nekoDock() {
    let onStatus = null;
    let wakeTimer = null;

    return {
        status: 'walk',
        pets: 0,
        awake: false,
        init() {
            onStatus = (event) => {
                this.status = event.detail?.state || 'walk';
                this.pets = event.detail?.pets ?? 0;
            };
            window.addEventListener('neko:status', onStatus);
            window.dispatchEvent(new CustomEvent('neko:sync'));
        },
        wake() {
            if (wakeTimer) clearTimeout(wakeTimer);
            this.awake = true;
            wakeTimer = setTimeout(() => {
                this.awake = false;
            }, 1300);
        },
        giveTreat() {
            this.wake();
            window.dispatchEvent(new CustomEvent('neko:treat'));
        },
        destroy() {
            if (onStatus) window.removeEventListener('neko:status', onStatus);
            if (wakeTimer) clearTimeout(wakeTimer);
        },
    };
};

window.Alpine = Alpine;
Alpine.start();
