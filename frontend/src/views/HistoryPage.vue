<template>
  <div class="min-h-screen bg-primary-50">
    <NavBar />
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <h1 class="text-3xl font-poppins font-bold text-neutral-text mb-8">
        Riwayat Jurnal
      </h1>

      <!-- Loading State -->
      <div v-if="journalStore.loading" class="text-center py-12">
        <p class="text-neutral-text/60">Memuat riwayat...</p>
      </div>

      <!-- Empty State -->
      <div v-else-if="journalStore.journals.length === 0" class="card text-center py-12">
        <DocumentTextIcon class="w-16 h-16 text-neutral-text/30 mx-auto mb-4" />
        <p class="text-neutral-text/60 mb-6">Belum ada jurnal tersimpan</p>
        <router-link to="/journal/new" class="btn-primary">
          Tulis Jurnal Pertama
        </router-link>
      </div>

      <!-- Journal List -->
      <div v-else class="grid gap-6">
        <div
          v-for="journal in journalStore.journals"
          :key="journal.id"
          class="card-hover animate-slide-up"
        >
          <div class="flex items-start justify-between">
            <div class="flex-1">
              <div class="flex items-center space-x-3 mb-3">
                <span class="text-sm text-neutral-text/60">
                  {{ formatDate(journal.journal_date) }}
                </span>
                <span class="text-2xl">{{ getMoodEmoji(journal.mood_rating) }}</span>
                
                <!-- Burnout Score Badge -->
                <span
                  v-if="journal.ai_result"
                  :class="[
                    'px-3 py-1 rounded-full text-sm font-medium',
                    getBurnoutBadgeClass(journal.ai_result.burnout_score)
                  ]"
                >
                  Burnout: {{ journal.ai_result.burnout_score }}
                </span>
              </div>

              <p class="text-neutral-text line-clamp-3 mb-3">
                {{ journal.content }}
              </p>

              <div class="flex items-center space-x-4 text-sm text-neutral-text/60">
                <span>💤 {{ journal.sleep_hours }}h</span>
                <span>📝 {{ journal.task_count }} tugas</span>
                <span v-if="journal.ai_result" class="capitalize">
                  😌 {{ journal.ai_result.dominant_emotion }}
                </span>
              </div>
            </div>

            <div class="flex flex-col space-y-2 ml-4">
              <router-link
                :to="`/journal/${journal.id}`"
                class="text-link hover:underline text-sm"
              >
                Lihat Detail
              </router-link>
              <button
                @click="confirmDelete(journal)"
                class="text-status-alert hover:underline text-sm"
              >
                Hapus
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <TransitionRoot appear :show="showDeleteModal" as="template">
      <Dialog as="div" @close="showDeleteModal = false" class="relative z-50">
        <TransitionChild
          as="template"
          enter="duration-300 ease-out"
          enter-from="opacity-0"
          enter-to="opacity-100"
          leave="duration-200 ease-in"
          leave-from="opacity-100"
          leave-to="opacity-0"
        >
          <div class="fixed inset-0 bg-black/25" />
        </TransitionChild>

        <div class="fixed inset-0 overflow-y-auto">
          <div class="flex min-h-full items-center justify-center p-4">
            <TransitionChild
              as="template"
              enter="duration-300 ease-out"
              enter-from="opacity-0 scale-95"
              enter-to="opacity-100 scale-100"
              leave="duration-200 ease-in"
              leave-from="opacity-100 scale-100"
              leave-to="opacity-0 scale-95"
            >
              <DialogPanel class="card max-w-md">
                <DialogTitle class="text-lg font-poppins font-semibold mb-4">
                  Hapus Jurnal?
                </DialogTitle>
                <p class="text-neutral-text/70 mb-6">
                  Jurnal dan hasil analisisnya akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.
                </p>
                <div class="flex justify-end space-x-4">
                  <button @click="showDeleteModal = false" class="btn-outline">
                    Batal
                  </button>
                  <button @click="handleDelete" class="btn bg-status-alert hover:bg-status-alert/90 text-white">
                    Hapus
                  </button>
                </div>
              </DialogPanel>
            </TransitionChild>
          </div>
        </div>
      </Dialog>
    </TransitionRoot>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useJournalStore } from '@/stores/journal'
import NavBar from '@/components/NavBar.vue'
import { DocumentTextIcon } from '@heroicons/vue/24/outline'
import {
  TransitionRoot,
  TransitionChild,
  Dialog,
  DialogPanel,
  DialogTitle
} from '@headlessui/vue'

const journalStore = useJournalStore()
const showDeleteModal = ref(false)
const journalToDelete = ref(null)

onMounted(() => {
  journalStore.fetchJournals()
})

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

const getBurnoutBadgeClass = (score) => {
  if (score < 30) return 'bg-status-positive/10 text-status-positive'
  if (score < 50) return 'bg-peach/10 text-peach-dark'
  if (score < 70) return 'bg-status-warning/10 text-status-warning'
  return 'bg-status-alert/10 text-status-alert'
}

const confirmDelete = (journal) => {
  journalToDelete.value = journal
  showDeleteModal.value = true
}

const handleDelete = async () => {
  if (journalToDelete.value) {
    try {
      await journalStore.deleteJournal(journalToDelete.value.id)
      showDeleteModal.value = false
      journalToDelete.value = null
    } catch (error) {
      alert('Gagal menghapus jurnal')
    }
  }
}
</script>
