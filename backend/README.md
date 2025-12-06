# Pulihkan Backend - Laravel API

Backend API untuk aplikasi Pulihkan menggunakan Laravel 12, Sanctum, Queue, dan Filament.

## 🚀 Setup

### 1. Install Dependencies

```bash
composer install
```

### 2. Environment Configuration

```bash
copy .env.example .env
```

Edit `.env` dan sesuaikan:

```env
DB_DATABASE=pulihkan
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database

AI_SERVICE_URL=http://localhost:8001
FRONTEND_URL=http://localhost:5173
```

### 3. Generate Application Key

```bash
php artisan key:generate
```

### 4. Run Migrations & Seeders

```bash
php artisan migrate --seed
```

### 5. Start Services

**Terminal 1 - Web Server:**
```bash
php artisan serve
```

**Terminal 2 - Queue Worker:**
```bash
php artisan queue:work
```

Backend akan berjalan di `http://localhost:8000`

## 🔐 Default Credentials

**Admin:**
- Email: `admin@pulihkan.app`
- Password: `admin123`

**Demo User:**
- Email: `demo@pulihkan.app`
- Password: `demo123`

## 📡 API Endpoints

Base URL: `http://localhost:8000/api/v1`

### Authentication

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| POST | `/register` | Register new user | No |
| POST | `/login` | Login user | No |
| POST | `/logout` | Logout user | Yes |
| GET | `/profile` | Get user profile | Yes |
| DELETE | `/profile` | Delete account & data | Yes |

### Journals

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/journals` | List user journals | Yes |
| POST | `/journals` | Create new journal | Yes |
| GET | `/journals/{id}` | Get journal detail | Yes |
| DELETE | `/journals/{id}` | Delete journal | Yes |

### Analysis Results

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/analysis-results` | List all results | Yes |
| GET | `/analysis-results/latest` | Get latest result | Yes |
| GET | `/analysis-results/weekly-trend` | Get weekly trend data | Yes |

### Recommendations

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/recommendations` | Get recommendations | Yes |
| GET | `/daily-affirmation` | Get random affirmation | Yes |

## 🛠️ Admin Panel

Akses Filament admin panel di: `http://localhost:8000/admin`

Login dengan kredensial admin.

**Fitur Admin:**
- Kelola Rekomendasi
- Kelola Kutipan Afirmatif
- Lihat Statistik Umum

## 🔧 Development

### Clear Cache

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

### Run Tests

```bash
php artisan test
```

### Database Fresh Start

```bash
php artisan migrate:fresh --seed
```

## 📦 Key Packages

- **laravel/sanctum** - API Authentication
- **filament/filament** - Admin Panel
- **guzzlehttp/guzzle** - HTTP Client for AI Service

## 🔄 Queue System

Job: `AnalyzeJournalJob` - Mengirim jurnal ke AI service untuk analisis

Pastikan queue worker selalu berjalan:

```bash
php artisan queue:work
```

Untuk production, gunakan Supervisor atau Laravel Horizon.

## 🤖 AI Service Integration

Backend berkomunikasi dengan FastAPI AI service via HTTP.

Endpoint: `POST http://localhost:8001/analyze`

Request body:
```json
{
  "text": "Journal content",
  "mood_rating": 3,
  "sleep_hours": 6.5,
  "task_count": 5
}
```

## 📄 License

MIT
