# Functional Internship Portfolio Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build a bilingual (ID/EN), functional Laravel portfolio featuring an HR/Technical reader mode, cached live project status checks, a session-scoped Live URL Shortener & Traffic Monitor mini-lab, and a searchable file-based Tech Radar with PostgreSQL-backed reactions.

**Architecture:** A single Laravel monolith using Blade, Tailwind CSS, and Alpine.js backed by PostgreSQL (`pgsql`). Profile data, 3 featured project case studies (bilingual HR/Tech narratives), and deployment URLs live in `config/portfolio.php` with placeholder defaults; Tech Radar essays live in `content/radar/*.md`; dynamic state (short links, click telemetry, reaction counts) lives in PostgreSQL and is accessed via lightweight JSON endpoints hydrated by Alpine.js.

**Tech Stack:** PHP 8.2+, Laravel 11/12, PostgreSQL (`pgsql`), Blade, Tailwind CSS, Alpine.js, Vite, PHPUnit/Pest.

**Spec:** `docs/superpowers/specs/2026-11-30-internship-portfolio-design.md`

## Global Constraints

- Framework & frontend: Laravel + Blade + Tailwind CSS + Alpine.js (no React, Vue, Next.js, or TypeScript).
- Database: PostgreSQL (`DB_CONNECTION=pgsql`) using standard Laravel migrations.
- Bilingual: Full Indonesian (`id`, default) and English (`en`) support across UI, project case studies, and Tech Radar articles.
- Config-first content: Profile, 3 projects, external URLs, and CV PDF use editable config/file placeholders (`config/portfolio.php`, `content/radar/`, `public/cv/cv.pdf`) with graceful unconfigured fallbacks.
- External health checks must be asynchronous (fetched client-side via `/api/status`), cached (5–10 min TTL), and bounded by a 3-second timeout so page load never blocks.
- Live Traffic Monitor must only expose seeded links + the current visitor's session links (`is_seeded` or matching `creator_token`), while `/s/{code}` redirects publicly.
- UI aesthetic: Intentional **Pixel / Retro-Pixel** concept guided by `taste-skill` and `anti-slop` (crisp pixel borders/shadows/icons, pixel display typography paired with clean legible body/mono fonts, high contrast, zero messy clutter or generic AI-template gradients).
- URL Shortener Lab card explicitly credits the original **Python + RabbitMQ** GitHub repo, while the live Mini-Lab is clearly labeled as an interactive simplified Laravel + PostgreSQL demo.

## Review Focus

- **Untrusted URLs in Mini-Lab (`POST /api/lab/shorten`):** `javascript:`, malformed URLs, localhost/private IPs (`127.0.0.1`, `169.254.169.254`, `10.0.0.1`), and self-host redirect loops must be rejected with HTTP 422. *(Pinned in Task 3)*
- **Cross-session visibility in Traffic Monitor (`GET /api/lab/stats`):** Visitor B must never see links created by Visitor A in `/api/lab/stats`, while Visitor A's `/s/{code}` still returns HTTP 302 publicly. *(Pinned in Task 3)*
- **External timeout or 5xx on `/api/status`:** When UKM app, Streamlit, or GitHub times out or returns 503, `/api/status` must return HTTP 200 JSON with `status: "unavailable"` and cache the result without throwing a 500. *(Pinned in Task 2)*
- **Unconfigured placeholders on fresh clone:** With blank/placeholder project URLs and no `public/cv/cv.pdf`, homepage returns HTTP 200, `/api/status` returns `unconfigured` without outbound HTTP calls, and CV download degrades gracefully. *(Pinned in Tasks 2 & 5)*
- **Invalid locale & duplicate reaction spam:** Requesting an unsupported locale (`/locale/fr`) falls back safely to `id`; posting multiple reactions to the same Tech Radar slug within one session increments `insightful_count` at most once. *(Pinned in Tasks 4 & 5)*

---

## File Structure

