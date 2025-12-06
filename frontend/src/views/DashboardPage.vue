<template>
  <div class="min-h-screen bg-primary-50">
    <NavBar />
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Welcome Section -->
      <div class="mb-8 animate-fade-in">
        <h1 class="text-3xl font-poppins font-bold text-neutral-text mb-2">
          Halo, {{ authStore.user?.name }} 👋
        </h1>
        <p class="text-neutral-text/70">
          Bagaimana kabarmu hari ini?
        </p>
      </div>

      <!-- Quick Actions -->
      <div class="grid md:grid-cols-2 gap-6 mb-8">
        <router-link to="/journal/new" class="card-hover flex items-center space-x-4">
          <div class="w-12 h-12 bg-sage/10 rounded-xl flex items-center justify-center">
            <PencilSquareIcon class="w-6 h-6 text-sage" />
          </div>
          <div>
            <h3 class="font-poppins font-semibold text-lg">Tulis Jurnal</h3>
            <p class="text-sm text-neutral-text/60">Refleksikan hari ini</p>
          </div>
        </router-link>

        <router-link to="/relax" class="card-hover flex items-center space-x-4">
          <div class="w-12 h-12 bg-peach/10 rounded-xl flex items-center justify-center">
            <SparklesIcon class="w-6 h-6 text-peach" />
          </div>
          <div>
            <h3 class="font-poppins font-semibold text-lg">Mode Relaksasi</h3>
            <p class="text-sm text-neutral-text/60">Tenangkan pikiran</p>
          </div>
        </router-link>
      </div>

      <!-- Latest Analysis & Recommendations -->
      <div class="grid lg:grid-cols-3 gap-6 mb-8">
        <!-- Burnout Score Card -->
        <div class="card animate-slide-up">
          <h3 class="font-poppins font-semibold text-lg mb-4">Skor Burnout Terkini</h3>
          
          <div v-if="journalStore.loading" class="text-center py-8">
            <p class="text-neutral-text/60">Memuat...</p>
          </div>
          
          <div v-else-if="journalStore.latestAnalysis" class="text-center">
            <div class="relative w-32 h-32 mx-auto mb-4">
              <svg class="transform -rotate-90 w-32 h-32">
                <circle
                  cx="64"
                  cy="64"
                  r="56"
                  stroke="currentColor"
                  stroke-width="8"
                  fill="transparent"
                  class="text-primary-200"
                />
                <circle
                  cx="64"
                  cy="64"
                  r="56"
                  stroke="currentColor"
                  stroke-width="8"
                  fill="transparent"
                  :class="getBurnoutColor(journalStore.latestAnalysis.burnout_score)"
                  :stroke-dasharray="circumference"
                  :stroke-dashoffset="circumference - (journalStore.latestAnalysis.burnout_score / 100) * circumference"
                  class="transition-all duration-1000"
                />
              </svg>
              <div class="absolute inset-0 flex items-center justify-center">
                <span class="text-3xl font-bold">{{ journalStore.latestAnalysis.burnout_score }}</span>
              </div>
            </div>
            
            <p class="text-sm text-neutral-text/70 mb-2">
              Level: <span class="font-semibold">{{ journalStore.latestAnalysis.burnout_level }}</span>
            </p>
            <p class="text-sm text-neutral-text/70">
              Stress: <span class="font-semibold capitalize">{{ journalStore.latestAnalysis.stress_level }}</span>
            </p>
          </div>
          
          <div v-else class="text-center py-8">
            <p class="text-neutral-text/60 mb-4">Belum ada data analisis</p>
            <router-link to="/journal/new" class="text-link hover:underline text-sm">
              Tulis jurnal pertamamu
            </router-link>
          </div>
        </div>

        <!-- Daily Affirmation -->
        <div class="lg:col-span-2 card animate-slide-up" style="animation-delay: 0.1s">
          <h3 class="font-poppins font-semibold text-lg mb-4 flex items-center">
            <SparklesIcon class="w-5 h-5 text-sage mr-2" />
            Kutipan Hari Ini
          </h3>
          
          <div v-if="affirmation" class="bg-lavender p-6 rounded-xl">
            <p class="text-lg text-neutral-text italic mb-3">
              "{{ affirmation.content }}"
            </p>
            <p v-if="affirmation.author" class="text-sm text-neutral-text/60">
              — {{ affirmation.author }}
            </p>
          </div>
          
          <div v-else class="bg-lavender p-6 rounded-xl">
            <p class="text-neutral-text/60">Memuat kutipan...</p>
          </div>
        </div>
      </div>

      <!-- Movie & Music Recommendations -->
      <div v-if="journalStore.latestAnalysis && (hasMovieRecommendations || hasMusicRecommendations)" class="mb-8 animate-slide-up" style="animation-delay: 0.15s">
        <!-- Movies Section -->
        <div v-if="hasMovieRecommendations" class="card mb-6">
          <h3 class="font-poppins font-semibold text-lg mb-4">Film Untukmu</h3>
          
          <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div
              v-for="(movie, index) in movieRecommendations"
              :key="index"
              class="p-4 bg-gradient-to-br from-primary-50 to-lavender rounded-xl border border-primary-200 hover:border-sage transition-all hover:shadow-md"
            >
              <h4 class="font-semibold text-lg mb-1">{{ movie.title }}</h4>
              <span class="inline-block px-2 py-1 bg-sage/10 text-sage text-xs rounded-full mb-2">
                {{ movie.genre }}
              </span>
              <p class="text-sm text-neutral-text/70">{{ movie.reason }}</p>
            </div>
          </div>
        </div>

        <!-- Music Section -->
        <div v-if="hasMusicRecommendations" class="card">
          <h3 class="font-poppins font-semibold text-lg mb-4">Musik Untukmu</h3>
          
          <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div
              v-for="(music, index) in musicRecommendations"
              :key="index"
              class="p-4 bg-gradient-to-br from-primary-50 to-peach/20 rounded-xl border border-primary-200 hover:border-peach transition-all hover:shadow-md"
            >
              <h4 class="font-semibold text-lg mb-1">{{ music.track }}</h4>
              <p class="text-sm text-neutral-text/80 mb-1">{{ music.artist }}</p>
              <span class="inline-block px-2 py-1 bg-peach/10 text-peach text-xs rounded-full">
                {{ music.genre }}
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Recommendations -->
      <div v-if="recommendations.length > 0" class="card mb-8 animate-slide-up" style="animation-delay: 0.2s">
        <h3 class="font-poppins font-semibold text-lg mb-4">Rekomendasi Untukmu</h3>
        
        <div class="grid md:grid-cols-2 gap-4">
          <div
            v-for="rec in recommendations"
            :key="rec.id"
            class="p-4 bg-primary-50 rounded-xl border border-primary-200 hover:border-sage transition-colors"
          >
            <h4 class="font-semibold mb-2">{{ rec.title }}</h4>
            <p class="text-sm text-neutral-text/70">{{ rec.content }}</p>
            <span class="inline-block mt-2 px-3 py-1 bg-sage/10 text-sage text-xs rounded-full">
              {{ rec.category }}
            </span>
          </div>
        </div>
      </div>

      <!-- Weekly Trend Chart -->
      <div v-if="journalStore.weeklyTrend" class="card animate-slide-up" style="animation-delay: 0.3s">
        <h3 class="font-poppins font-semibold text-lg mb-4">Tren Burnout Mingguan</h3>
        <BurnoutChart :trend-data="journalStore.weeklyTrend.trend" />
        
        <div class="grid grid-cols-3 gap-4 mt-6 pt-6 border-t border-primary-200">
          <div class="text-center">
            <p class="text-2xl font-bold text-neutral-text">
              {{ journalStore.weeklyTrend.summary.average_burnout }}
            </p>
            <p class="text-sm text-neutral-text/60">Rata-rata</p>
          </div>
          <div class="text-center">
            <p class="text-2xl font-bold text-status-alert">
              {{ journalStore.weeklyTrend.summary.highest_burnout }}
            </p>
            <p class="text-sm text-neutral-text/60">Tertinggi</p>
          </div>
          <div class="text-center">
            <p class="text-2xl font-bold text-status-positive">
              {{ journalStore.weeklyTrend.summary.lowest_burnout }}
            </p>
            <p class="text-sm text-neutral-text/60">Terendah</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useJournalStore } from '@/stores/journal'
