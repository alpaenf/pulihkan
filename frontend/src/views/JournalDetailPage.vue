<template>
  <div class="min-h-screen bg-primary-50">
    <NavBar />
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="mb-8">
        <h1 class="text-3xl font-poppins font-bold text-neutral-text mb-2">
          Detail Jurnal
        </h1>
      </div>

      <!-- Loading -->
      <div v-if="journalStore.loading" class="card text-center py-12">
        <p class="text-neutral-text/60">Memuat...</p>
      </div>

      <!-- Journal Detail -->
      <div v-else-if="journalStore.currentJournal" class="space-y-6">
        <!-- Journal Content -->
        <div class="card animate-fade-in">
          <div class="flex items-center justify-between mb-4">
            <span class="text-neutral-text/60">
              {{ formatDate(journalStore.currentJournal.journal_date) }}
            </span>
            <span class="text-3xl">{{ getMoodEmoji(journalStore.currentJournal.mood_rating) }}</span>
          </div>

          <div class="prose prose-lg max-w-none">
            <p class="text-neutral-text whitespace-pre-wrap">
              {{ journalStore.currentJournal.content }}
            </p>
          </div>

          <div class="mt-6 pt-6 border-t border-primary-200 grid grid-cols-3 gap-4">
            <div>
              <p class="text-sm text-neutral-text/60 mb-1">Jam Tidur</p>
              <p class="text-xl font-semibold">{{ journalStore.currentJournal.sleep_hours }}h</p>
            </div>
            <div>
              <p class="text-sm text-neutral-text/60 mb-1">Jumlah Tugas</p>
              <p class="text-xl font-semibold">{{ journalStore.currentJournal.task_count }}</p>
            </div>
            <div>
              <p class="text-sm text-neutral-text/60 mb-1">Mood Rating</p>
              <p class="text-xl font-semibold">{{ journalStore.currentJournal.mood_rating }}/5</p>
            </div>
          </div>
        </div>

        <!-- AI Analysis Result -->
        <div v-if="journalStore.currentJournal.ai_result" class="card animate-slide-up">
          <h2 class="text-xl font-poppins font-semibold mb-6">Hasil Analisis AI</h2>

          <!-- Burnout Score -->
          <div class="mb-6 p-6 bg-lavender rounded-xl">
            <div class="flex items-center justify-between mb-2">
              <span class="text-sm font-medium">Skor Burnout</span>
              <span class="text-3xl font-bold">
                {{ journalStore.currentJournal.ai_result.burnout_score }}
              </span>
            </div>
            <div class="w-full bg-primary-200 rounded-full h-3">
              <div
                :class="[
                  'h-3 rounded-full transition-all',
                  getBurnoutColor(journalStore.currentJournal.ai_result.burnout_score)
                ]"
                :style="{ width: `${journalStore.currentJournal.ai_result.burnout_score}%` }"
              ></div>
            </div>
            <p class="text-sm text-neutral-text/70 mt-2">
              Level: <span class="font-semibold">{{ journalStore.currentJournal.ai_result.burnout_level }}</span>
            </p>
          </div>

          <!-- Emotions & Sentiment -->
          <div class="grid md:grid-cols-2 gap-6 mb-6">
            <div>
              <h3 class="font-semibold mb-3">Emosi Terdeteksi</h3>
              <div class="space-y-2">
                <div
                  v-for="(score, emotion) in emotionScores"
                  :key="emotion"
                  class="flex items-center justify-between"
                >
                  <span class="text-sm capitalize">{{ emotion }}</span>
                  <span class="text-sm font-medium">{{ Math.round(score) }}%</span>
                </div>
                <p v-if="Object.keys(emotionScores).length === 0" class="text-sm text-neutral-text/60">
                  Tidak ada data emosi
                </p>
              </div>
            </div>

            <div>
              <h3 class="font-semibold mb-3">Analisis Sentimen</h3>
              <div class="p-4 bg-primary-50 rounded-xl">
                <p class="text-sm text-neutral-text/70 mb-2">Emosi Dominan</p>
                <p class="text-lg font-semibold capitalize mb-3">
                  {{ journalStore.currentJournal.ai_result.dominant_emotion }}
                </p>
                <p class="text-sm text-neutral-text/70 mb-2">Sentimen</p>
                <p class="text-lg font-semibold capitalize mb-3">
                  {{ journalStore.currentJournal.ai_result.sentiment_label }}
                </p>
                <p class="text-sm text-neutral-text/70 mb-2">Tingkat Stress</p>
                <p class="text-lg font-semibold capitalize">
                  {{ journalStore.currentJournal.ai_result.stress_level }}
                </p>
              </div>
            </div>
          </div>

          <!-- AI Summary -->
          <div class="p-6 bg-lavender rounded-xl">
            <h3 class="font-semibold mb-3">Ringkasan AI</h3>
            <p class="text-neutral-text">
              {{ journalStore.currentJournal.ai_result.ai_summary }}
            </p>
          </div>

          <!-- Movie & Music Recommendations -->
          <div v-if="hasMovieRecommendations || hasMusicRecommendations" class="mt-6">
            <!-- Movies Section -->
            <div v-if="hasMovieRecommendations" class="mb-6">
              <h3 class="font-semibold mb-3">Film Untukmu</h3>
              <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div
                  v-for="(movie, index) in movieRecommendations"
                  :key="index"
                  class="p-4 bg-gradient-to-br from-primary-50 to-lavender rounded-xl border border-primary-200 hover:border-sage transition-all"
                >
                  <h4 class="font-semibold text-base mb-1">{{ movie.title }}</h4>
                  <span class="inline-block px-2 py-1 bg-sage/10 text-sage text-xs rounded-full mb-2">
                    {{ movie.genre }}
                  </span>
                  <p class="text-xs text-neutral-text/70">{{ movie.reason }}</p>
                </div>
              </div>
            </div>

            <!-- Music Section -->
            <div v-if="hasMusicRecommendations">
              <h3 class="font-semibold mb-3">Musik Untukmu</h3>
              <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div
                  v-for="(music, index) in musicRecommendations"
                  :key="index"
                  class="p-4 bg-gradient-to-br from-primary-50 to-peach/20 rounded-xl border border-primary-200 hover:border-peach transition-all"
                >
                  <h4 class="font-semibold text-base mb-1">{{ music.track }}</h4>
                  <p class="text-sm text-neutral-text/80 mb-1">{{ music.artist }}</p>
                  <span class="inline-block px-2 py-1 bg-peach/10 text-peach text-xs rounded-full">
                    {{ music.genre }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Analysis Pending -->
        <div v-else class="card text-center py-8">
          <p class="text-neutral-text/60 mb-2">Analisis AI sedang diproses...</p>
          <p class="text-sm text-neutral-text/50">Refresh halaman dalam beberapa saat</p>
        </div>

        <!-- Actions -->
        <div class="flex justify-between items-center">
          <router-link to="/history" class="btn-outline">
            Kembali ke Riwayat
          </router-link>
          <div class="flex space-x-3">
            <button
              v-if="!isShared"
              @click="shareToCommunity"
              :disabled="sharingLoading"
              class="px-6 py-2 bg-gradient-to-r from-purple-500 to-indigo-600 text-white rounded-xl hover:from-purple-600 hover:to-indigo-700 disabled:opacity-50 transition-all"
            >
              {{ sharingLoading ? 'Membagikan...' : 'Bagikan ke Komunitas' }}
            </button>
            <span
              v-else
              class="px-6 py-2 bg-green-100 text-green-700 rounded-xl flex items-center space-x-2"
            >
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
              <span>Sudah Dibagikan</span>
            </span>
            <router-link to="/dashboard" class="btn-primary">
              Ke Dashboard
            </router-link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import { useJournalStore } from '@/stores/journal'
import { communityAPI } from '@/api'
import NavBar from '@/components/NavBar.vue'

const route = useRoute()
const journalStore = useJournalStore()
const isShared = ref(false)
const sharingLoading = ref(false)

onMounted(async () => {
  await journalStore.fetchJournal(route.params.id)
  await checkIfShared()
})

const checkIfShared = async () => {
  try {
    const response = await communityAPI.checkShared(route.params.id)
    isShared.value = response.data.is_shared
  } catch (error) {
    console.error('Error checking shared status:', error)
  }
}

const shareToCommunity = async () => {
  try {
    sharingLoading.value = true
    await communityAPI.shareStory({ journal_id: route.params.id })
    isShared.value = true
    alert('Cerita berhasil dibagikan ke komunitas!')
  } catch (error) {
    console.error('Error sharing to community:', error)
    alert('Gagal membagikan cerita')
  } finally {
    sharingLoading.value = false
  }
}

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('id-ID', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

const getMoodEmoji = (mood) => {
  const emojis = ['😢', '😔', '😐', '🙂', '😊']
  return emojis[mood - 1]
}

const getBurnoutColor = (score) => {
  if (score < 30) return 'bg-status-positive'
  if (score < 50) return 'bg-peach'
  if (score < 70) return 'bg-status-warning'
  return 'bg-status-alert'
}

const emotionScores = computed(() => {
  const aiResult = journalStore.currentJournal?.ai_result
  if (!aiResult?.emotion_scores) return {}
  try {
    const scores = typeof aiResult.emotion_scores === 'string'
      ? JSON.parse(aiResult.emotion_scores)
      : aiResult.emotion_scores
    return scores && typeof scores === 'object' ? scores : {}
  } catch (error) {
    return {}
  }
})

const movieRecommendations = computed(() => {
  const aiResult = journalStore.currentJournal?.ai_result
  if (!aiResult?.movie_recommendations) return []
  try {
    const recs = typeof aiResult.movie_recommendations === 'string'
      ? JSON.parse(aiResult.movie_recommendations)
      : aiResult.movie_recommendations
    return Array.isArray(recs) ? recs : []
  } catch (error) {
    return []
  }
})

const musicRecommendations = computed(() => {
  const aiResult = journalStore.currentJournal?.ai_result
  if (!aiResult?.music_recommendations) return []
  try {
    const recs = typeof aiResult.music_recommendations === 'string'
      ? JSON.parse(aiResult.music_recommendations)
      : aiResult.music_recommendations
    return Array.isArray(recs) ? recs : []
  } catch (error) {
    return []
  }
})

const hasMovieRecommendations = computed(() => movieRecommendations.value.length > 0)
const hasMusicRecommendations = computed(() => musicRecommendations.value.length > 0)
</script>
