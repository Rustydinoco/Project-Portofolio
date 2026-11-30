---json
{
  "slug": "rabbitmq-vs-overengineering",
  "date": "2026-11-18",
  "reading_minutes": 2,
  "tags": ["architecture", "backend", "trade-offs"],
  "title_id": "Kapan Message Queue (RabbitMQ) Benar-Benar Dibutuhkan vs Over-Engineering?",
  "title_en": "When Do You Actually Need a Message Queue (RabbitMQ) vs Over-Engineering?",
  "summary_id": "Pelajaran dari membangun lab URL Shortener: memisahkan trafik redirect dan logging itu bagus, tapi tidak semua aplikasi skala kecil butuh broker terpisah.",
  "summary_en": "Lessons from building a URL Shortener lab: decoupling redirects from telemetry is great, but not every small-scale app warrants running a dedicated broker.",
  "takeaway_id": "Pakai message queue saat bottleneck utamanya adalah lonjakan write/latency atau retry antar-service—bukan sekadar agar diagram arsitektur terlihat canggih.",
  "takeaway_en": "Adopt a message queue when write bursts, tail latency, or cross-service retries are real bottlenecks—not just to make an architecture diagram look impressive."
}
---
<!-- lang:id -->
Saat membangun lab **URL Shortener**, alasan utama memakai **RabbitMQ** adalah satu: jalur `GET /s/{code}` harus secepat mungkin, sementara pencatatan analitik trafik (device, referrer, agregasi) boleh tertunda beberapa ratus milidetik tanpa mengganggu pengguna.

### Kapan RabbitMQ Sangat Masuk Akal
- **Lonjakan trafik tajam (bursty traffic):** Worker bisa mengonsumsi antrean sesuai kapasitas database tanpa bikin HTTP server ikut tumbang.
- **Proses berat atau butuh retry:** Seperti webhook, pengiriman email massal, atau sinkronisasi ke layanan eksternal yang kadang gagal.

### Kapan Justru Jadi Over-Engineering
Untuk skala demo portofolio atau aplikasi internal UKM dengan trafik harian ratusan request, menjalankan broker terpisah menambah beban operasional: monitoring antrean, konfigurasi *dead-letter queue*, hingga biaya server tambahan.

Itulah sebabnya di halaman portofolio ini aku sengaja membuat **Mini-Lab versi ringan dengan Laravel + PostgreSQL**, sambil tetap mendokumentasikan versi **Python + RabbitMQ** di GitHub. Arsitektur yang baik bukan yang paling kompleks, melainkan yang paling pas dengan skala masalahnya.

<!-- lang:en -->
When building my **URL Shortener** lab, the primary reason for introducing **RabbitMQ** was simple: `GET /s/{code}` needs minimal latency, whereas traffic analytics (device parsing, referrer logging, aggregation) can safely happen asynchronously a few hundred milliseconds later.

### When RabbitMQ Pays Off
- **Bursty traffic spikes:** Background workers drain queues at a pace the database can handle without taking down the HTTP layer.
- **Slow or retry-prone side effects:** Webhooks, bulk notifications, or syncing with flaky third-party APIs.

### When It Becomes Over-Engineering
For a portfolio demo or a student-org app serving a few hundred requests a day, running a separate broker adds real operational tax: queue monitoring, dead-letter handling, and extra infrastructure cost.

That is why this portfolio intentionally runs a **simplified Laravel + PostgreSQL Mini-Lab**, while keeping the full **Python + RabbitMQ** architecture documented on GitHub. Good engineering is choosing the simplest architecture that solves the actual bottleneck.
