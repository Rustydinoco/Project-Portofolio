# Design Document: Functional Internship Portfolio (Live Mini-Lab & Tech Radar)

**Date:** 2026-11-30  
**Status:** Approved (Ready for Implementation Planning)

---

## 1. Intent & Why

The applicant is applying for a **general internship program** (open to all majors, active semester 6+ or fresh graduate) where no specific job title is listed, but the qualifications strongly signal what recruiters are screening for:
1. **Analytical & critical thinking** (*senang melakukan analisa dan berpikir kritis*)
2. **Tech-savvy & up-to-date on current tech issues** (*selalu update dengan issue-issue teknologi terbaru*)
3. **Strong communication & interpersonal skills** (*komunikasi yang baik*)
4. **Teamwork & high motivation to learn**
5. **CV + Portfolio strongly preferred**

Instead of a static landing page that merely *claims* these traits, this web portfolio is designed as a **working functional application** that proves them directly:
- Recruiters (both non-technical HR and technical reviewers) can **test a live working feature** built by the applicant.
- They can **switch reading depth** between HR/business impact and technical architecture, demonstrating communication skill.
- They can **read critical, structured analyses** of current tech issues, demonstrating analytical thinking and tech awareness.
- They can see **live status verification** of the applicant's real deployed projects.

---

## 2. Goals, Non-Goals, and Anti-Goals

