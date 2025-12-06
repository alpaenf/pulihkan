# Pulihkan Frontend - Vue.js 3 SPA

Frontend aplikasi Pulihkan menggunakan Vue.js 3, Tailwind CSS, Pinia, dan Chart.js.

## 🚀 Setup

### 1. Install Dependencies

```bash
npm install
```

### 2. Environment Configuration

```bash
copy .env.example .env
```

Edit `.env` sesuai kebutuhan:

```env
VITE_API_BASE_URL=http://localhost:8000/api/v1
VITE_APP_NAME=Pulihkan
```

### 3. Run Development Server

```bash
npm run dev
```

Frontend akan berjalan di `http://localhost:5173`

### 4. Build for Production

```bash
npm run build
```

## 🎨 Design System

### Color Palette

```css
/* Background */
#FAFAFA - Putih lembut (primary-50)

/* Accents */
#A8D5BA - Mint Sage (sage)
#FDB095 - Peach hangat (peach)
#E8EAF6 - Lavender netral (lavender)

/* Text & UI */
#374151 - Text utama (neutral-text)
#9CA3AF - Placeholder (neutral-placeholder)
#4ADE80 - Status positif (status-positive)
#E86E5A - Alert burnout (status-alert)
#3B82F6 - Link (link)
```

### Typography

- **Headings**: Poppins (400, 500, 600, 700)
- **Body**: Nunito Sans (400, 600, 700)

### Components

**Buttons:**
- `.btn-primary` - Sage background (CTA utama)
- `.btn-secondary` - Peach background (CTA sekunder)
- `.btn-outline` - Border sage, transparent background

**Cards:**
- `.card` - White background, shadow-soft, rounded-2xl
- `.card-hover` - Card dengan hover effect

**Inputs:**
- `.input` - Full width, rounded-xl, focus ring sage

## 📁 Struktur Folder

```
src/
├── api/              # API client & endpoints
│   ├── client.js     # Axios instance
│   └── index.js      # API functions
├── components/       # Reusable components
│   ├── NavBar.vue
│   └── BurnoutChart.vue
├── stores/           # Pinia stores
│   ├── auth.js
│   └── journal.js
├── views/            # Page components
│   ├── LandingPage.vue
│   ├── LoginPage.vue
│   ├── RegisterPage.vue
│   ├── DashboardPage.vue
│   ├── JournalNewPage.vue
│   ├── JournalDetailPage.vue
│   ├── HistoryPage.vue
│   ├── RelaxationPage.vue
│   └── ProfilePage.vue
├── router/           # Vue Router
│   └── index.js
├── App.vue
├── main.js
└── style.css         # Tailwind CSS
```

## 🔗 Routes

| Path | Component | Auth Required |
|------|-----------|---------------|
| `/` | LandingPage | No |
| `/login` | LoginPage | No |
| `/register` | RegisterPage | No |
| `/dashboard` | DashboardPage | Yes |
| `/journal/new` | JournalNewPage | Yes |
| `/journal/:id` | JournalDetailPage | Yes |
| `/history` | HistoryPage | Yes |
| `/relax` | RelaxationPage | Yes |
| `/profile` | ProfilePage | Yes |

## 📦 Key Dependencies

- **Vue 3.4+** - Progressive framework
- **Vue Router 4** - Routing
- **Pinia** - State management
- **Axios** - HTTP client
- **Tailwind CSS** - Utility-first CSS
- **Headless UI** - Unstyled UI components
- **Heroicons** - Icon library
- **Chart.js** - Data visualization
- **Motion One** - Animation library
- **Howler.js** - Audio library
- **VueUse** - Composition utilities

## 🔐 Authentication Flow

1. User login/register → API returns token
2. Token stored in localStorage
3. Axios interceptor adds token to all requests
4. Router guard protects authenticated routes
5. On 401 response → Auto redirect to login

## 📊 State Management

**Auth Store (`stores/auth.js`):**
- User data
- Authentication status
- Login/logout/register functions

**Journal Store (`stores/journal.js`):**
- Journals list
- Latest analysis
- Weekly trend data
- CRUD operations

## 🎭 Features

### 1. Landing Page
- Hero section dengan CTA
- Feature showcase
- Calm tech design

### 2. Authentication
- Login & Register forms
- Form validation
- Error handling

### 3. Dashboard
- Burnout score visualization
- Daily affirmation
- Personalized recommendations
- Weekly trend chart
- Quick actions

### 4. Journal Writing
- Rich text input
- Mood selector (1-5)
- Sleep hours tracker
- Task count input
- Auto AI analysis trigger

### 5. Journal History
- List all journals
- Filter & search
- View details
- Delete journals

### 6. Relaxation Mode
- Breathing animation (4-7-8 technique)
- Ambient sounds (optional)
- Affirmations rotation
- Calm UI

### 7. Profile
- User information
- Statistics summary
- Privacy settings
- Account deletion

## 🎨 Animation Guidelines

- Use `animate-fade-in` untuk page transitions
- Use `animate-slide-up` untuk card animations
- Stagger animations dengan `animation-delay`
- Keep animations subtle (0.3-0.5s)

## 🧪 Development Tips

### Hot Reload
```bash
npm run dev
```

### Type Checking
```bash
# Install Vue Language Features extension
# Enable Volar takeover mode
```

### Debugging
```javascript
// Use Vue DevTools
// console.log() in development only
```

## 📱 Responsive Design

- Mobile-first approach
- Breakpoints: sm (640px), md (768px), lg (1024px), xl (1280px)
- Touch-friendly targets (min 44x44px)

## ♿ Accessibility

- Semantic HTML
- ARIA labels where needed
- Keyboard navigation
- Color contrast WCAG AA compliant

## 🚀 Performance

- Lazy load routes
- Optimize images
- Minimize bundle size
- Use production build for deployment

## 📄 License

MIT