- `config/portfolio.php` — Profile, links, CV path, and 3 bilingual (HR + Tech) project definitions reading URLs from `.env`.
- `lang/id/portfolio.php`, `lang/en/portfolio.php` — Bilingual UI labels and copy.
- `app/Http/Middleware/SetLocale.php` — Applies validated `id`/`en` locale from session.
- `app/Services/ProjectStatusService.php` — Cached, 3s-timeout HTTP health checks + GitHub repo metadata fetcher.
- `app/Http/Controllers/Api/StatusController.php` — `GET /api/status`.
- `database/migrations/*_create_short_links_table.php`, `*_create_short_link_clicks_table.php`, `*_create_radar_reactions_table.php` — PostgreSQL schema.
- `app/Models/ShortLink.php`, `app/Models/ShortLinkClick.php`, `app/Models/RadarReaction.php` — Eloquent models.
- `app/Rules/SafeExternalUrl.php` — SSRF, scheme, and self-loop URL validation rule.
- `app/Services/UserAgentParser.php` — Zero-PII browser & device category extractor.
- `app/Http/Controllers/LabController.php` — `POST /api/lab/shorten`, `GET /api/lab/stats`, `GET /s/{code}`.
- `database/seeders/PortfolioDemoSeeder.php` — Seeds 3 sample short links and initial click logs.
- `content/radar/*.md` — 3 bilingual Tech Radar draft essays.
- `app/Services/TechRadarRepository.php` — Reads/parses `content/radar/*.md`, filters by locale/tag/search, merges DB reaction counts.
- `app/Http/Controllers/RadarController.php` — `GET /radar/{slug}`, `POST /api/radar/{slug}/react`.
- `app/Http/Controllers/PortfolioController.php` — `GET /`, `POST /locale/{locale}`, `GET /cv/download`.
- `resources/views/layouts/app.blade.php`, `resources/views/portfolio/index.blade.php`, `resources/views/portfolio/partials/{hero,projects,mini-lab,tech-radar}.blade.php`, `resources/views/radar/show.blade.php` — Editorial Blade + Tailwind + Alpine.js UI.

---

### Task 1: Laravel Scaffold, PostgreSQL Config, Bilingual Layer & Portfolio Config

**Files:**
- Create: Laravel skeleton (`composer.json`, `package.json`, `vite.config.js`, `.env.example`, `phpunit.xml`)
- Create: `config/portfolio.php`
- Create: `lang/id/portfolio.php`, `lang/en/portfolio.php`
- Create: `app/Http/Middleware/SetLocale.php`
- Modify: `bootstrap/app.php`
- Test: `tests/Feature/PortfolioConfigAndLocaleTest.php`

**Interfaces:**
- Produces:
  - `config('portfolio.profile')` — `['name', 'role' => ['id', 'en'], 'bio' => ['id', 'en'], 'links' => ['github', 'linkedin', 'email'], 'cv_path']`
  - `config('portfolio.projects')` — array of 3 projects, each with `key` (`ukm_app`, `stock_predictor`, `url_shortener`), `url`, `repo_slug`, `type` (`web` | `streamlit` | `github`), `title` (`id`/`en`), `hr_summary` (`id`/`en`), `tech_summary` (`id`/`en`), `stack` (array of strings)
  - `SetLocale` middleware reading `session('locale', 'id')` restricted to `['id', 'en']`

- [ ] **Step 1: Scaffold Laravel app and configure PostgreSQL defaults**
  - Initialize Laravel project in workspace root (`D:\Project Portofolio`), install `tailwindcss` and `alpinejs` via npm/Vite, and set `.env.example` to `DB_CONNECTION=pgsql`, `DB_HOST=127.0.0.1`, `DB_PORT=5432`, `DB_DATABASE=portfolio`, `DB_USERNAME=postgres`, plus `PORTFOLIO_UKM_URL=`, `PORTFOLIO_STREAMLIT_URL=`, `PORTFOLIO_GITHUB_REPO=`.
  - Configure `phpunit.xml` to use PostgreSQL test database (`DB_CONNECTION=pgsql`, `DB_DATABASE=portfolio_test`).

- [ ] **Step 2: Write the failing test in `tests/Feature/PortfolioConfigAndLocaleTest.php`**

```php
public function test_portfolio_config_defines_three_bilingual_projects_and_locale_middleware_defaults_to_id(): void
{
    $projects = config('portfolio.projects');
    $this->assertCount(3, $projects);
    foreach ($projects as $project) {
        $this->assertArrayHasKey('id', $project['hr_summary']);
        $this->assertArrayHasKey('en', $project['hr_summary']);
        $this->assertArrayHasKey('id', $project['tech_summary']);
        $this->assertArrayHasKey('en', $project['tech_summary']);
    }

    $this->assertSame('id', app()->getLocale());
    $this->assertNotEmpty(__('portfolio.nav.projects', [], 'id'));
    $this->assertNotEmpty(__('portfolio.nav.projects', [], 'en'));
}
```