### Goals
- **Prove hands-on engineering** with a working **Live URL Shortener & Traffic Monitor** mini-lab inside the portfolio (bringing the applicant's GitHub URL Shortener lab to life for non-coders).
- **Showcase 3 real projects with live verification**:
  1. Open-source UKM Landing Page & Back Office (deployed on Azure, Nginx, SSH/SSL)
  2. ML Stock Predictor using XGBoost + Retrieval-Augmented Forecasting (deployed on Streamlit)
  3. URL Shortener Lab using RabbitMQ for traffic monitoring (GitHub repository)
- **Bridge HR and Technical audiences** via an instant **Reader Mode toggle** (`Ringkas / HR` vs `Teknis`) on project case studies.
- **Demonstrate critical thinking & tech awareness** via a functional **Tech Radar** section (searchable, filterable by topic, with database-backed "Insightful" reactions).
- **Support Bilingual (Indonesian / English)** switching across all UI text, project case studies, and Tech Radar articles.
- **Provide frictionless hiring actions**: direct CV PDF download and clear contact links.

### Non-Goals
- Not a public SaaS URL shortener (no user accounts, authentication, custom domains, or billing).
- Not a full CMS/admin panel for writing Tech Radar articles (articles live as version-controlled files in the repository).
- Not an AI chatbot (explicitly excluded to eliminate API quota exhaustion or hallucination risks during recruiter review).
- Not running a separate RabbitMQ broker inside the portfolio app (the live mini-lab demonstrates real-time traffic tracking cleanly via Laravel + database, while the case study explains and links the full RabbitMQ architecture on GitHub).

### Anti-Goals (Failure Modes to Avoid)
- **Generic "AI-slop" UI**: No cliché neon dark-mode gradients, generic SaaS hero templates, or empty buzzword cards. Visual craft must follow an intentional, high-craft **Pixel / Retro-Pixel** concept (crisp pixel geometry, pixel accents/badges, high-contrast legibility, disciplined whitespace) guided by `taste-skill` and `anti-slop`.
- **Slow or broken page loads from external services**: External checks (UKM site, Streamlit cold starts, GitHub API) must **never** block initial page render. All live status checks must be asynchronous and cached with short timeouts.
- **Jargon overload for HR**: First impression must be immediately clear to a non-technical recruiter within 60 seconds.
- **Unfamiliar tech stack**: Must not use a stack the applicant cannot confidently explain in an interview.

---

## 3. Constraints

- **Framework & Frontend (User's Decision):** **Laravel + Blade + Tailwind CSS + Alpine.js** (familiar stack enabling confident interview walkthroughs).
- **Language Support (User's Decision):** **Bilingual (ID / EN)**.
- **Content Configuration (User's Decision):** Config- and file-driven placeholder structure first (`config/portfolio.php`, `content/radar/`, `public/cv/`) so the applicant can plug in real URLs, copy, and CV PDF anytime without editing Blade views.
- **UI/Design Craft (User's Request):** **Pixel concept** landing page & portfolio UI with `taste-skill` and `anti-slop` discipline (crisp pixel aesthetic that stays clean, legible, and recruiter-friendly).
- **Deployment & Cost:** Must run cleanly on standard PHP 8.2+ hosting or a single VPS/Azure VM with Nginx (matching the applicant's existing deployment experience), without paid third-party APIs.

---

## 4. Approaches Considered

| Approach | Summary | Trade-offs | Decision |
|---|---|---|---|
| **1. Portfolio + Live Mini-Lab & Tech Radar** | Live URL shortener & traffic monitor inside the site, live deployment/GitHub status checks, HR/Tech reader toggle, searchable/filterable Tech Radar with DB reactions. | Needs a lightweight DB and 2–3 short authored tech analyses. Zero AI API quota risk; directly proves every qualification. | **Selected** |
| **2. Portfolio + AI Recruiter Assistant** | RAG Q&A chatbot over CV & projects + live status checks. | Requires LLM API keys & rate limiting; risks quota exhaustion or off-script answers during HR review. | Rejected |
| **3. Recruiter Interactive Matcher** | Qualification-to-project matcher + custom CV generator + webhook contact form. | Thinner backend/systems proof; higher risk of feeling gimmicky. | Rejected |

---

## 5. Functional Design

### 5.1 Global Controls
- **Language Switcher (`ID` / `EN`):** Persisted in session/cookie (or route/query), powered by Laravel localization (`lang/id`, `lang/en`) plus bilingual content structures for projects and Tech Radar posts.
- **Reader Mode Toggle (`Ringkas / HR` vs `Teknis`):** Client-side instant switch (persisted in `localStorage`) that toggles project case studies between:
  - *HR / Ringkas:* Problem context, applicant's role, teamwork/impact, and clear outcomes in plain language.
  - *Teknis:* Architecture, stack decisions (Azure/Nginx/SSL, XGBoost + RAF, RabbitMQ), and trade-offs.

### 5.2 Section 1: Hero & Profile
- Concise positioning headline and short bio (bilingual).
- Primary actions: **Download CV (PDF)**, jump to **Live Mini-Lab**, and direct links (GitHub, LinkedIn, Email).

### 5.3 Section 2: Project Showcase + Live Status
Displays the 3 real projects with HR/Tech toggleable narratives, live links, and automated status indicators:
1. **UKM Open-Source Web & Back Office** — Live deployment URL + cached HTTP health badge (`Online` / `Checking` / `Unavailable`).
2. **ML Stock Predictor (XGBoost + Retrieval-Augmented Forecasting)** — Streamlit live URL (with link/optional preview) + cached HTTP health badge.
3. **URL Shortener Lab (RabbitMQ)** — GitHub repo link + cached GitHub metadata (primary language, stars, last updated) + button to try the live mini-lab below.

**Live Status Endpoint (`GET /api/status`):**
- Fetches external status asynchronously after initial page load.
- Uses short HTTP timeouts (e.g., 3s) and Laravel Cache (5–10 min TTL) so external downtime or Streamlit cold starts never degrade portfolio speed.
- Project URLs, GitHub repo slug, profile links, and bilingual project narratives are driven by `config/portfolio.php` (reading URLs from `.env` with clean placeholder defaults). When a URL or CV PDF is not yet configured, the UI renders a graceful fallback state (e.g., `Unconfigured` / `Demo Mode` badge or disabled CV button) instead of failing.

### 5.4 Section 3: Live Mini-Lab — URL Shortener & Traffic Monitor
- **Shorten Form (`POST /api/lab/shorten`):**
  - Accepts a valid `http://` or `https://` URL (rejects `javascript:`, malformed URLs, private/localhost targets, and self-referential loops).
  - Generates a unique short code (or validates an optional short alias) and stores it in the database with an `is_seeded` flag and an anonymous `creator_token` / session identifier.
  - Rate-limited via Laravel throttle middleware to prevent spam/abuse.
- **Redirect & Tracking (`GET /s/{code}`):**
  - Publicly accessible so a recruiter can open a generated link in another tab or on their phone and watch the monitor update.
  - Looks up the short code; returns 404 if not found or expired.
  - Logs a visit record (`short_link_id`, timestamp, parsed browser/device category from User-Agent, referrer host — no raw PII stored) and increments click count.
  - Issues HTTP `302 Found` redirect to the target URL.
- **Live Traffic Monitor (`GET /api/lab/stats`):**
  - **Session-Scoped Visibility (Design Call):** Displays **seeded example links + links created by the current visitor's own session** (never other random visitors' links). This prevents spam, phishing, or inappropriate URLs submitted by outsiders from ever appearing on the homepage when a recruiter opens the portfolio.
  - Shows total clicks, recent click feed (timestamp, short code, device/browser), and simple traffic breakdown.
  - Updates automatically via lightweight Alpine.js polling (e.g., every 4–5 seconds while the section is active, plus a manual refresh button).

### 5.5 Section 4: Tech Radar (Analisa Isu Teknologi)
- Houses 2–3 curated, concise critical-thinking essays on current technology issues (bilingual ID/EN).
- Stored as structured files (e.g., Markdown with frontmatter or structured PHP/Markdown files in `content/radar/`) so the applicant can add/edit posts via Git without maintaining an admin panel.
- **Interactive Features:**
  - Instant search (title/summary/tags) and topic tag filtering.
  - Reading modal or dedicated article view (`/radar/{slug}`).
  - Database-backed **"Insightful" reaction counter** (`POST /api/radar/{slug}/react`), throttled per session/IP to prevent spam while requiring zero login.

---

## 6. Technical Decisions

### Confirmed by User
- **Backend & Frontend Stack:** Laravel + Blade + Tailwind CSS + Alpine.js.
- **Database:** **PostgreSQL** (using standard Laravel migrations and `pgsql` driver).
- **Bilingual Support:** Full Indonesian (`id`) and English (`en`) switching.
- **Content Configuration:** Config- and file-driven placeholder structure first (`config/portfolio.php`, `content/radar/`, `public/cv/`) so the applicant can plug in real URLs, copy, and CV PDF without editing Blade templates.

### Our Calls (Settled for Consistency; Easy to Change)
- **Mini-Lab Visibility:** Traffic Monitor is scoped to `seeded example links + current visitor's own session links` (`is_seeded` + `creator_token`/`session_id`) while `/s/{code}` redirects publicly, protecting the homepage from untrusted external URLs.
- **Content Storage for Tech Radar:** File-based Markdown/structured files in `content/radar/` (no admin auth/CRUD needed).
- **Seeded Demo Data & Fallbacks:** Database seeder provides 2–3 realistic sample short links with traffic logs, 2–3 draft Tech Radar posts, and graceful UI fallbacks whenever external URLs or CV PDF are still placeholders.

### Left to the Builder
- Exact Blade view/component hierarchy and controller organization.
- Visual design system (typography pairing, spacing, color palette, responsive layout) adhering to anti-slop, high-craft editorial standards.
- Exact throttle limits, cache TTLs, and demo link expiration policy.
- Automated feature/unit test structure (PHPUnit / Pest).
