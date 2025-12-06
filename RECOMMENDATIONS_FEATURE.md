# 🎬🎵 Fitur Rekomendasi Film & Musik

## 📝 Deskripsi

Fitur baru yang menambahkan rekomendasi film dan musik yang dipersonalisasi berdasarkan analisis emosi dan sentimen dari jurnal pengguna. Sistem AI akan memberikan 3-4 rekomendasi yang sesuai dengan kondisi mental dan emosional pengguna.

## ✨ Cara Kerja

1. **Analisis Jurnal**: Pengguna menulis jurnal minimal 50 karakter
2. **AI Processing**: AI menganalisis emosi dominan (7 jenis: joy, sadness, anger, fear, love, surprise, neutral), sentimen (positive/negative/neutral), dan tingkat stress
3. **Generate Recommendations**: 
   - **Film**: Dipilih berdasarkan emosi + stress level
   - **Musik**: Dipilih berdasarkan emosi + sentimen
4. **Display**: Rekomendasi ditampilkan di dashboard dengan kartu yang menarik

## 🎭 Logika Rekomendasi

### Film (berdasarkan emosi + stress):
- **Joy** → Film komedi & feel-good (The Grand Budapest Hotel, Soul, Little Miss Sunshine)
- **Sadness** → Film inspiratif & penuh harapan (Forrest Gump, The Pursuit of Happyness, Soul)
- **Anger** → Film menenangkan & meditatif (Peaceful Warrior, The Secret Life of Walter Mitty)
- **Fear** → Film membangun kepercayaan diri (Finding Nemo, The Pursuit of Happyness, Rocky)
- **Love** → Film romantis & heartwarming (Your Name, The Notebook, About Time)
- **High/Severe Stress** → Menambahkan film terapeutik (Into the Wild, Amélie, Chef)