- [ ] **Step 3: Run test to verify it fails**
  - Run: `php artisan test --filter=PortfolioConfigAndLocaleTest`
  - Expected: FAIL (`config('portfolio.projects')` is null).

- [ ] **Step 4: Implement `config/portfolio.php`, `lang/{id,en}/portfolio.php`, and `app/Http/Middleware/SetLocale.php`**
  - Populate `config/portfolio.php` with placeholder profile/links, `cv_path => public_path('cv/cv.pdf')`, and the 3 real projects (`ukm_app`, `stock_predictor`, `url_shortener`) with bilingual HR & Technical copy and env-backed URLs.
  - Create `lang/id/portfolio.php` and `lang/en/portfolio.php` covering nav, hero, mode toggle, status badges, mini-lab labels, and Tech Radar labels.
  - Implement `SetLocale::handle(Request $request, Closure $next)` checking `in_array($locale, ['id', 'en'], true)` with fallback `'id'`, and register it in `bootstrap/app.php` web middleware group.

- [ ] **Step 5: Run test to verify it passes**
  - Run: `php artisan test --filter=PortfolioConfigAndLocaleTest`
  - Expected: PASS.

- [ ] **Step 6: Commit**
  - `git add . && git commit -m "feat: scaffold laravel pgsql app with bilingual portfolio config"`

---

### Task 2: Cached Live Project Status & GitHub Metadata API

**Files:**
- Create: `app/Services/ProjectStatusService.php`
- Create: `app/Http/Controllers/Api/StatusController.php`
- Modify: `routes/web.php` (or `routes/api.php`)
- Test: `tests/Feature/ProjectStatusApiTest.php`

**Interfaces:**
- Consumes: `config('portfolio.projects')` from Task 1.
- Produces:
  - `ProjectStatusService::getStatuses(): array` returning keyed map `[project_key => ['status' => 'online'|'unavailable'|'unconfigured', 'checked_at' => ISO8601, 'meta' => array]]`
  - Endpoint `GET /api/status` returning HTTP 200 JSON `['projects' => [...]]`.

- [ ] **Step 1: Write the failing tests in `tests/Feature/ProjectStatusApiTest.php`**

```php
public function test_unconfigured_urls_return_unconfigured_without_outbound_requests(): void
{
    Http::fake();
    config()->set('portfolio.projects.0.url', '');
    config()->set('portfolio.projects.1.url', '');
    config()->set('portfolio.projects.2.repo_slug', '');

    $response = $this->getJson('/api/status');
    $response->assertOk()
        ->assertJsonPath('projects.ukm_app.status', 'unconfigured')
        ->assertJsonPath('projects.stock_predictor.status', 'unconfigured')
        ->assertJsonPath('projects.url_shortener.status', 'unconfigured');

    Http::assertNothingSent();
}

public function test_configured_services_return_online_and_unavailable_safely_and_cache_results(): void
{
    Http::fake([
        'https://ukm.example.com' => Http::response('OK', 200),
        'https://ml.example.com' => Http::response('Service Unavailable', 503),
        'https://api.github.com/repos/user/url-shortener' => Http::response([
            'stargazers_count' => 7,
            'language' => 'PHP',
            'pushed_at' => '2026-11-01T10:00:00Z',
        ], 200),
    ]);

    config()->set('portfolio.projects.0.url', 'https://ukm.example.com');
    config()->set('portfolio.projects.1.url', 'https://ml.example.com');
    config()->set('portfolio.projects.2.repo_slug', 'user/url-shortener');

    $this->getJson('/api/status')
        ->assertOk()
        ->assertJsonPath('projects.ukm_app.status', 'online')
        ->assertJsonPath('projects.stock_predictor.status', 'unavailable')
        ->assertJsonPath('projects.url_shortener.status', 'online')
        ->assertJsonPath('projects.url_shortener.meta.stars', 7);

    // Second call hits cache — total outbound calls remain 3
    $this->getJson('/api/status')->assertOk();
    Http::assertSentCount(3);
}
```

- [ ] **Step 2: Run test to verify it fails**
  - Run: `php artisan test --filter=ProjectStatusApiTest`
  - Expected: FAIL (404 `/api/status`).

