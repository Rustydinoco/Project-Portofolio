---json
{
  "slug": "retrieval-augmented-forecasting-limits",
  "date": "2026-11-22",
  "reading_minutes": 2,
  "tags": ["machine-learning", "analytics", "finance"],
  "title_id": "Peluang & Batasan Retrieval-Augmented Forecasting untuk Prediksi Saham",
  "title_en": "Opportunities & Limits of Retrieval-Augmented Forecasting in Stock Prediction",
  "summary_id": "Menggabungkan XGBoost dengan retrieval pola historis membantu konteks model, tetapi pasar tetap punya risiko regime shift yang tidak boleh diabaikan.",
  "summary_en": "Pairing XGBoost with historical pattern retrieval enriches model context, yet financial markets still suffer from regime shifts that no model should hide.",
  "takeaway_id": "Model ML finansial seharusnya diposisikan sebagai alat bantu analisa skenario dan probabilitas—bukan mesin peramal pasti.",
  "takeaway_en": "Financial ML models should be framed as structured scenario and probability tools—never as guaranteed prediction machines."
}
---
<!-- lang:id -->
Dalam eksperimen **Stock Predictor** berbasis **XGBoost + Retrieval-Augmented Forecasting (RAF)** yang aku deploy di Streamlit, ide utamanya cukup intuitif: alih-alih hanya melihat indikator beberapa hari terakhir, kita mencari *window* historis yang polanya paling mirip lalu memasukkannya sebagai konteks tambahan bagi XGBoost.

### Keunggulan Pendekatan Ini
- **Konteks yang lebih kaya:** Model tidak "buta" terhadap pola volatilitas serupa yang pernah terjadi di masa lalu.
- **Lebih mudah dijelaskan (explainable):** Dibanding *black-box deep learning*, kita bisa menunjukkan periode historis mana yang ditarik sebagai referensi.

### Batasan Kritis yang Harus Diwaspadai
1. **Regime shift:** Pola masa lalu tidak selalu berlaku saat kondisi makro berubah drastis (suku bunga, krisis, atau regulasi baru).
2. **Data leakage pada backtesting:** Proses retrieval harus ketat hanya mengambil data *sebelum* tanggal prediksi agar skor evaluasi tidak menipu.

Analisa yang jujur soal keterbatasan model sama pentingnya dengan akurasi metriknya.

<!-- lang:en -->
In my **Stock Predictor** project using **XGBoost + Retrieval-Augmented Forecasting (RAF)** deployed on Streamlit, the core intuition is straightforward: instead of relying solely on recent rolling indicators, we retrieve the most analogous historical market windows and feed them as context into XGBoost.

### Why This Approach Helps
- **Richer historical context:** The model gains signal from how similar volatility regimes played out previously.
- **Better explainability:** Compared to opaque deep-learning pipelines, you can inspect exactly which historical windows were retrieved.

### Critical Guardrails
1. **Regime shifts:** Historical analogs break down when macroeconomic fundamentals change abruptly.
2. **Backtesting leakage:** Retrieval must strictly filter out any window occurring on or after the forecast date, otherwise validation metrics look artificially strong.

Being transparent about where a model breaks is just as important as celebrating its accuracy.
