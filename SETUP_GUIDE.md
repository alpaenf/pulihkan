# 🌿 Panduan Setup Lengkap - Pulihkan

Panduan instalasi dan konfigurasi aplikasi Pulihkan dari awal hingga aplikasi berjalan.

## 📋 Prerequisites

Pastikan sudah terinstall:

- **PHP 8.2+** (sudah termasuk di Laragon)
- **Composer** (sudah termasuk di Laragon)
- **Node.js 18+** & npm
- **MySQL 8.0+** (sudah termasuk di Laragon)
- **Python 3.9+**
- **Git** (optional)
- **Laragon** (untuk Windows, recommended)

## 🚀 Langkah-langkah Setup

### 1. Persiapan Database

Buka MySQL via Laragon atau HeidiSQL:

```sql
CREATE DATABASE pulihkan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Setup Backend (Laravel)

```powershell
# Masuk ke folder backend
cd c:\laragon\www\pulihkan\backend

# Install dependencies
composer install

# Copy environment file
copy .env.example .env

# Generate application key
php artisan key:generate

# Edit .env file
# Set database credentials:
DB_DATABASE=pulihkan
DB_USERNAME=root
DB_PASSWORD=

# Set queue connection
QUEUE_CONNECTION=database

# Set URLs
FRONTEND_URL=http://localhost:5173
AI_SERVICE_URL=http://localhost:8001

# Run migrations & seeders
php artisan migrate --seed

# Verify database
# Should have tables: users, journals, ai_results, recommendations, affirmations, jobs, etc.
```

**Default Admin Credentials:**
- Email: `admin@pulihkan.app`
- Password: `admin123`

### 3. Setup AI Service (FastAPI)

```powershell
# Masuk ke folder ai-service
cd c:\laragon\www\pulihkan\ai-service

# Create virtual environment
python -m venv venv

# Activate virtual environment
venv\Scripts\activate

# Install dependencies
pip install -r requirements.txt

# Copy environment file
copy .env.example .env

# Edit .env jika perlu (opsional)
```

**Catatan:** Saat pertama kali dijalankan, AI service akan download model dari Hugging Face (~500MB-1GB). Proses ini memakan waktu beberapa menit tergantung koneksi internet.

### 4. Setup Frontend (Vue.js)

```powershell
# Masuk ke folder frontend
cd c:\laragon\www\pulihkan\frontend

# Install dependencies
npm install

# Copy environment file
copy .env.example .env

# Verify .env
VITE_API_BASE_URL=http://localhost:8000/api/v1
VITE_APP_NAME=Pulihkan
```

## ▶️ Menjalankan Aplikasi

Buka **3 terminal/command prompt** terpisah:

### Terminal 1 - Laravel Backend

```powershell
cd c:\laragon\www\pulihkan\backend
php artisan serve
```

Output: `Server running on http://localhost:8000`

### Terminal 2 - Laravel Queue Worker

```powershell
cd c:\laragon\www\pulihkan\backend
php artisan queue:work
```

Keep this running untuk memproses AI analysis jobs.

### Terminal 3 - FastAPI AI Service

```powershell
cd c:\laragon\www\pulihkan\ai-service
venv\Scripts\activate
uvicorn main:app --reload --port 8001
```

Output: `Uvicorn running on http://localhost:8001`

**Tunggu hingga models loaded:**
```
INFO: Loading emotion detection model...
INFO: Loading sentiment analysis model...
INFO: Models loaded successfully!
```

### Terminal 4 - Vue.js Frontend

```powershell
cd c:\laragon\www\pulihkan\frontend
npm run dev
```

Output: `VITE ready in XXms, Local: http://localhost:5173`

## 🎯 Akses Aplikasi

- **Frontend (User)**: http://localhost:5173
- **Backend API**: http://localhost:8000
- **Filament Admin**: http://localhost:8000/admin
- **AI Service**: http://localhost:8001
- **AI Service Docs**: http://localhost:8001/docs

## ✅ Verifikasi Setup

### Test Backend API

```powershell
curl http://localhost:8000/api/v1/
```

Response:
```json
{
  "message": "Pulihkan API",
  "version": "1.0.0"
}
```

### Test AI Service

```powershell
curl http://localhost:8001/health
```

Response:
```json
{
  "status": "healthy",
  "emotion_model_loaded": true,
  "sentiment_model_loaded": true
}
```

### Test Frontend