- [ ] **Step 3: Implement `ProjectStatusService` and `StatusController`**
  - `ProjectStatusService::getStatuses(): array` caches per-project check for 300 seconds via `Cache::remember`, uses `Http::timeout(3)->connectTimeout(2)` wrapped in `try/catch (ConnectionException|Throwable)` returning `'unavailable'` on any error or non-2xx/3xx status.
  - For `type === 'github'`, queries `https://api.github.com/repos/{repo_slug}` with `Accept: application/vnd.github+json` and `User-Agent` header, extracting `stars`, `language`, and `updated_at`.
  - Wire `GET /api/status` to `StatusController::__invoke()`.

- [ ] **Step 4: Run test to verify it passes**
  - Run: `php artisan test --filter=ProjectStatusApiTest`
  - Expected: PASS.

- [ ] **Step 5: Commit**
  - `git add app/Services/ProjectStatusService.php app/Http/Controllers/Api/StatusController.php routes/ tests/Feature/ProjectStatusApiTest.php && git commit -m "feat: add cached live project status and github metadata api"`

---

### Task 3: Live Mini-Lab — URL Shortener, Redirect & Session-Scoped Traffic Monitor

**Files:**
- Create: `database/migrations/2026_11_30_000001_create_short_links_table.php`
- Create: `database/migrations/2026_11_30_000002_create_short_link_clicks_table.php`
- Create: `app/Models/ShortLink.php`, `app/Models/ShortLinkClick.php`
- Create: `app/Rules/SafeExternalUrl.php`
- Create: `app/Services/UserAgentParser.php`
- Create: `app/Http/Controllers/LabController.php`
- Create: `database/seeders/PortfolioDemoSeeder.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/UrlShortenerLabTest.php`

**Interfaces:**
- Produces:
  - `POST /api/lab/shorten` (throttled `15,1`, JSON `{url, alias?}`) -> HTTP 201 `{code, short_url, target_url, click_count}`
  - `GET /s/{code}` (public) -> HTTP 302 redirect to `target_url` + logs `ShortLinkClick` + increments `click_count`
  - `GET /api/lab/stats` -> HTTP 200 `{total_clicks, links: [...], recent_clicks: [...], device_breakdown: {...}}` scoped to `is_seeded = true OR creator_token = session_token`
  - `PortfolioDemoSeeder` seeding 3 sample short links with clicks

- [ ] **Step 1: Create PostgreSQL migrations & Eloquent models**
  - `short_links`: `id`, `code` (string 24, unique), `target_url` (text), `creator_token` (string 64, nullable, index), `is_seeded` (boolean, default false, index), `click_count` (unsignedBigInteger, default 0), `expires_at` (timestamp, nullable), timestamps.
  - `short_link_clicks`: `id`, `short_link_id` (foreignId constrained cascadeOnDelete), `device_type` (string 20), `browser` (string 30), `referrer_host` (string 120, nullable), `clicked_at` (timestamp, index).
  - Run: `php artisan migrate --env=testing`

- [ ] **Step 2: Write the failing tests in `tests/Feature/UrlShortenerLabTest.php`**

```php
public function test_rejects_unsafe_private_and_self_loop_urls(): void
{
    foreach ([
        'javascript:alert(1)',
        'http://127.0.0.1/admin',
        'http://169.254.169.254/latest/meta-data/',
        'http://10.0.0.5/internal',
        config('app.url') . '/s/abc123',
    ] as $badUrl) {
        $this->postJson('/api/lab/shorten', ['url' => $badUrl])
            ->assertStatus(422);
    }
}

public function test_shorten_public_redirect_click_logging_and_session_scoping(): void
{
    $this->seed(\Database\Seeders\PortfolioDemoSeeder::class);

    // Session A creates a link
    $create = $this->postJson('/api/lab/shorten', [
        'url' => 'https://laravel.com/docs',
        'alias' => 'lara-docs',
    ])->assertCreated()
      ->assertJsonPath('code', 'lara-docs');

    // Public visit to /s/lara-docs redirects and logs click
    $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0) AppleWebKit/605.1.15 Safari/604.1'])
        ->get('/s/lara-docs')
        ->assertRedirect('https://laravel.com/docs');

    // Session A sees seeded links + lara-docs with click_count = 1
    $this->getJson('/api/lab/stats')
        ->assertOk()
        ->assertJsonFragment(['code' => 'lara-docs', 'click_count' => 1]);

    // Fresh Session B must NOT see Session A's lara-docs in stats
    $this->flushSession();
    $statsB = $this->getJson('/api/lab/stats')->assertOk()->json('links');
    $this->assertNotContains('lara-docs', array_column($statsB, 'code'));
}
```

