from fastapi import FastAPI, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel, Field
from transformers import pipeline
import os
from dotenv import load_dotenv
from typing import Dict, Any
import logging

# Load environment variables
load_dotenv()

# Configure logging
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

# Initialize FastAPI app
app = FastAPI(
    title="Pulihkan AI Service",
    description="AI service for emotion detection and burnout scoring using Hugging Face",
    version="1.0.0"
)

# CORS configuration
app.add_middleware(
    CORSMiddleware,
    allow_origins=os.getenv("ALLOWED_ORIGINS", "http://localhost:8000").split(","),
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Request/Response Models
class JournalAnalysisRequest(BaseModel):
    text: str = Field(..., min_length=50, description="Journal content text")
    mood_rating: int = Field(..., ge=1, le=5, description="User mood rating (1-5)")
    sleep_hours: float = Field(..., ge=0, le=24, description="Hours of sleep")
    task_count: int = Field(..., ge=0, description="Number of tasks/assignments")


class JournalAnalysisResponse(BaseModel):
    burnout_score: int = Field(..., ge=0, le=100, description="Burnout score (0-100)")
    stress_level: str = Field(..., description="low, moderate, high, severe")
    dominant_emotion: str
    emotion_scores: Dict[str, float]
    sentiment_score: float = Field(..., ge=-1, le=1)
    sentiment_label: str
    summary: str
    movie_recommendations: list = Field(default_factory=list, description="List of movie recommendations")
    music_recommendations: list = Field(default_factory=list, description="List of music recommendations")


# Global variables for AI models
emotion_classifier = None
sentiment_classifier = None
models_loaded = False


def load_ai_models():
    """Load lightweight Hugging Face models"""
    global emotion_classifier, sentiment_classifier, models_loaded
    
    try:
        logger.info("Loading emotion detection model (distilbert-base-uncased-emotion ~260MB)...")
        emotion_classifier = pipeline(
            "text-classification",
            model="bhadresh-savani/distilbert-base-uncased-emotion",
            top_k=None,
            device=-1  # CPU
        )
        
        logger.info("Loading sentiment analysis model (distilbert-sst-2 ~255MB)...")
        sentiment_classifier = pipeline(
            "sentiment-analysis",
            model="distilbert-base-uncased-finetuned-sst-2-english",
            device=-1  # CPU
        )
        
        models_loaded = True
        logger.info("✅ Hugging Face AI models loaded successfully!")
        
    except Exception as e:
        models_loaded = False
        logger.error(f"❌ Error loading AI models: {e}")
        logger.warning("⚠️  Server will continue with fallback analysis")


@app.on_event("startup")
async def startup_event():
    """Load models when app starts"""
    load_ai_models()


@app.get("/")
def read_root():
    """Health check endpoint"""
    return {
        "service": "Pulihkan AI Service",
        "status": "running",
        "version": "1.0.0",
        "ai_models": "Hugging Face Transformers",
        "models_loaded": models_loaded
    }


@app.get("/health")
def health_check():
    """Detailed health check"""
    return {
        "status": "healthy",
        "emotion_model_loaded": emotion_classifier is not None,
        "sentiment_model_loaded": sentiment_classifier is not None,
        "using_ai": models_loaded
    }


def calculate_burnout_score(
    mood_rating: int,
    sleep_hours: float,
    task_count: int,
    sentiment_score: float,
    dominant_emotion: str
) -> tuple[int, str]:
    """Calculate burnout score (0-100) based on multiple factors"""
    score = 0
    
    # Mood factor (lower mood = higher burnout)
    mood_factor = (5 - mood_rating) * 15
    score += mood_factor
    
    # Sleep factor
    if sleep_hours < 5:
        score += 30
    elif sleep_hours < 6:
        score += 20
    elif sleep_hours < 7:
        score += 10
    elif sleep_hours > 9:
        score += 5
    
    # Task load factor
    if task_count > 15:
        score += 30
    elif task_count > 10:
        score += 20
    elif task_count > 5:
        score += 10
    
    # Sentiment factor
    if sentiment_score < -0.5:
        score += 15
    elif sentiment_score < 0:
        score += 10
    elif sentiment_score > 0.5:
        score -= 5
    
    # Emotion factor
    emotion_stress_map = {
        'sadness': 15,
        'anger': 15,
        'fear': 15,
        'disgust': 10,
        'surprise': 5,
        'joy': -10,
        'love': -10,
        'neutral': 0
    }
    score += emotion_stress_map.get(dominant_emotion, 0)
    
    # Clamp score
    score = max(0, min(100, score))
    
    # Determine stress level
    if score < 30:
        stress = "low"
    elif score < 50:
        stress = "moderate"
    elif score < 70:
        stress = "high"
    else:
        stress = "severe"
    
    return score, stress


@app.post("/analyze", response_model=JournalAnalysisResponse)
async def analyze_journal(request: JournalAnalysisRequest):
    """
    Analyze journal entry using Hugging Face AI models
    """
    try:
        logger.info(f"📝 Analyzing journal (length: {len(request.text)} chars, AI active: {models_loaded})")
        
        # Check if AI models are loaded
        if not models_loaded or not emotion_classifier or not sentiment_classifier:
            raise HTTPException(
                status_code=503,
                detail="AI models not loaded. Please wait or restart the service."
            )
        
        # Limit text length for faster processing
        text_input = request.text[:512]
        
        # 🤖 AI Emotion Detection
        logger.info("🎭 Running emotion detection...")
        emotion_results = emotion_classifier(text_input)[0]
        
        # Convert to percentage and map labels
        emotion_scores = {}
        for result in emotion_results:
            label = result['label'].lower()
            score = round(result['score'] * 100, 2)
            emotion_scores[label] = score
        
        dominant_emotion = max(emotion_scores, key=emotion_scores.get)
        logger.info(f"Dominant emotion: {dominant_emotion}")
        
        # 🤖 AI Sentiment Analysis
        logger.info("💭 Running sentiment analysis...")
        sentiment_result = sentiment_classifier(text_input)[0]
        sentiment_label = sentiment_result['label'].upper()
        confidence = sentiment_result['score']
        
        # Convert to -1 to 1 scale
        if sentiment_label == 'POSITIVE':
            sentiment_score = confidence * 0.8
        else:  # NEGATIVE
            sentiment_score = -confidence * 0.8
        
        # Adjust with mood rating
        mood_adjustment = (request.mood_rating - 3) * 0.1
        sentiment_score = max(-1, min(1, sentiment_score + mood_adjustment))
        
        # Map to label
        if sentiment_score > 0.3:
            sentiment_label = "positive"
        elif sentiment_score < -0.3:
            sentiment_label = "negative"
        else:
            sentiment_label = "neutral"
        
        logger.info(f"Sentiment: {sentiment_label} ({sentiment_score:.2f})")
        
        # 📊 Calculate burnout score
        burnout_score, stress_level = calculate_burnout_score(
            request.mood_rating,
            request.sleep_hours,
            request.task_count,
            sentiment_score,
            dominant_emotion
        )
        
        logger.info(f"Burnout score: {burnout_score} ({stress_level})")
        
        # Generate summary
        summary = generate_summary(burnout_score, stress_level, dominant_emotion, sentiment_label)
        
        # 🎬🎵 Generate movie & music recommendations
        movie_recs = generate_movie_recommendations(dominant_emotion, stress_level)
        music_recs = generate_music_recommendations(dominant_emotion, sentiment_label)
        
        return JournalAnalysisResponse(
            burnout_score=burnout_score,
            stress_level=stress_level,
            dominant_emotion=dominant_emotion,
            emotion_scores=emotion_scores,
            sentiment_score=round(sentiment_score, 2),
            sentiment_label=sentiment_label,
            summary=summary,
            movie_recommendations=movie_recs,
            music_recommendations=music_recs
        )
        
    except HTTPException:
        raise
    except Exception as e:
        logger.error(f"❌ Error analyzing journal: {e}")
        raise HTTPException(status_code=500, detail=f"Analysis failed: {str(e)}")


def generate_movie_recommendations(emotion: str, stress_level: str) -> list:
    """Generate movie recommendations based on emotion and stress"""
    # Curated movie recommendations per emotion/stress
    recommendations = {
        'joy': [
            {"title": "The Grand Budapest Hotel", "genre": "Comedy", "reason": "Light-hearted & whimsical"},
            {"title": "Amélie", "genre": "Romance", "reason": "Feel-good & charming"},
            {"title": "Sing Street", "genre": "Musical", "reason": "Uplifting & inspiring"}
        ],
        'sadness': [
            {"title": "Inside Out", "genre": "Animation", "reason": "Validates your emotions"},
            {"title": "Soul", "genre": "Animation", "reason": "About finding purpose"},
            {"title": "The Pursuit of Happyness", "genre": "Drama", "reason": "Hope in hard times"}
        ],
        'anger': [
            {"title": "Peaceful Warrior", "genre": "Drama", "reason": "About inner peace"},
            {"title": "Good Will Hunting", "genre": "Drama", "reason": "Emotional healing journey"},
            {"title": "The Secret Life of Walter Mitty", "genre": "Adventure", "reason": "Escape & adventure"}
        ],
        'fear': [
            {"title": "Finding Nemo", "genre": "Animation", "reason": "Overcoming anxiety"},
            {"title": "The Way Way Back", "genre": "Comedy", "reason": "Building confidence"},
            {"title": "The Intouchables", "genre": "Drama", "reason": "Friendship & hope"}
        ],
        'love': [
            {"title": "Your Name", "genre": "Anime", "reason": "Beautiful & heartwarming"},
            {"title": "About Time", "genre": "Romance", "reason": "Cherish every moment"},
            {"title": "Crazy Stupid Love", "genre": "Comedy", "reason": "Fun & romantic"}
        ]
    }
    
    # Stress-based additional recommendations
    if stress_level in ['high', 'severe']:
        stress_recs = [
            {"title": "Studio Ghibli Collection", "genre": "Animation", "reason": "Calming & therapeutic"},
            {"title": "Chef", "genre": "Drama", "reason": "Slow-paced & satisfying"}
        ]
        return recommendations.get(emotion, stress_recs)[:3] + stress_recs[:1]
    
    return recommendations.get(emotion, recommendations['joy'])[:3]


def generate_music_recommendations(emotion: str, sentiment: str) -> list:
    """Generate music recommendations based on emotion"""
    recommendations = {
        'joy': [
            {"artist": "Pharrell Williams", "track": "Happy", "genre": "Pop"},
            {"artist": "Bruno Mars", "track": "Uptown Funk", "genre": "Funk"},
            {"artist": "Ed Sheeran", "track": "Shape of You", "genre": "Pop"}
        ],
        'sadness': [
            {"artist": "Billie Eilish", "track": "when the party's over", "genre": "Alt-Pop"},
            {"artist": "Lauv", "track": "I Like Me Better", "genre": "Pop"},
            {"artist": "Coldplay", "track": "Fix You", "genre": "Rock"}
        ],
        'anger': [
            {"artist": "Imagine Dragons", "track": "Believer", "genre": "Rock"},
            {"artist": "Linkin Park", "track": "Numb", "genre": "Rock"},
            {"artist": "Twenty One Pilots", "track": "Stressed Out", "genre": "Alt"}
        ],
        'fear': [
            {"artist": "Alicia Keys", "track": "Girl On Fire", "genre": "R&B"},
            {"artist": "Katy Perry", "track": "Roar", "genre": "Pop"},
            {"artist": "Rachel Platten", "track": "Fight Song", "genre": "Pop"}
        ],
        'love': [
            {"artist": "Ed Sheeran", "track": "Perfect", "genre": "Pop"},
            {"artist": "John Legend", "track": "All of Me", "genre": "R&B"},
            {"artist": "Taylor Swift", "track": "Lover", "genre": "Pop"}
        ]
    }
    
    # Calming music for negative sentiment
    if sentiment == 'negative':
        calming = [
            {"artist": "Lo-fi Beats", "track": "Chill Study Mix", "genre": "Lo-fi"},
            {"artist": "Ólafur Arnalds", "track": "Near Light", "genre": "Ambient"}
        ]
        return recommendations.get(emotion, calming)[:2] + calming[:1]
    
    return recommendations.get(emotion, recommendations['joy'])[:3]


def generate_summary(
    burnout_score: int,
    stress_level: str,
    emotion: str,
    sentiment: str
) -> str:
    """Generate insights summary"""
    summaries = {
        "low": "Level burnout Anda tergolong rendah. Pertahankan pola hidup sehat Anda!",
        "moderate": "Level burnout Anda sedang. Perhatikan keseimbangan antara aktivitas dan istirahat.",
        "high": "Level burnout Anda cukup tinggi. Sebaiknya kurangi beban dan tambah waktu self-care.",
        "severe": "Level burnout Anda tinggi. Segera istirahat dan pertimbangkan berbicara dengan counselor."
    }
    
    base = summaries.get(stress_level, "")
    
    # Add emotion context
    emotion_messages = {
        'sadness': " Tampaknya Anda sedang mengalami kesedihan.",
        'fear': " Ada tanda-tanda kecemasan yang perlu diperhatikan.",
        'anger': " Anda mungkin merasa frustrasi dengan situasi saat ini.",
        'joy': " Suasana hati Anda cukup positif, itu bagus!",
        'love': " Anda dalam kondisi emosional yang baik!",
    }
    
    base += emotion_messages.get(emotion, "")
    
    # Add sentiment context
    if sentiment == 'negative' and stress_level in ['high', 'severe']:
        base += " Cobalah aktivitas yang menenangkan pikiran."
    elif sentiment == 'positive':
        base += " Sikap positif Anda akan membantu pemulihan."
    
    return base


# Chat models
class ChatRequest(BaseModel):
    message: str = Field(..., min_length=1, description="User message")
    conversation_history: list = Field(default_factory=list, description="Previous messages for context")


class ChatResponse(BaseModel):
    response: str
    emotion: str = None
    sentiment: str = None


@app.post("/chat", response_model=ChatResponse)
async def chat_with_ai(request: ChatRequest):
    """
    AI counseling chat endpoint
    """
    try:
        logger.info(f"💬 Chat request received (length: {len(request.message)} chars)")
        
        # Check if AI models are loaded
        if not models_loaded or not emotion_classifier or not sentiment_classifier:
            raise HTTPException(
                status_code=503,
                detail="AI models not loaded. Please wait or restart the service."
            )
        
        # Analyze user's emotion if message is long enough
        emotion_label = None
        sentiment_label = None
        
        if len(request.message) >= 20:
            try:
                emotion_results = emotion_classifier(request.message[:512])[0]
                emotion_label = max(emotion_results, key=lambda x: x['score'])['label'].lower()
                
                sentiment_result = sentiment_classifier(request.message[:512])[0]
                sentiment_label = sentiment_result['label'].lower()
            except:
                pass
        
        # Generate empathetic response based on emotion
        response = generate_chat_response(request.message, emotion_label, sentiment_label, request.conversation_history)
        
        return ChatResponse(
            response=response,
            emotion=emotion_label,
            sentiment=sentiment_label
        )
        
    except HTTPException:
        raise
    except Exception as e:
        logger.error(f"❌ Error in chat: {e}")
        raise HTTPException(status_code=500, detail=f"Chat failed: {str(e)}")


def generate_chat_response(message: str, emotion: str = None, sentiment: str = None, history: list = []) -> str:
    """
    Generate empathetic AI counseling response
    """
    message_lower = message.lower()
    
    # Greeting responses
    if any(word in message_lower for word in ['hai', 'halo', 'hi', 'hello', 'hei']):
        return "Halo! Aku di sini untuk mendengarkan kamu. Apa yang ingin kamu ceritakan hari ini? 😊"
    
    # Burnout related
    if any(word in message_lower for word in ['burnout', 'lelah', 'capek', 'kelelahan', 'exhausted']):
        return "Aku mengerti kamu merasa lelah. Burnout itu nyata dan berat. Coba ceritakan lebih detail apa yang membuatmu merasa seperti ini? Apa ada hal spesifik yang paling menekan?"
    
    # Academic stress
    if any(word in message_lower for word in ['kuliah', 'tugas', 'ujian', 'skripsi', 'thesis', 'deadline']):
        return "Tekanan akademik memang berat ya. Ingat, kamu tidak sendirian dalam ini. Sudah coba break the tasks jadi bagian yang lebih kecil? Atau mungkin perlu ngobrol dengan dosen/teman? 💪"
    
    # Sleep issues
    if any(word in message_lower for word in ['tidur', 'insomnia', 'susah tidur', 'cant sleep', 'begadang']):
        return "Kualitas tidur sangat penting untuk kesehatan mental. Coba rutin sleep schedule, hindari layar 30 menit sebelum tidur, dan ciptakan suasana kamar yang nyaman. Sudah berapa lama mengalami ini?"
    
    # Anxiety/worry
    if any(word in message_lower for word in ['cemas', 'khawatir', 'takut', 'anxiety', 'worried', 'nervous']):
        return "Perasaan cemas itu valid. Coba teknik breathing 4-7-8: hirup 4 detik, tahan 7 detik, hembuskan 8 detik. Repeat 3-4 kali. Apa yang paling membuatmu cemas saat ini?"
    
    # Sadness/depression
    if any(word in message_lower for word in ['sedih', 'sad', 'depress', 'down', 'hopeless']):
        return "Aku ikut merasakan kesedihanmu. Ini momen yang berat, tapi ingat feelings are temporary. Sudah coba journaling atau ngobrol dengan orang terdekat? Apa ada hal kecil yang bikin kamu sedikit lebih baik?"
    
    # Anger/frustration
    if any(word in message_lower for word in ['marah', 'kesal', 'angry', 'frustr', 'annoyed']):
        return "Wajar kok merasa frustrasi. Coba channeling energy-nya ke hal produktif: olahraga, seni, atau bahkan teriak di tempat sepi. What's triggering this anger? Mari kita breakdown together."
    
    # Emotion-based responses
    if emotion == 'sadness':
        return "Aku dengar kamu. Rasanya berat ya? Take your time. Mau cerita lebih banyak tentang apa yang kamu rasakan?"
    elif emotion == 'joy':
        return "Senang mendengar kamu dalam mood yang baik! Share dong, apa yang bikin kamu happy hari ini? 😊"
    elif emotion == 'anger':
        return "Aku bisa rasakan kamu sedang frustrasi. It's okay to feel this way. Deep breath dulu. Mau cerita apa yang terjadi?"
    elif emotion == 'fear':
        return "Aku di sini untuk kamu. Apa yang membuatmu khawatir? Let's talk it through, pelan-pelan."
    
    # Sentiment-based fallback
    if sentiment == 'negative':
        return "Sepertinya kamu sedang merasa berat ya. Aku di sini untuk mendengarkan. Cerita aja semua yang kamu rasakan, tidak ada judgement di sini. 💙"
    elif sentiment == 'positive':
        return "Senang melihat kamu dalam energi positif! Terus pertahankan ya. Ada yang ingin kamu share atau diskusikan?"
    
    # Default empathetic response
    return "Aku mendengarkan kamu. Cerita lebih banyak ya, aku di sini untuk support kamu. Apa yang paling kamu butuhkan saat ini? 🤗"


if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="0.0.0.0", port=8001)
