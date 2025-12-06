<template>
  <div class="min-h-screen bg-primary-50">
    <NavBar />
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="mb-8">
        <router-link to="/dashboard" class="text-sage hover:text-sage-dark flex items-center mb-4">
          <ArrowLeftIcon class="w-5 h-5 mr-2" />
          Kembali ke Dashboard
        </router-link>
        
        <h1 class="text-3xl font-poppins font-bold text-neutral-text mb-2">
          Tulis Jurnal
        </h1>
        <p class="text-neutral-text/70">
          Ekspresikan perasaan dan pikiranmu dengan bebas. Ruang ini aman untukmu.
        </p>
      </div>

      <form @submit.prevent="handleSubmit" class="card animate-fade-in">
        <!-- Journal Content -->
        <div class="mb-6">
          <label class="block text-sm font-medium text-neutral-text mb-2">
            Ceritakan Hari Ini <span class="text-status-alert">*</span>
          </label>
          <textarea
            v-model="form.content"
            rows="10"
            required
            minlength="50"
            class="input resize-none"
            placeholder="Tulis apa yang kamu rasakan hari ini... (minimal 50 karakter)"
          ></textarea>
          <p class="text-xs text-neutral-text/60 mt-1">
            {{ form.content.length }} karakter
          </p>
        </div>

        <!-- Mood Rating -->
        <div class="mb-6">
          <label class="block text-sm font-medium text-neutral-text mb-3">
            Mood Hari Ini <span class="text-status-alert">*</span>
          </label>
          <div class="flex justify-between items-center space-x-2">
            <button
              v-for="mood in 5"
              :key="mood"
              type="button"
              @click="form.mood_rating = mood"
              :class="[
                'flex-1 py-4 rounded-xl border-2 transition-all',
                form.mood_rating === mood
                  ? 'border-sage bg-sage/10 scale-105'
                  : 'border-primary-300 hover:border-sage/50'
              ]"
            >
              <span class="text-2xl">{{ getMoodEmoji(mood) }}</span>
              <p class="text-xs mt-1 text-neutral-text/70">{{ getMoodLabel(mood) }}</p>
            </button>
          </div>
        </div>

        <!-- Sleep Hours -->
        <div class="mb-6">
          <label for="sleep_hours" class="block text-sm font-medium text-neutral-text mb-2">
            Jam Tidur Semalam <span class="text-status-alert">*</span>
          </label>
          <div class="flex items-center space-x-4">
            <input
              id="sleep_hours"
              v-model.number="form.sleep_hours"
              type="number"
              step="0.5"
              min="0"
              max="24"
              required
              class="input flex-1"
              placeholder="7.5"
            />
            <span class="text-neutral-text/60">jam</span>
          </div>
        </div>

        <!-- Task Count -->
        <div class="mb-6">
          <label for="task_count" class="block text-sm font-medium text-neutral-text mb-2">
            Jumlah Tugas/Deadline <span class="text-status-alert">*</span>
          </label>
          <input
            id="task_count"
            v-model.number="form.task_count"
            type="number"
            min="0"
            required
            class="input"
            placeholder="5"
          />
        </div>

        <!-- Journal Date -->
        <div class="mb-6">
          <label for="journal_date" class="block text-sm font-medium text-neutral-text mb-2">
            Tanggal Jurnal
          </label>
          <input
            id="journal_date"
            v-model="form.journal_date"
            type="date"
            class="input"
          />
          <p class="text-xs text-neutral-text/60 mt-1">
            Kosongkan untuk hari ini
          </p>
        </div>

        <!-- Error Message -->
        <div v-if="journalStore.error" class="mb-6 p-4 bg-status-alert/10 border border-status-alert rounded-xl">
          <p class="text-sm text-status-alert">{{ journalStore.error }}</p>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end space-x-4">
          <router-link to="/dashboard" class="btn-outline">
            Batal
          </router-link>
          <button
            type="submit"
            :disabled="journalStore.loading"
            class="btn-primary"
          >
            <span v-if="journalStore.loading">Menyimpan...</span>
            <span v-else>Simpan & Analisis</span>
          </button>
        </div>
      </form>

      <!-- Info Box -->
      <div class="mt-6 p-6 bg-lavender rounded-xl">
        <div class="flex items-start space-x-3">
          <InformationCircleIcon class="w-6 h-6 text-sage flex-shrink-0 mt-0.5" />
          <div>
            <p class="text-sm text-neutral-text mb-2">
              <strong>Catatan:</strong> Jurnalmu akan dianalisis oleh AI untuk mendeteksi emosi, 
              sentimen, dan tingkat burnout. Proses ini membutuhkan waktu beberapa detik hingga menit.
            </p>
            <p class="text-sm text-neutral-text/70">
              Semua data pribadimu aman dan dapat dihapus kapan saja.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive } from 'vue'
import { useRouter } from 'vue-router'
import { useJournalStore } from '@/stores/journal'
import NavBar from '@/components/NavBar.vue'
import { ArrowLeftIcon, InformationCircleIcon } from '@heroicons/vue/24/outline'

const router = useRouter()
const journalStore = useJournalStore()

const form = reactive({
  content: '',
  mood_rating: 3,
  sleep_hours: 7,
  task_count: 0,
  journal_date: ''
})

const getMoodEmoji = (mood) => {
  const emojis = ['😢', '😔', '😐', '🙂', '😊']
  return emojis[mood - 1]
}

const getMoodLabel = (mood) => {
  const labels = ['Buruk', 'Kurang', 'Biasa', 'Baik', 'Sangat Baik']
  return labels[mood - 1]
}

const handleSubmit = async () => {
  try {
    await journalStore.createJournal(form)
    
    // Show success message and redirect
    alert('Jurnal berhasil disimpan! Analisis AI sedang diproses. Cek dashboard dalam beberapa saat.')
    router.push('/dashboard')
  } catch (error) {
    // Error handled by store
  }
}
</script>