- [ ] **Step 3: Run test to verify it fails**
  - Run: `php artisan test --filter=UrlShortenerLabTest`
  - Expected: FAIL (404 routes / missing classes).

- [ ] **Step 4: Implement `SafeExternalUrl`, `UserAgentParser`, `LabController`, and `PortfolioDemoSeeder`**
  - `SafeExternalUrl::validate`: requires `http`/`https` scheme, valid host not equal to `parse_url(config('app.url'), PHP_URL_HOST)`, rejects `localhost` and any resolved IP failing `FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE` (with a safe fallback when DNS is unavailable in offline tests for known non-private domains).
  - `UserAgentParser::parse(?string $ua): array` returns `['device_type' => 'Mobile'|'Tablet'|'Desktop'|'Bot', 'browser' => 'Chrome'|'Safari'|'Firefox'|'Edge'|'Other']`.
  - `LabController`:
    - Uses a per-session `lab_creator_token` (generated via `Str::random(40)` and stored in Laravel session).
    - `shorten`: validates `url` with `SafeExternalUrl`, optional `alias` (`alpha_dash:ascii`, 3–20 chars, unique), generates 6-char random code if omitted, saves with `creator_token` and `expires_at = now()->addDays(7)`.
    - `redirect`: finds non-expired `ShortLink` by `code` (404 otherwise), inserts `ShortLinkClick`, atomically increments `click_count`, returns `redirect()->away($link->target_url, 302)`.
    - `stats`: queries `ShortLink` where `is_seeded = true` OR `creator_token = $token`, returning links, total clicks across visible links, last 15 clicks, and device breakdown.
  - Wire routes in `routes/web.php` (`POST /api/lab/shorten` with `throttle:15,1`, `GET /api/lab/stats`, `GET /s/{code}`).
  - Implement `PortfolioDemoSeeder` with 3 realistic seeded short links and sample clicks.

- [ ] **Step 5: Run test to verify it passes**
  - Run: `php artisan test --filter=UrlShortenerLabTest`
  - Expected: PASS.

- [ ] **Step 6: Commit**
  - `git add database/ app/Models/ShortLink* app/Rules/ app/Services/UserAgentParser.php app/Http/Controllers/LabController.php routes/web.php tests/Feature/UrlShortenerLabTest.php && git commit -m "feat: add session-scoped url shortener mini-lab and traffic monitor"`

---

### Task 4: Tech Radar — File-Based Bilingual Essays & PostgreSQL Reactions

**Files:**
- Create: `database/migrations/2026_11_30_000003_create_radar_reactions_table.php`
- Create: `app/Models/RadarReaction.php`
- Create: `content/radar/01-rabbitmq-vs-overengineering.md`
- Create: `content/radar/02-retrieval-augmented-forecasting-limits.md`
- Create: `content/radar/03-ai-cost-and-privacy-tradeoffs.md`
- Create: `app/Services/TechRadarRepository.php`
- Create: `app/Http/Controllers/RadarController.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/TechRadarTest.php`

**Interfaces:**
- Consumes: `SetLocale` middleware from Task 1.
- Produces:
  - `TechRadarRepository::all(string $locale, ?string $tag = null, ?string $search = null): array`
  - `TechRadarRepository::findBySlug(string $slug, string $locale): ?array`
  - `GET /radar/{slug}` — renders bilingual essay view (404 if unknown slug)
  - `POST /api/radar/{slug}/react` (throttled `20,1`) -> HTTP 200 `{slug, insightful_count, reacted: true}`

- [ ] **Step 1: Create PostgreSQL migration & `RadarReaction` model**
  - `radar_reactions`: `slug` (string 120, primary), `insightful_count` (unsignedBigInteger, default 0), timestamps.
  - Run: `php artisan migrate --env=testing`

- [ ] **Step 2: Write the failing tests in `tests/Feature/TechRadarTest.php`**