Buka browser ke `http://localhost:5173` - Landing page harus muncul.

## 🧪 Test Full Flow

1. **Register User Baru**
   - Buka http://localhost:5173/register
   - Isi form registrasi
   - Klik "Daftar"
   - Akan redirect ke dashboard

2. **Tulis Jurnal**
   - Klik "Tulis Jurnal"
   - Isi form (minimal 50 karakter)
   - Pilih mood, sleep hours, task count
   - Klik "Simpan & Analisis"

3. **Cek Queue Processing**
   - Monitor terminal queue worker
   - Harus muncul log: `Processing job...`
   - AI service akan dipanggil

4. **Lihat Hasil Analisis**
   - Refresh dashboard setelah beberapa detik
   - Burnout score akan muncul
   - Weekly trend chart akan ter-update

5. **Test Admin Panel**
   - Login di http://localhost:8000/admin
   - Email: `admin@pulihkan.app`
   - Password: `admin123`
   - Akses menu Rekomendasi & Kutipan

## 🔧 Troubleshooting

### Error: "Connection refused" di Frontend

**Penyebab:** Backend belum jalan atau CORS issue

**Solusi:**
```powershell
# Pastikan backend running
cd backend
php artisan serve

# Clear config cache
php artisan config:clear
php artisan route:clear
```

### Error: Queue jobs tidak terproses

**Penyebab:** Queue worker belum jalan

**Solusi:**
```powershell
cd backend
php artisan queue:work
```

### Error: AI Service "Model not found"

**Penyebab:** Model belum didownload

**Solusi:**
- Tunggu download selesai (cek terminal AI service)
- Jika error, hapus folder `models_cache` dan restart

### Error: "SQLSTATE[HY000] [1049] Unknown database"

**Penyebab:** Database belum dibuat

**Solusi:**
```sql
CREATE DATABASE pulihkan;
```

### Error: npm dependencies conflict

**Solusi:**
```powershell
cd frontend
rm -rf node_modules
rm package-lock.json
npm install
```

### Port already in use

**Solusi:**
```powershell
# Change port di .env atau command
# Laravel:
php artisan serve --port=8001

# Vite:
npm run dev -- --port=5174

# FastAPI:
uvicorn main:app --port=8002
```

## 📊 Database Structure

```
users
├── id
├── name
├── email
├── password
├── role (user/admin)
├── university
├── major
├── semester

journals
├── id
├── user_id
├── content
├── mood_rating (1-5)
├── sleep_hours
├── task_count
├── journal_date

ai_results
├── id
├── journal_id
├── user_id
├── burnout_score (0-100)
├── stress_level
├── dominant_emotion
├── emotion_scores (JSON)
├── sentiment_score
├── sentiment_label

recommendations
├── id
├── title
├── content
├── category
├── min_burnout_score
├── max_burnout_score
├── priority

affirmations
├── id
├── content
├── author
├── category
```

## 🔄 Reset Database

Jika ingin reset semua data:

```powershell
cd backend
php artisan migrate:fresh --seed
```

**Warning:** Ini akan menghapus SEMUA data!

## 📦 Production Deployment

Untuk production deployment:

### Backend
```powershell
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Frontend
```powershell
npm run build
# Deploy folder 'dist' ke hosting
```

### AI Service
```powershell
pip install -r requirements.txt
# Use gunicorn instead of uvicorn
gunicorn main:app -w 4 -k uvicorn.workers.UvicornWorker
```

## 🆘 Support

Jika mengalami kendala:

1. Cek semua terminal untuk error messages
2. Pastikan semua services running
3. Cek log files:
   - Laravel: `backend/storage/logs/laravel.log`
   - Queue: lihat di terminal queue worker
   - AI Service: lihat di terminal AI service

## 📚 Next Steps

Setelah setup berhasil:

1. Explore admin panel
2. Tambahkan rekomendasi custom
3. Tambahkan kutipan afirmatif
4. Customize theme di `frontend/tailwind.config.js`
5. Adjust AI scoring di `ai-service/main.py`

## 🎉 Selesai!

Aplikasi Pulihkan sekarang sudah berjalan lengkap dengan:
- ✅ Laravel backend + API
- ✅ Vue.js frontend SPA
- ✅ FastAPI AI service
- ✅ Filament admin panel
- ✅ Queue processing
- ✅ Database seeding

Selamat menggunakan Pulihkan! 🌿
