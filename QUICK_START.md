# ⚡ Quick Start - Pulihkan

Panduan cepat untuk menjalankan Pulihkan dalam 5 menit.

## 📋 Prerequisites
- PHP 8.2+, Composer, MySQL (Laragon)
- Node.js 18+, npm
- Python 3.9+

## 🚀 Setup Cepat

### 1. Database
```sql
CREATE DATABASE pulihkan;
```

### 2. Backend
```powershell
cd backend
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
```

Edit `.env`:
```env
DB_DATABASE=pulihkan
QUEUE_CONNECTION=database
FRONTEND_URL=http://localhost:5173
AI_SERVICE_URL=http://localhost:8001
```

### 3. AI Service
```powershell
cd ai-service
python -m venv venv
venv\Scripts\activate
pip install -r requirements.txt
copy .env.example .env
```

### 4. Frontend
```powershell
cd frontend
npm install
copy .env.example .env
```

## ▶️ Jalankan (4 Terminal)

**Terminal 1 - Backend:**
```powershell
cd backend
php artisan serve
```

**Terminal 2 - Queue:**
```powershell
cd backend
php artisan queue:work
```

**Terminal 3 - AI Service:**
```powershell
cd ai-service
venv\Scripts\activate
uvicorn main:app --reload --port 8001
```
*Tunggu models download (~500MB, 2-5 menit)*

**Terminal 4 - Frontend:**
```powershell
cd frontend
npm run dev
```

## 🎯 Akses

- **App**: http://localhost:5173
- **Admin**: http://localhost:8000/admin
  - Email: `admin@pulihkan.app`
  - Password: `admin123`

## ✅ Test

1. Register user baru
2. Tulis jurnal (min 50 karakter)
3. Tunggu 10-30 detik
4. Refresh dashboard → lihat burnout score

## 🔧 Troubleshooting

**Queue tidak jalan?**
```powershell
cd backend
php artisan queue:work
```

**Frontend error?**
```powershell
cd backend
php artisan config:clear
```

**AI service error?**
- Tunggu hingga models selesai download
- Cek terminal untuk status

## 📚 Docs Lengkap

- [Setup Guide](./SETUP_GUIDE.md)
- [Folder Structure](./FOLDER_STRUCTURE.md)
- [Backend README](./backend/README.md)
- [Frontend README](./frontend/README.md)
- [AI Service README](./ai-service/README.md)

## 🎉 Done!

Pulihkan ready to use! 🌿