```php
public function test_repository_loads_bilingual_essays_and_filters_by_tag_and_search(): void
{
    $repo = app(\App\Services\TechRadarRepository::class);
    $allId = $repo->all('id');
    $allEn = $repo->all('en');

    $this->assertCount(3, $allId);
    $this->assertCount(3, $allEn);
    $this->assertNotSame($allId[0]['title'], $allEn[0]['title']);

    $filtered = $repo->all('id', tag: 'architecture');
    $this->assertNotEmpty($filtered);
    foreach ($filtered as $post) {
        $this->assertContains('architecture', $post['tags']);
    }
}

public function test_reaction_endpoint_increments_once_per_session_and_rejects_unknown_slug(): void
{
    $this->postJson('/api/radar/does-not-exist/react')->assertNotFound();

    $this->postJson('/api/radar/rabbitmq-vs-overengineering/react')
        ->assertOk()
        ->assertJsonPath('insightful_count', 1)
        ->assertJsonPath('reacted', true);

    // Duplicate click in same session does not increment again
    $this->postJson('/api/radar/rabbitmq-vs-overengineering/react')
        ->assertOk()
        ->assertJsonPath('insightful_count', 1)
        ->assertJsonPath('reacted', true);
}
```

- [ ] **Step 3: Run test to verify it fails**
  - Run: `php artisan test --filter=TechRadarTest`
  - Expected: FAIL (missing repository/routes).

- [ ] **Step 4: Author 3 bilingual draft essays and implement `TechRadarRepository` & `RadarController`**
  - Each file in `content/radar/*.md` uses JSON or YAML frontmatter (`slug`, `date`, `reading_minutes`, `tags`, `title_id`, `title_en`, `summary_id`, `summary_en`, `takeaway_id`, `takeaway_en`) and body split by `<!-- lang:id -->` and `<!-- lang:en -->`, rendered cleanly to HTML via Laravel's built-in `Str::markdown($md, ['html_input' => 'strip', 'allow_unsafe_links' => false])`.
  - `TechRadarRepository` loads files, merges `RadarReaction` counts in a single DB query, and supports case-insensitive `search` (title + summary + tags) and exact `tag` filtering.
  - `RadarController::react` verifies slug exists in `TechRadarRepository`, checks `session('radar_reacted', [])`, atomically upserts/increments `RadarReaction` if not yet reacted in session, records slug in session, and returns JSON.
  - Wire `GET /radar/{slug}` and `POST /api/radar/{slug}/react` (`throttle:20,1`) in `routes/web.php`.

- [ ] **Step 5: Run test to verify it passes**
  - Run: `php artisan test --filter=TechRadarTest`
  - Expected: PASS.

- [ ] **Step 6: Commit**
  - `git add database/migrations/*radar* app/Models/RadarReaction.php content/radar/ app/Services/TechRadarRepository.php app/Http/Controllers/RadarController.php routes/web.php tests/Feature/TechRadarTest.php && git commit -m "feat: add file-based bilingual tech radar with postgres reactions"`

---

### Task 5: Editorial Anti-Slop Portfolio UI (Blade + Tailwind + Alpine.js) & CV/Locale Flows

**Files:**
- Create: `app/Http/Controllers/PortfolioController.php`
- Create: `public/cv/.gitkeep`
- Modify: `resources/css/app.css`, `resources/js/app.js`, `routes/web.php`
- Create: `resources/views/layouts/app.blade.php`
- Create: `resources/views/portfolio/index.blade.php`
- Create: `resources/views/portfolio/partials/hero.blade.php`
- Create: `resources/views/portfolio/partials/projects.blade.php`
- Create: `resources/views/portfolio/partials/mini-lab.blade.php`
- Create: `resources/views/portfolio/partials/tech-radar.blade.php`
- Create: `resources/views/radar/show.blade.php`
- Test: `tests/Feature/PortfolioPageTest.php`

**Interfaces:**
- Consumes:
  - `config('portfolio.*')` and `lang/{id,en}/portfolio.php` (Task 1)
  - `GET /api/status` (Task 2)
  - `POST /api/lab/shorten`, `GET /api/lab/stats`, `GET /s/{code}` (Task 3)
  - `TechRadarRepository`, `GET /radar/{slug}`, `POST /api/radar/{slug}/react` (Task 4)
