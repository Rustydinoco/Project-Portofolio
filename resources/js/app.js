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

window.Alpine = Alpine;
Alpine.start();
