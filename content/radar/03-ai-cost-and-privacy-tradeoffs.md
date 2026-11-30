---json
{
  "slug": "ai-cost-and-privacy-tradeoffs",
  "date": "2026-11-27",
  "reading_minutes": 2,
  "tags": ["ai-issues", "privacy", "product"],
  "title_id": "Pertimbangan biaya dan privasi di balik tren pasang AI di aplikasi web",
  "title_en": "Cost and privacy trade-offs when adding AI chatbots to web apps",
  "summary_id": "Tidak semua fitur interaktif perlu memakai LLM. Untuk cek data yang sifatnya pasti, logika biasa sering lebih hemat dan bisa diandalkan.",
  "summary_en": "Not every interactive feature needs an LLM API. For factual checks, deterministic backend logic is often cheaper and more predictable.",
  "takeaway_id": "Cek dulu apakah masalahnya memang butuh model bahasa, atau cukup diselesaikan lewat query dan logika backend biasa.",
  "takeaway_en": "Check first whether the task actually requires a language model, or if standard backend queries can handle it cleanly."
}
---
<!-- lang:id -->
Banyak situs dan aplikasi internal sekarang langsung ditempeli chatbot AI, termasuk halaman portofolio. Sebelum ikut memakai API LLM, ada tiga hal praktis yang perlu dihitung:

1. Kuota dan tagihan API: kalau API key kehabisan limit saat trafik naik, fitur utama bisa mati mendadak pas sedang dipakai orang penting seperti recruiter.
2. Privasi data: mengirim data internal ke penyedia LLM luar tanpa aturan retensi yang jelas berisiko membocorkan informasi sensitif.
3. Konsistensi jawaban: untuk hal yang sifatnya pasti seperti status server online atau jumlah klik link, pengguna butuh angka yang akurat dari database, bukan teks yang ditebak model bahasa.

Di portofolio ini, aku memilih fitur yang hasilnya bisa diverifikasi langsung: cek status live lewat HTTP, URL shortener dengan PostgreSQL, dan catatan analisa singkat.

<!-- lang:en -->
Many websites and internal tools now bolt on an AI chatbot by default, including personal portfolios. Before wiring up an external LLM API, three practical issues are worth checking:

1. API quotas and cost: if rate limits run out during a traffic spike, the main interactive feature breaks right when a recruiter tries to use it.
2. Data privacy: sending internal operational data to third-party inference APIs without clear retention rules creates avoidable compliance risk.
3. Answer consistency: for factual checks like server uptime or link click counts, visitors want exact numbers from the database, not generated guesses from a language model.

For this portfolio, I went with features whose output can be verified directly: live HTTP status checks, a working PostgreSQL URL shortener, and short written notes.