- Produces:
  - `GET /` — renders full portfolio page
  - `POST /locale/{locale}` — sets validated locale (`id`|`en`, fallback `id`) and redirects back
  - `GET /cv/download` — streams `public/cv/cv.pdf` if present, or returns 404 with friendly message

- [ ] **Step 1: Write the failing tests in `tests/Feature/PortfolioPageTest.php`**

```php
public function test_homepage_renders_all_sections_and_switches_locale_safely(): void
{
    $this->get('/')
        ->assertOk()
        ->assertSee('Tech Radar')
        ->assertSee('/api/status')
        ->assertSee('/api/lab/stats');

    $this->post('/locale/en')->assertRedirect();
    $this->assertSame('en', session('locale'));

    // Unsupported locale falls back safely to id
    $this->post('/locale/fr')->assertRedirect();
    $this->assertSame('id', session('locale'));
}

public function test_cv_download_handles_missing_pdf_gracefully_and_radar_article_renders(): void
{
    $this->get('/cv/download')->assertNotFound();

    $this->get('/radar/rabbitmq-vs-overengineering')
        ->assertOk()
        ->assertSee('RabbitMQ');
}
```

- [ ] **Step 2: Run test to verify it fails**
  - Run: `php artisan test --filter=PortfolioPageTest`
  - Expected: FAIL (missing controller/views).

- [ ] **Step 3: Implement `PortfolioController` and editorial Blade + Alpine.js views**
  - `PortfolioController`:
    - `index`: passes `profile`, `projects`, `cvAvailable` (`File::exists(config('portfolio.profile.cv_path'))`), `radarPosts` from `TechRadarRepository::all(app()->getLocale())`, `reactedSlugs` from session, and `locale`.
    - `switchLocale(string $locale)`: validates against `['id', 'en']`, defaults to `'id'`, stores in session, redirects back.
    - `downloadCv()`: returns `response()->download($path)` if exists, else `abort(404)`.
  - Design system in `resources/css/app.css` & `layouts/app.blade.php` (following installed `taste-skill` and `anti-slop` guidelines):
    - Crisp **Pixel / Retro-Pixel** light-or-paper-cartridge palette (warm pixel paper `#F6F4EA`, deep pixel ink `#16161A`, muted slate `#52525B`, disciplined retro accents like cartridge teal `#0D9488` and amber `#D97706`, hard 2px pixel borders `#16161A` with crisp offset pixel drop-shadows `4px 4px 0 #16161A`), pixel display font (e.g., `Silkscreen` or `Press Start 2P` / `Pixelify Sans`) for headers/badges paired with highly legible body & monospace fonts (`Plus Jakarta Sans` / `JetBrains Mono`) so HR reads effortlessly.
    - Custom crisp inline SVG pixel icons/sprites (status LEDs, heart/spark reaction, terminal/link icons) — zero generic stock emojis or neon AI-slop gradients.
  - Alpine.js interactivity (`resources/js/app.js` + partials):
    - Global `readerMode` (`hr` | `tech`) persisted in `localStorage`, toggling project cards smoothly between HR impact summary and technical architecture notes.
    - `projects.blade.php`: fetches `/api/status` on `x-init` asynchronously and updates live status badges (`Online`, `Unavailable`, `Unconfigured`) + GitHub stars/language.
    - `mini-lab.blade.php`: submits URL to `POST /api/lab/shorten` with inline validation errors, displays copyable short URL, and polls `GET /api/lab/stats` every 5 seconds (pausing when `document.hidden` is true) + manual refresh button.
    - `tech-radar.blade.php`: instant client-side search & tag filtering over rendered posts, link to `/radar/{slug}`, and Alpine `fetch` to `POST /api/radar/{slug}/react` updating count optimistically/from response.
  - Build frontend assets: `npm run build`.

- [ ] **Step 4: Run full test suite to verify everything passes**
  - Run: `php artisan test`
  - Expected: All tests in `PortfolioConfigAndLocaleTest`, `ProjectStatusApiTest`, `UrlShortenerLabTest`, `TechRadarTest`, and `PortfolioPageTest` PASS.

- [ ] **Step 5: Commit**
  - `git add app/Http/Controllers/PortfolioController.php public/cv/.gitkeep resources/ routes/web.php tests/Feature/PortfolioPageTest.php && git commit -m "feat: add editorial bilingual blade ui with alpine interactivity"`
