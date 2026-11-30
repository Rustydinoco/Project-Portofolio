---json
{
  "slug": "retrieval-augmented-forecasting-limits",
  "date": "2026-11-22",
  "reading_minutes": 2,
  "tags": ["machine-learning", "analytics", "finance"],
  "title_id": "Peluang dan batasan Retrieval-Augmented Forecasting untuk prediksi saham",
  "title_en": "Where Retrieval-Augmented Forecasting with XGBoost helps and where it breaks",
  "summary_id": "Menggabungkan XGBoost dengan pencarian pola historis memberi konteks tambahan pada model, tapi kondisi pasar tetap bisa berubah tiba-tiba.",
  "summary_en": "Combining XGBoost with historical pattern retrieval adds useful context to predictions, though market conditions still shift unexpectedly.",
  "takeaway_id": "Model prediksi saham sebaiknya dipakai sebagai pembanding skenario dan bahan analisa, dengan filter waktu yang ketat saat backtesting.",
  "takeaway_en": "Stock forecasting models work best as scenario analysis tools, provided backtesting strictly avoids future data leakage."
}
---
<!-- lang:id -->
Di project Stock Predictor yang ku-deploy ke Streamlit, aku mencoba menggabungkan XGBoost dengan Retrieval-Augmented Forecasting (RAF). Alih-alih cuma mengandalkan indikator beberapa hari terakhir, sistem mencari potongan periode historis yang polanya mirip lalu memasukkannya sebagai fitur tambahan sebelum model memprediksi.

### Yang membantu dari pendekatan ini
Model punya pembanding dari kondisi volatilitas serupa yang pernah terjadi sebelumnya. Dibanding model deep learning yang sulit dibaca alasannya, kita bisa menelusuri periode historis mana yang ikut memengaruhi hasil prediksi.

### Batasan yang perlu dijaga
Pola masa lalu bisa langsung meleset ketika kondisi makro berubah mendadak, misalnya karena perubahan suku bunga, krisis, atau regulasi baru. Di luar itu, proses retrieval saat backtesting wajib hanya mengambil data sebelum tanggal prediksi agar skor evaluasinya tidak terlihat bagus karena bocoran data masa depan.

<!-- lang:en -->
In the Stock Predictor app deployed on Streamlit, I paired XGBoost with Retrieval-Augmented Forecasting (RAF). Instead of looking only at recent rolling indicators, the pipeline searches for similar historical price windows and feeds them into XGBoost as extra context before making a prediction.

### What this setup helps with
The model gets reference points from earlier periods with matching volatility. Compared to opaque neural networks, you can actually inspect which past dates were retrieved for a given forecast.

### Limits to watch out for
Past market patterns break down when macro conditions shift suddenly, such as rate changes, crises, or policy announcements. During backtesting, the retrieval step also has to filter strictly for dates before the forecast point, otherwise validation metrics look inflated due to data leakage.
