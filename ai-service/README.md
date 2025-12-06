# Pulihkan AI Service - FastAPI

AI service untuk analisis emosi, sentimen, dan klasifikasi stress menggunakan Hugging Face Transformers.

## 🚀 Setup

### 1. Create Virtual Environment

```bash
python -m venv venv
```

### 2. Activate Virtual Environment

**Windows:**
```bash
venv\Scripts\activate
```

**Linux/Mac:**
```bash
source venv/bin/activate
```

### 3. Install Dependencies

```bash
pip install -r requirements.txt
```

### 4. Environment Configuration

```bash
copy .env.example .env
```

### 5. Run Service

```bash
uvicorn main:app --reload --port 8001
```

Service akan berjalan di `http://localhost:8001`

## 📡 API Endpoints

### Health Check

```
GET /
GET /health
```

### Analyze Journal

```
POST /analyze
```

**Request Body:**
```json
{
  "text": "Hari ini sangat melelahkan. Banyak tugas deadline dan aku merasa kewalahan...",
  "mood_rating": 2,
  "sleep_hours": 5.5,
  "task_count": 8
}
```

**Response:**
```json
{
  "burnout_score": 68,
  "stress_level": "high",
  "dominant_emotion": "sadness",
  "emotion_scores": {
    "sadness": 0.856,
    "anger": 0.089,
    "fear": 0.034,
    "joy": 0.012,
    "neutral": 0.009
  },
  "sentiment_score": -0.8,
  "sentiment_label": "negative",
  "summary": "Berdasarkan analisis jurnalmu, kamu mengalami tingkat burnout yang cukup tinggi..."
}
```

## 🤖 AI Models

**Emotion Detection:**
- Model: `j-hartmann/emotion-english-distilroberta-base`
- Emotions: anger, disgust, fear, joy, neutral, sadness, surprise

**Sentiment Analysis:**
- Model: `cardiffnlp/twitter-roberta-base-sentiment-latest`
- Labels: negative, neutral, positive

## 🔢 Burnout Score Calculation

Skor burnout (0-100) dihitung berdasarkan:

1. **Mood Rating** (10-50 points)
   - Rating 1 (very bad) → +50 points
   - Rating 5 (very good) → +10 points

2. **Sleep Hours** (0-25 points)
   - < 5 hours → +25 points
   - 5-6 hours → +15 points
   - 6-7 hours → +5 points
   - > 9 hours → +5 points

3. **Task Count** (0-20 points)
   - > 10 tasks → +20 points
   - 7-10 tasks → +15 points
   - 5-7 tasks → +10 points
   - 3-5 tasks → +5 points

4. **Sentiment** (0-20 points)
   - Negative sentiment → higher points
   - Positive sentiment → lower points

5. **Dominant Emotion** (0-15 points)
   - High stress emotions (anger, fear, sadness) → +15 points
   - Neutral → +5 points
   - Joy/surprise → +0 points

## 📊 Stress Levels

- **Low** (0-29): Kondisi baik
- **Moderate** (30-49): Waspada
- **High** (50-69): Tinggi, perlu perhatian
- **Severe** (70-100): Kritis, butuh intervensi

## 🧪 Testing

### Test with curl

```bash
curl -X POST "http://localhost:8001/analyze" \
  -H "Content-Type: application/json" \
  -d "{\"text\": \"I feel overwhelmed with all the deadlines\", \"mood_rating\": 2, \"sleep_hours\": 5, \"task_count\": 10}"
```

### Test with Python

```python
import requests

response = requests.post(
    "http://localhost:8001/analyze",
    json={
        "text": "Hari ini sangat melelahkan...",
        "mood_rating": 2,
        "sleep_hours": 5.5,
        "task_count": 8
    }
)

print(response.json())
```

## 📦 Dependencies

- **FastAPI** - Modern web framework
- **Uvicorn** - ASGI server
- **Transformers** - Hugging Face models
- **PyTorch** - ML framework
- **Pydantic** - Data validation

## ⚡ Performance

First request mungkin lambat karena model loading. Request berikutnya akan lebih cepat.

Untuk production, pertimbangkan:
- GPU acceleration
- Model caching
- Load balancing
- Containerization (Docker)

## 📄 License

MIT