### Musik (berdasarkan emosi + sentimen):
- **Joy** → Lagu upbeat (Happy - Pharrell Williams, Good Feeling - Flo Rida)
- **Sadness** → Lagu emosional & cathartic (when the party's over - Billie Eilish, Someone Like You - Adele)
- **Anger** → Lagu energetik untuk release (Believer - Imagine Dragons, Stronger - Kelly Clarkson)
- **Fear** → Lagu empowering (Roar - Katy Perry, Brave - Sara Bareilles)
- **Love** → Lagu romantis (Perfect - Ed Sheeran, All of Me - John Legend)
- **Negative Sentiment** → Menambahkan musik lo-fi/ambient untuk menenangkan

## 🔧 Perubahan Teknis

### Database
- **Migration**: `2025_11_08_213413_add_recommendations_to_ai_results_table.php`
- **Kolom Baru**:
  - `movie_recommendations` (JSON, nullable)
  - `music_recommendations` (JSON, nullable)

### Backend (Laravel)

#### Model: `app/Models/AiResult.php`
```php
protected $fillable = [
    // ... existing fields
    'movie_recommendations',
    'music_recommendations',
];

protected $casts = [
    'movie_recommendations' => 'array',
    'music_recommendations' => 'array',
];
```

#### Service: `app/Services/AiService.php`
```php
return [
    // ... existing fields
    'movie_recommendations' => json_encode($data['movie_recommendations'] ?? []),
    'music_recommendations' => json_encode($data['music_recommendations'] ?? []),
];
```

### AI Service (FastAPI)

#### Response Model: `ai-service/main.py`
```python
class JournalAnalysisResponse(BaseModel):
    # ... existing fields
    movie_recommendations: list = Field(default_factory=list)
    music_recommendations: list = Field(default_factory=list)
```

#### Functions Added:
1. **`generate_movie_recommendations(emotion, stress_level)`** (83 lines)
   - Kuratasi 15+ film dengan metadata (title, genre, reason)
   - Logika: pilih 3-4 film sesuai emosi, tambah 1 jika stress tinggi

2. **`generate_music_recommendations(emotion, sentiment)`** (bagian dari 83 lines)
   - Kuratasi 15+ lagu dengan metadata (artist, track, genre)
   - Logika: pilih 3 lagu sesuai emosi, tambah lo-fi jika sentimen negatif

### Frontend (Vue.js 3)

#### Component: `frontend/src/views/DashboardPage.vue`
```vue
<!-- Movie Recommendations Section -->
<div v-if="hasMovieRecommendations" class="card mb-6">
  <div class="flex items-center mb-4">
    <span class="text-2xl mr-3">🎬</span>
    <h3 class="font-poppins font-semibold text-lg">Film Untukmu</h3>
  </div>
  
  <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
    <div v-for="(movie, index) in movieRecommendations" :key="index"
         class="p-4 bg-gradient-to-br from-primary-50 to-lavender rounded-xl">
      <h4 class="font-semibold text-lg mb-1">{{ movie.title }}</h4>
      <span class="inline-block px-2 py-1 bg-sage/10 text-sage text-xs rounded-full mb-2">
        {{ movie.genre }}
      </span>
      <p class="text-sm text-neutral-text/70">{{ movie.reason }}</p>
    </div>
  </div>
</div>

<!-- Music Recommendations Section -->
<!-- Similar structure for music -->
```

#### Computed Properties:
```javascript
const movieRecommendations = computed(() => {
  // Parse JSON and return array
})

const musicRecommendations = computed(() => {
  // Parse JSON and return array
})
```

## 🚀 Testing

### 1. Jalankan Services
```bash
# AI Service (Terminal 1)
cd c:\laragon\www\pulihkan\ai-service
venv\Scripts\activate
python main.py

# Laravel (Terminal 2)
cd c:\laragon\www\pulihkan\backend
php artisan serve
```

### 2. Buat Jurnal Baru
1. Login ke aplikasi (http://localhost:8000/app/)
2. Klik "Tulis Jurnal" di dashboard
3. Isi jurnal minimal 50 karakter dengan konten yang emosional
4. Pilih mood rating (1-5)
5. Isi jam tidur dan jumlah tugas
6. Submit

### 3. Verifikasi Rekomendasi
- Kembali ke dashboard
- Scroll ke bawah setelah section "Afirmasi Harian"
- Lihat section baru "Film Untukmu" 🎬 dan "Musik Untukmu" 🎵
- Verifikasi rekomendasi sesuai dengan emosi yang Anda tulis

### Test Cases:
1. **Jurnal Sedih**: Harusnya mendapat film inspiratif (Forrest Gump, Soul) dan musik emosional (Billie Eilish)
2. **Jurnal Gembira**: Harusnya mendapat film komedi (Grand Budapest Hotel) dan musik upbeat (Pharrell - Happy)
3. **Jurnal Marah**: Harusnya mendapat film menenangkan dan musik energetik (Imagine Dragons)
4. **Jurnal Cemas (Fear)**: Harusnya mendapat film confidence-building (Finding Nemo, Rocky)

## 📊 Data Structure

### Movie Recommendation Object:
```json
{
  "title": "The Grand Budapest Hotel",
  "genre": "Comedy, Adventure",
  "reason": "Film komedi cerdas yang menyenangkan dan menghibur"
}
```

### Music Recommendation Object:
```json
{
  "artist": "Pharrell Williams",
  "track": "Happy",
  "genre": "Pop"
}
```

## 🎨 UI Design

### Film Cards:
- Gradient background: `from-primary-50 to-lavender`
- Border hover: `hover:border-sage`
- Genre badge: Sage color (`bg-sage/10 text-sage`)
- Icon: 🎬

### Music Cards:
- Gradient background: `from-primary-50 to-peach/20`
- Border hover: `hover:border-peach`
- Genre badge: Peach color (`bg-peach/10 text-peach`)
- Icon: 🎵

## ✅ Status
- ✅ Database schema updated
- ✅ AI service recommendation logic implemented
- ✅ Laravel service layer updated
- ✅ Frontend UI built and deployed
- ✅ Both services running (AI: 8001, Laravel: 8000)
- ✅ Ready for testing!

## 🔜 Future Enhancements
- [ ] Integrase dengan Spotify API untuk playback musik langsung
- [ ] Integrasi dengan TMDB/IMDB untuk poster film
- [ ] User feedback: "Helpful" atau "Not Helpful" untuk improve recommendations
- [ ] Machine learning untuk personalized recommendations berdasarkan history
- [ ] Tambah kategori rekomendasi: buku, podcast, artikel
