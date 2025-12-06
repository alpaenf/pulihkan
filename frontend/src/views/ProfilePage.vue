<template>
  <div class="min-h-screen bg-primary-50">
    <NavBar />
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <h1 class="text-3xl font-poppins font-bold text-neutral-text mb-8">
        Profil Saya
      </h1>

      <!-- User Info Card -->
      <div class="card mb-6 animate-fade-in">
        <div class="flex items-start space-x-6">
          <!-- Profile Picture -->
          <div class="relative">
            <div v-if="!profilePicture" class="w-24 h-24 bg-sage rounded-full flex items-center justify-center text-white text-3xl font-bold">
              {{ getUserInitials() }}
            </div>
            <img v-else :src="profilePicture" alt="Profile" class="w-24 h-24 rounded-full object-cover border-4 border-sage/20" />
            
            <label class="absolute bottom-0 right-0 w-8 h-8 bg-sage rounded-full flex items-center justify-center cursor-pointer hover:bg-sage-dark transition-colors shadow-lg">
              <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              <input
                type="file"
                @change="handleFileUpload"
                accept="image/*"
                class="hidden"
              />
            </label>
          </div>
          
          <div class="flex-1">
            <h2 class="text-2xl font-poppins font-semibold mb-2">
              {{ authStore.user?.name }}
            </h2>
            <p class="text-neutral-text/60 mb-1">{{ authStore.user?.email }}</p>
            
            <div v-if="authStore.user?.university" class="text-sm text-neutral-text/70 space-y-1 mt-3">
              <p class="flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                </svg>
                <span>{{ authStore.user.university }}</span>
              </p>
              <p v-if="authStore.user.major" class="flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span>{{ authStore.user.major }}</span>
              </p>
              <p v-if="authStore.user.semester" class="flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Semester {{ authStore.user.semester }}</span>
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Statistics -->
      <div class="grid md:grid-cols-3 gap-6 mb-6">
        <div class="card text-center animate-slide-up">
          <p class="text-3xl font-bold text-sage mb-2">{{ stats.totalJournals }}</p>
          <p class="text-sm text-neutral-text/60">Total Jurnal</p>
        </div>
        
        <div class="card text-center animate-slide-up" style="animation-delay: 0.1s">
          <p class="text-3xl font-bold text-peach mb-2">{{ stats.averageBurnout }}</p>
          <p class="text-sm text-neutral-text/60">Rata-rata Burnout</p>
        </div>
        
        <div class="card text-center animate-slide-up" style="animation-delay: 0.2s">
          <p class="text-3xl font-bold text-neutral-text mb-2">{{ stats.daysActive }}</p>
          <p class="text-sm text-neutral-text/60">Hari Aktif</p>
        </div>
      </div>

      <!-- Privacy Section -->
      <div class="card mb-6 animate-slide-up" style="animation-delay: 0.3s">
        <h3 class="text-xl font-poppins font-semibold mb-4">Privasi & Data</h3>
        
        <div class="bg-lavender p-6 rounded-xl mb-6">
          <div class="flex items-start space-x-3">
            <ShieldCheckIcon class="w-6 h-6 text-sage flex-shrink-0 mt-0.5" />
            <div>
              <p class="text-sm text-neutral-text mb-2">
                <strong>Data Pribadi Aman:</strong> Semua jurnalmu terenkripsi dan hanya bisa diakses olehmu.
              </p>
              <p class="text-sm text-neutral-text/70">
                Admin hanya bisa melihat statistik umum tanpa informasi identitas atau konten personal.
              </p>
            </div>
          </div>
        </div>

        <div class="border-t border-primary-200 pt-6">
          <h4 class="font-semibold mb-3 text-status-alert">Zona Bahaya</h4>
          <p class="text-sm text-neutral-text/70 mb-4">
            Hapus semua data pribadi termasuk jurnal, hasil analisis, dan akun. Tindakan ini tidak dapat dibatalkan.
          </p>
          
          <button
            @click="showDeleteModal = true"
            class="btn bg-status-alert hover:bg-status-alert/90 text-white"
          >
            Hapus Akun & Semua Data
          </button>
        </div>
      </div>

      <!-- Info Box -->
      <div class="p-6 bg-white border border-sage/20 rounded-xl">
        <h3 class="font-poppins font-semibold mb-3">Tentang Pulihkan</h3>
        <p class="text-sm text-neutral-text/70 mb-2">
          Pulihkan adalah ruang aman digital untuk mahasiswa yang mengalami burnout. 
          Kami menggunakan AI untuk membantu kamu mengenali pola dan memberikan saran pemulihan.
        </p>
        <p class="text-sm text-neutral-text/70">
          Jika kamu merasa perlu bantuan profesional, jangan ragu untuk menghubungi 
          psikolog atau konselor kampus. Kesehatan mentalmu adalah prioritas.
        </p>
      </div>
    </div>

    <!-- Delete Account Modal -->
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
                <DialogTitle class="text-lg font-poppins font-semibold mb-4 text-status-alert">
                  Konfirmasi Penghapusan Akun
                </DialogTitle>
                
                <div class="mb-6">
                  <p class="text-neutral-text mb-4">
                    Apakah kamu yakin ingin menghapus akunmu? Semua data berikut akan dihapus permanen:
                  </p>
                  <ul class="text-sm text-neutral-text/70 space-y-1 list-disc list-inside">
                    <li>Semua jurnal harian</li>
                    <li>Hasil analisis AI</li>
                    <li>Riwayat burnout</li>
                    <li>Data profil</li>
                  </ul>
                  <p class="text-sm text-status-alert mt-4 font-semibold">
                    Tindakan ini tidak dapat dibatalkan!
                  </p>
                </div>

                <div class="mb-6">
                  <label class="block text-sm font-medium text-neutral-text mb-2">
                    Ketik <strong>"HAPUS"</strong> untuk konfirmasi:
                  </label>
                  <input
                    v-model="deleteConfirmation"
                    type="text"
                    class="input"
                    placeholder="HAPUS"
                  />
                </div>

                <div class="flex justify-end space-x-4">
                  <button @click="showDeleteModal = false" class="btn-outline">
                    Batal
                  </button>
                  <button
                    @click="handleDeleteAccount"
                    :disabled="deleteConfirmation !== 'HAPUS' || authStore.loading"
                    :class="[
                      'btn text-white',
                      deleteConfirmation === 'HAPUS' && !authStore.loading
                        ? 'bg-status-alert hover:bg-status-alert/90'
                        : 'bg-neutral-text/30 cursor-not-allowed'
                    ]"
                  >
                    {{ authStore.loading ? 'Menghapus...' : 'Hapus Permanen' }}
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
import { ref, reactive, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { journalAPI, analysisAPI } from '@/api'
import NavBar from '@/components/NavBar.vue'
import { ShieldCheckIcon } from '@heroicons/vue/24/outline'
import {
  TransitionRoot,
  TransitionChild,
  Dialog,
  DialogPanel,
  DialogTitle
} from '@headlessui/vue'

const authStore = useAuthStore()
const showDeleteModal = ref(false)
const deleteConfirmation = ref('')
const profilePicture = ref(localStorage.getItem('profilePicture') || '')

const stats = reactive({
  totalJournals: 0,
  averageBurnout: 0,
  daysActive: 0
})

onMounted(async () => {
  // Fetch user statistics
  try {
    const journalsResponse = await journalAPI.getAll()
    stats.totalJournals = journalsResponse.data.total || 0
    
    const trendResponse = await analysisAPI.getWeeklyTrend()
    stats.averageBurnout = trendResponse.data.summary.average_burnout || 0
    stats.daysActive = trendResponse.data.summary.total_entries || 0
  } catch (error) {
    console.error('Error fetching stats:', error)
  }
})

const handleFileUpload = (event) => {
  const file = event.target.files[0]
  if (!file) return

  // Validate file type
  if (!file.type.startsWith('image/')) {
    alert('File harus berupa gambar')
    return
  }

  // Validate file size (max 2MB)
  if (file.size > 2 * 1024 * 1024) {
    alert('Ukuran file maksimal 2MB')
    return
  }

  // Convert to base64 and store in localStorage
  const reader = new FileReader()
  reader.onload = (e) => {
    profilePicture.value = e.target.result
    localStorage.setItem('profilePicture', e.target.result)
  }
  reader.readAsDataURL(file)
}

const getUserInitials = () => {
  const name = authStore.user?.name || ''
  return name
    .split(' ')
    .map(word => word[0])
    .join('')
    .toUpperCase()
    .slice(0, 2)
}

const handleDeleteAccount = async () => {
  if (deleteConfirmation.value !== 'HAPUS') return
  
  try {
    await authStore.deleteAccount()
  } catch (error) {
    alert('Gagal menghapus akun. Silakan coba lagi.')
  }
}
</script>
