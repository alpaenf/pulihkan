# Pulihkan - AI Burnout Companion

Aplikasi web untuk membantu mahasiswa mengenali dan memulihkan kelelahan mental akibat kuliah dan kegiatan organisasi.

## 🌿 Fitur Utama

- **Journaling Reflektif**: Tulis jurnal harian dengan mood tracking, sleep hours, dan task count
- **AI Analysis**: Emotion detection, sentiment analysis, dan stress classification otomatis
- **Burnout Score**: Skor burnout (0-100) berdasarkan analisis AI
- **Smart Recommendations**: Saran pemulihan otomatis berdasarkan kondisi pengguna
- **Trend Visualization**: Grafik tren burnout mingguan
- **Relaxation Mode**: Breathing animation dan ambient sounds
- **Privacy First**: Hapus data pribadi kapan saja
- **Admin Dashboard**: Kelola konten dan lihat statistik umum (tanpa data pribadi)

## 🏗️ Struktur Proyek

```
pulihkan/
├── backend/          # Laravel 12 + Sanctum + Queue + Filament
├── frontend/         # Vue 3 + Tailwind + Pinia + Chart.js
├── ai-service/       # FastAPI + Hugging Face Transformers
└── README.md
```

## 🎨 Design System

**Tema Visual**: Calm Tech Modern

**Warna Utama**:
- Background: `#FAFAFA` (putih lembut)
- Mint Sage: `#A8D5BA` (menenangkan)
- Peach: `#FDB095` (hangat)
- Lavender: `#E8EAF6` (netral)
- Text: `#374151` (nyaman dibaca)
- Success: `#4ADE80`
- Alert: `#E86E5A`
- Link: `#3B82F6`
- Placeholder: `#9CA3AF`

**Typography**:
- Heading: Poppins
- Body: Nunito Sans

## 🚀 Quick Start

### Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL 8.0+
- Python 3.9+
- Laragon (recommended for Windows)

### 1. Setup Backend (Laravel)

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan queue:work
php artisan serve
```

### 2. Setup Frontend (Vue.js)

```bash
cd frontend
npm install
cp .env.example .env
npm run dev
```

### 3. Setup AI Service (FastAPI)

```bash
cd ai-service
python -m venv venv
venv\Scripts\activate
pip install -r requirements.txt
cp .env.example .env
uvicorn main:app --reload --port 8001
```

## 📚 Dokumentasi Lengkap

- [Backend Setup](./backend/README.md)
- [Frontend Setup](./frontend/README.md)
- [AI Service Setup](./ai-service/README.md)

## 🔐 Default Admin Access

```
Email: admin@pulihkan.app
Password: admin123
```

## 📡 API Endpoints

Base URL: `http://localhost:8000/api/v1`

### Authentication
- POST `/register` - Registrasi user baru
- POST `/login` - Login user
- POST `/logout` - Logout user

### Journals
- GET `/journals` - List semua jurnal user
- POST `/journals` - Buat jurnal baru (trigger AI analysis)
- GET `/journals/{id}` - Detail jurnal
- DELETE `/journals/{id}` - Hapus jurnal

### Analysis Results
- GET `/analysis-results` - List hasil analisis AI
- GET `/analysis-results/latest` - Hasil analisis terbaru
- GET `/analysis-results/weekly-trend` - Data tren mingguan

### Recommendations
- GET `/recommendations` - Saran pemulihan berdasarkan burnout score

### User Profile
- GET `/profile` - Data profil user
- DELETE `/profile` - Hapus semua data pribadi

## 🛠️ Tech Stack

**Backend**:
- Laravel 12
- Laravel Sanctum (Auth)
- Laravel Queue (Background Jobs)
- Filament 3 (Admin Panel)
- MySQL

**Frontend**:
- Vue.js 3
- Vue Router
- Pinia (State Management)
- Tailwind CSS
- Axios
- Chart.js
- Headless UI
- Heroicons
- Motion One
- Howler.js
- VueUse

**AI Service**:
- FastAPI
- Hugging Face Transformers
- Python 3.9+

## 📄 License

MIT License

## 👥 Developer

Built with ❤️ for Indonesian students