import { recommendationAPI } from '@/api'
import NavBar from '@/components/NavBar.vue'
import BurnoutChart from '@/components/BurnoutChart.vue'
import { PencilSquareIcon, SparklesIcon } from '@heroicons/vue/24/outline'

const authStore = useAuthStore()
const journalStore = useJournalStore()

const affirmation = ref(null)
const recommendations = ref([])
const circumference = 2 * Math.PI * 56

onMounted(async () => {
  // Fetch latest analysis
  try {
    await journalStore.fetchLatestAnalysis()
  } catch (error) {
    // No analysis yet
  }
  
  // Fetch weekly trend
  try {
    await journalStore.fetchWeeklyTrend()
  } catch (error) {
    // No trend data yet
  }
  
  // Fetch recommendations and affirmation
  try {
    const recResponse = await recommendationAPI.getRecommendations()
    recommendations.value = recResponse.data.recommendations
    affirmation.value = recResponse.data.affirmation
  } catch (error) {
    console.error('Error fetching recommendations:', error)
  }
  
  // Fetch daily affirmation if not loaded
  if (!affirmation.value) {
    try {
      const affResponse = await recommendationAPI.getDailyAffirmation()
      affirmation.value = affResponse.data
    } catch (error) {
      console.error('Error fetching affirmation:', error)
    }
  }
})

const getBurnoutColor = (score) => {
  if (score < 30) return 'text-status-positive'
  if (score < 50) return 'text-peach'
  if (score < 70) return 'text-status-warning'
  return 'text-status-alert'
}

const movieRecommendations = computed(() => {
  if (!journalStore.latestAnalysis?.movie_recommendations) return []
  try {
    const recs = typeof journalStore.latestAnalysis.movie_recommendations === 'string'
      ? JSON.parse(journalStore.latestAnalysis.movie_recommendations)
      : journalStore.latestAnalysis.movie_recommendations
    return Array.isArray(recs) ? recs : []
  } catch (error) {
    return []
  }
})

const musicRecommendations = computed(() => {
  if (!journalStore.latestAnalysis?.music_recommendations) return []
  try {
    const recs = typeof journalStore.latestAnalysis.music_recommendations === 'string'
      ? JSON.parse(journalStore.latestAnalysis.music_recommendations)
      : journalStore.latestAnalysis.music_recommendations
    return Array.isArray(recs) ? recs : []
  } catch (error) {
    return []
  }
})

const hasMovieRecommendations = computed(() => movieRecommendations.value.length > 0)
const hasMusicRecommendations = computed(() => musicRecommendations.value.length > 0)
</script>
