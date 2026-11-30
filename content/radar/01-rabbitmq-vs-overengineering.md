---json
{
  "slug": "rabbitmq-vs-overengineering",
  "date": "2026-11-18",
  "reading_minutes": 2,
  "tags": ["architecture", "backend", "trade-offs"],
  "title_id": "Kapan message queue seperti RabbitMQ benar-benar dipakai dan kapan terasa berlebihan?",
  "title_en": "When is a message queue like RabbitMQ worth running, and when is it too much?",
  "summary_id": "Catatan dari lab URL Shortener: memisahkan proses redirect dan pencatatan trafik membantu performa, tapi aplikasi kecil sering kali cukup dengan database biasa.",
  "summary_en": "Notes from building a URL Shortener lab: separating redirects from click logging helps under load, though small apps rarely need a separate broker.",
  "takeaway_id": "Gunakan message queue kalau lonjakan write atau kebutuhan retry memang jadi kendala di produksi.",
  "takeaway_en": "Add a message queue when write bursts or background retries become an actual bottleneck in production."
}
---
<!-- lang:id -->
Waktu bikin lab URL Shortener dengan Python dan RabbitMQ, tujuanku sederhana: request `GET /s/{code}` harus langsung mengarahkan pengguna tanpa menunggu query pencatatan trafik selesai. Pencatatan device, referrer, dan hitungan klik dilempar ke antrean supaya diproses worker di belakang layar.

### Kapan RabbitMQ masuk akal
RabbitMQ berguna saat trafik datang mendadak dalam jumlah besar. Worker bisa membaca antrean sesuai kapasitas database sehingga server HTTP tidak ikut melambat. Selain itu, antrean membantu pekerjaan lambat yang butuh retry otomatis, misalnya mengirim webhook atau email.

### Kapan malah jadi over-engineering
Untuk demo portofolio atau aplikasi internal UKM dengan ratusan kunjungan per hari, menjalankan broker terpisah menambah pekerjaan operasional: memantau antrean, mengatur dead-letter queue, dan merawat satu service tambahan di server.

Karena itu, Mini-Lab di halaman ini memakai versi lebih sederhana dengan Laravel dan PostgreSQL, sedangkan versi Python + RabbitMQ tetap kusimpan di GitHub.

<!-- lang:en -->
When I built the URL Shortener lab with Python and RabbitMQ, the goal was keeping `GET /s/{code}` fast. Users get redirected right away while workers pick up device parsing, referrer logging, and click totals from the queue in the background.

### When RabbitMQ makes sense
A message broker pays off during sudden traffic spikes, since workers drain the queue at a steady pace without overloading the database. It also fits slow tasks that need automatic retries, such as sending webhooks or bulk notifications.

### When it adds unnecessary work
For a portfolio demo or a student org app handling a few hundred visits a day, running a separate broker adds maintenance overhead. You have to monitor queues, configure dead-letter handling, and keep another service alive on the server.

That is why the Mini-Lab on this page uses Laravel and PostgreSQL directly, while the full Python and RabbitMQ version lives in the GitHub repository.
