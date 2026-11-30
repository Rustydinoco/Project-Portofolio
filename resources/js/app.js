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
        stats: { total_clicks: 0, links: [], recent_clicks: [], device_breakdown: {} },
        pollTimer: null,
        async init() {
            await this.fetchStats();
            this.pollTimer = setInterval(() => {
                if (!document.hidden) {
                    this.fetchStats();
                }
            }, 5000);
        },
        destroy() {
            if (this.pollTimer) clearInterval(this.pollTimer);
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
            if (this.hasReacted(slug)) return;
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
    return {
        x: 24,
        dir: 1,
        state: 'walk',
        frame: 0,
        showHeart: false,
        rafId: null,
        lastTime: null,
        frameTimer: null,
        behaviorTimer: null,
        heartTimer: null,
        onResize: null,
        init() {
            this.onResize = () => {
                const maxX = Math.max(16, window.innerWidth - 64);
                if (this.x > maxX) this.x = maxX;
            };
            window.addEventListener('resize', this.onResize);

            const step = (timestamp) => {
                if (this.lastTime === null) {
                    this.lastTime = timestamp;
                }
                const dt = Math.min(0.1, (timestamp - this.lastTime) / 1000);
                this.lastTime = timestamp;

                if (this.state === 'walk') {
                    const maxX = Math.max(16, window.innerWidth - 64);
                    this.x += this.dir * 48 * dt;
                    if (this.x >= maxX) {
                        this.x = maxX;
                        this.dir = -1;
                    } else if (this.x <= 16) {
                        this.x = 16;
                        this.dir = 1;
                    }
                }

                this.rafId = requestAnimationFrame(step);
            };

            this.rafId = requestAnimationFrame(step);

            this.frameTimer = setInterval(() => {
                if (this.state === 'walk') {
                    this.frame = this.frame === 0 ? 1 : 0;
                }
            }, 220);

            this.scheduleNextBehavior();
        },
        scheduleNextBehavior() {
            const delay = 5000 + Math.floor(Math.random() * 3000);
            this.behaviorTimer = setTimeout(() => {
                if (this.state === 'walk') {
                    this.state = 'sit';
                    const sitDuration = 1800 + Math.floor(Math.random() * 1000);
                    this.behaviorTimer = setTimeout(() => {
                        if (Math.random() < 0.35) {
                            this.dir = this.dir === 1 ? -1 : 1;
                        }
                        if (this.state === 'sit') {
                            this.state = 'walk';
                        }
                        this.scheduleNextBehavior();
                    }, sitDuration);
                } else {
                    this.scheduleNextBehavior();
                }
            }, delay);
        },
        pet() {
            if (this.heartTimer) clearTimeout(this.heartTimer);
            this.showHeart = true;
            this.state = 'hop';

            this.heartTimer = setTimeout(() => {
                this.showHeart = false;
                this.state = 'walk';
            }, 1100);
        },
        destroy() {
            if (this.rafId !== null) cancelAnimationFrame(this.rafId);
            if (this.frameTimer) clearInterval(this.frameTimer);
            if (this.behaviorTimer) clearTimeout(this.behaviorTimer);
            if (this.heartTimer) clearTimeout(this.heartTimer);
            if (this.onResize) window.removeEventListener('resize', this.onResize);
        },
    };
};

window.Alpine = Alpine;
Alpine.start();
