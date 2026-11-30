---json
{
  "slug": "ai-cost-and-privacy-tradeoffs",
  "date": "2026-11-27",
  "reading_minutes": 2,
  "tags": ["ai-issues", "privacy", "product"],
  "title_id": "Isu Biaya & Privasi di Balik Tren Integrasi AI pada Aplikasi Web",
  "title_en": "Cost & Privacy Trade-Offs Behind the Rush to Add AI to Every Web App",
  "summary_id": "Tidak semua fitur interaktif perlu ditempeli chatbot LLM. Analisa kapan fitur deterministik lebih unggul dari sisi biaya, keandalan, dan privasi.",
  "summary_en": "Not every interactive feature needs an LLM wrapper. Examining when deterministic features beat AI on cost, reliability, and data privacy.",
  "takeaway_id": "Sebelum memakai API LLM, tanyakan dulu: apakah masalah ini bisa diselesaikan lebih cepat, lebih murah, dan lebih terprediksi dengan logika deterministik?",
  "takeaway_en": "Before calling an LLM API, ask first: can this problem be solved faster, cheaper, and more predictably with deterministic engineering?"
}
---
<!-- lang:id -->
Tren terbaru di industri teknologi membuat banyak produk buru-buru menambahkan fitur chatbot AI—termasuk di situs portofolio atau tools internal kecil. Padahal ada tiga risiko nyata yang sering terlewat:

1. **Ketergantungan kuota & biaya tak terduga:** Saat trafik naik atau API key habis kuota, fitur utama langsung rusak tepat ketika pengguna penting (seperti recruiter) sedang mencobanya.
2. **Privasi data:** Mengirim data operasional sensitif ke penyedia pihak ketiga tanpa kebijakan retensi yang jelas bisa memicu masalah kepatuhan.
3. **Output non-deterministik:** Untuk informasi faktual (seperti status deployment atau metrik trafik), pengguna butuh kepastian data—bukan jawaban generatif yang bisa berhalusinasi.

Karena itu, di portofolio ini aku memilih pendekatan **fungsional deterministik** (live status check, URL shortener, dan analisa tertulis) dibanding sekadar menempelkan chatbot.

<!-- lang:en -->
Current industry hype pushes teams to bolt an AI chatbot onto almost every web app—from internal tools to personal portfolios. Yet three practical trade-offs are frequently overlooked:

1. **Quota fragility & unpredictable cost:** If an API key hits rate limits or runs out of credits, the centerpiece feature breaks right when an important visitor tries it.
2. **Data privacy:** Sending internal operational data to third-party inference endpoints without strict retention policies introduces real governance risk.
3. **Non-deterministic answers:** For factual verification (like uptime status or traffic telemetry), users want verifiable truth—not probabilistic prose.

That is why this portfolio intentionally relies on **deterministic, verifiable functionality** (live health checks, working URL telemetry, and concise written analyses) rather than a fragile chatbot widget.
