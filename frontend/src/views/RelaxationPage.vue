<template>
  <div class="min-h-screen bg-gradient-to-b from-blue-50 via-blue-100 to-blue-200">
    <NavBar />
    
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">⛵ Journey to Calm</h1>
        <p class="text-gray-600">Perjalanan Pemulihanmu Menuju Ketenangan</p>
      </div>

      <!-- Progress Stats -->
      <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h2 class="text-2xl font-bold text-gray-800">Posisi Kapalmu</h2>
            <p class="text-gray-600">Pulau {{ currentIsland }} dari 10</p>
          </div>
          <div class="text-5xl">{{ islands[currentIsland - 1]?.emoji }}</div>
        </div>
        
        <!-- Progress Bar -->
        <div class="w-full bg-gray-200 rounded-full h-4 mb-2">
          <div 
            class="bg-gradient-to-r from-sage to-sage-dark h-4 rounded-full transition-all duration-500"
            :style="{ width: `${(currentIsland / 10) * 100}%` }"
          ></div>
        </div>
        <p class="text-sm text-gray-600 text-right">{{ currentIsland * 10 }}% menuju ketenangan</p>
      </div>

      <!-- Current Island Card -->
      <div class="bg-white rounded-2xl shadow-lg p-8 mb-8 animate-fade-in">
        <div class="text-center mb-6">
          <div class="text-8xl mb-4">{{ islands[currentIsland - 1]?.emoji }}</div>
          <h2 class="text-3xl font-bold text-gray-800 mb-2">
            {{ islands[currentIsland - 1]?.name }}
          </h2>
          <p class="text-gray-600 text-lg">
            {{ islands[currentIsland - 1]?.description }}
          </p>
        </div>

        <!-- Affirmation Box -->
        <div class="bg-gradient-to-r from-sage/10 to-sage-dark/10 rounded-xl p-6 mb-6">
          <p class="text-xl text-gray-800 italic text-center">
            "{{ islands[currentIsland - 1]?.affirmation }}"
          </p>
        </div>

        <!-- Mission -->
        <div class="bg-blue-50 rounded-xl p-6 mb-6">
          <h3 class="font-bold text-gray-800 mb-3 flex items-center">
            <span class="text-2xl mr-2">🎯</span>
            Misi Pulau Ini:
          </h3>
          <p class="text-gray-700">{{ islands[currentIsland - 1]?.mission }}</p>
        </div>

        <!-- Action Buttons -->
        <div class="grid md:grid-cols-3 gap-4">
          <button
            @click="completeAction('journal')"
            :disabled="todayActions.journal"
            class="btn-action"
            :class="todayActions.journal ? 'opacity-50 cursor-not-allowed' : 'hover:scale-105'"
          >
            <span class="text-3xl mb-2">📝</span>
            <span class="font-semibold">Tulis Jurnal</span>
            <span class="text-xs text-gray-600">+1 Langkah</span>
            <span v-if="todayActions.journal" class="text-xs text-green-600">✓ Selesai</span>
          </button>

          <button
            @click="completeAction('rest')"
            :disabled="todayActions.rest"
            class="btn-action"
            :class="todayActions.rest ? 'opacity-50 cursor-not-allowed' : 'hover:scale-105'"
          >
            <span class="text-3xl mb-2">😴</span>
            <span class="font-semibold">Istirahat Cukup</span>
            <span class="text-xs text-gray-600">Tidur 7+ jam</span>
            <span v-if="todayActions.rest" class="text-xs text-green-600">✓ Selesai</span>
          </button>

          <button
            @click="completeAction('reflect')"
            :disabled="todayActions.reflect"
            class="btn-action"
            :class="todayActions.reflect ? 'opacity-50 cursor-not-allowed' : 'hover:scale-105'"
          >
            <span class="text-3xl mb-2">🧘</span>
            <span class="font-semibold">Refleksi Diri</span>
            <span class="text-xs text-gray-600">5 menit tenang</span>
            <span v-if="todayActions.reflect" class="text-xs text-green-600">✓ Selesai</span>
          </button>
        </div>

        <!-- Daily Progress -->
        <div class="mt-6 p-4 bg-gray-50 rounded-xl">
          <div class="flex items-center justify-between">
            <span class="text-gray-700 font-medium">Progress Hari Ini:</span>
            <span class="text-sage-dark font-bold">
              {{ Object.values(todayActions).filter(v => v).length }} / 3 Aktivitas
            </span>
          </div>
        </div>
      </div>

      <!-- Island Map -->
      <div class="bg-white rounded-2xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Peta Perjalanan</h2>
        
        <div class="relative">
          <!-- Ocean Path -->
          <svg class="w-full h-64 mb-4" viewBox="0 0 1000 200">
            <!-- Wave pattern -->
            <path 
              d="M 0 100 Q 100 80, 200 100 T 400 100 T 600 100 T 800 100 T 1000 100" 
              stroke="#93C5FD" 
              stroke-width="3" 
              fill="none" 
              stroke-dasharray="5,5"
              class="animate-pulse"
            />
            
            <!-- Islands -->
            <g v-for="(island, index) in islands" :key="index">
              <circle 
                :cx="(index * 100) + 50" 
                :cy="100" 
                :r="island.visited ? 25 : 20"
                :fill="island.visited ? '#8BA888' : '#D1D5DB'"
                :class="currentIsland - 1 === index ? 'animate-bounce' : ''"
              />
              <text 
                :x="(index * 100) + 50" 
                :y="105" 
                text-anchor="middle" 
                font-size="20"
              >
                {{ island.emoji }}
              </text>
            </g>
          </svg>
          
          <!-- Island List -->
          <div class="grid md:grid-cols-5 gap-4">
            <div 
              v-for="(island, index) in islands" 
              :key="index"
              class="text-center p-3 rounded-lg transition-all"
              :class="[
                currentIsland - 1 === index ? 'bg-sage/20 border-2 border-sage' : 'bg-gray-50',
                island.visited ? 'opacity-100' : 'opacity-50'
              ]"
            >
              <div class="text-3xl mb-1">{{ island.emoji }}</div>
              <div class="text-xs font-medium text-gray-700">{{ island.name }}</div>
              <div v-if="island.visited" class="text-green-600 text-xs mt-1">✓</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Achievement Toast -->
      <transition
        enter-active-class="transition duration-300 ease-out"
        enter-from-class="transform translate-y-full opacity-0"
        enter-to-class="transform translate-y-0 opacity-100"
        leave-active-class="transition duration-200 ease-in"
        leave-from-class="transform translate-y-0 opacity-100"
        leave-to-class="transform translate-y-full opacity-0"
      >
        <div 
          v-if="showAchievement"
          class="fixed bottom-8 left-1/2 transform -translate-x-1/2 bg-gradient-to-r from-sage to-sage-dark text-white px-8 py-4 rounded-2xl shadow-2xl z-50"
        >
          <div class="text-center">
            <div class="text-4xl mb-2">🎉</div>
            <div class="font-bold text-lg">Kapal Bergerak!</div>
            <div class="text-sm">{{ achievementMessage }}</div>
          </div>
        </div>
      </transition>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, computed } from 'vue'
import NavBar from '@/components/NavBar.vue'

const currentIsland = ref(1)
const showAchievement = ref(false)
const achievementMessage = ref('')

const todayActions = reactive({
  journal: false,
  rest: false,
  reflect: false
})

const islands = ref([
  {
    id: 1,
    name: 'Pulau Fokus',
    emoji: '🌱',
    description: 'Awal perjalananmu. Di sini kamu belajar fokus pada satu hal dalam satu waktu.',
    affirmation: 'Aku fokus pada apa yang bisa aku kontrol hari ini.',
    mission: 'Tulis jurnal tentang satu hal yang ingin kamu selesaikan hari ini.',
    visited: true
  },
  {
    id: 2,
    name: 'Pulau Syukur',
    emoji: '🌤️',
    description: 'Tempat di mana kamu menghitung berkat, bukan beban.',
    affirmation: 'Aku bersyukur atas hal-hal kecil yang sering terlupakan.',
    mission: 'Sebutkan 3 hal yang membuatmu bersyukur hari ini.',
    visited: false
  },
  {
    id: 3,
    name: 'Pulau Istirahat',
    emoji: '🌙',
    description: 'Pulau yang mengajarkanmu pentingnya tidur dan istirahat.',
    affirmation: 'Istirahat bukan kelemahan, tapi kebutuhan.',
    mission: 'Tidur minimal 7 jam malam ini. Kapalmu butuh tenaga.',
    visited: false
  },
  {
    id: 4,
    name: 'Pulau Penerimaan',
    emoji: '🕊️',
    description: 'Di sini kamu belajar menerima apa yang tak bisa diubah.',
    affirmation: 'Aku melepaskan apa yang di luar kontrolku.',
    mission: 'Tuliskan satu hal yang perlu kamu terima apa adanya.',
    visited: false
  },
  {
    id: 5,
    name: 'Pulau Harapan',
    emoji: '🌈',
    description: 'Pulau penuh warna yang mengingatkanmu bahwa badai pasti berlalu.',
    affirmation: 'Setelah hujan, selalu ada pelangi.',
    mission: 'Bayangkan satu hal baik yang akan terjadi minggu depan.',
    visited: false
  },
  {
    id: 6,
    name: 'Pulau Kekuatan',
    emoji: '💪',
    description: 'Kamu lebih kuat dari yang kamu kira.',
    affirmation: 'Aku sudah melewati hari-hari sulit sebelumnya, aku bisa lagi.',
    mission: 'Ingat satu momen ketika kamu berhasil mengatasi kesulitan.',
    visited: false
  },
  {
    id: 7,
    name: 'Pulau Keseimbangan',
    emoji: '⚖️',
    description: 'Tempat kamu belajar menyeimbangkan berbagai aspek hidupmu.',
    affirmation: 'Aku tidak perlu sempurna di semua hal.',
    mission: 'Tentukan prioritas: mana yang urgent, mana yang bisa nanti.',
    visited: false
  },
  {
    id: 8,
    name: 'Pulau Kebahagiaan',
    emoji: '😊',
    description: 'Kebahagiaan sederhana ada di sekitarmu.',
    affirmation: 'Aku layak merasa bahagia hari ini.',
    mission: 'Lakukan satu hal kecil yang membuatmu tersenyum.',
    visited: false
  },
  {
    id: 9,
    name: 'Pulau Kebijaksanaan',
    emoji: '🦉',
    description: 'Kamu sudah belajar banyak dari perjalanan ini.',
    affirmation: 'Setiap pengalaman mengajariku sesuatu.',
    mission: 'Refleksikan: apa yang sudah berubah sejak kamu memulai?',
    visited: false
  },
  {
    id: 10,
    name: 'Pulau Ketenangan',
    emoji: '🏝️',
    description: 'Tujuan akhir. Tempat kamu menemukan kedamaian dalam dirimu.',
    affirmation: 'Aku sudah tiba. Aku tenang. Aku pulih.',
    mission: 'Rayakan perjalananmu! Kamu sudah sejauh ini.',
    visited: false
  }
])

const completeAction = (action) => {
  if (todayActions[action]) return
  
  todayActions[action] = true
  moveShip()
}

const moveShip = () => {
  const completedToday = Object.values(todayActions).filter(v => v).length
  
  if (completedToday === 3 && currentIsland.value < 10) {
    // Move to next island
    currentIsland.value++
    islands.value[currentIsland.value - 1].visited = true
    
    achievementMessage.value = `Menuju ${islands.value[currentIsland.value - 1].name}!`
    showAchievement.value = true
    
    // Reset daily actions
    Object.keys(todayActions).forEach(key => {
      todayActions[key] = false
    })
    
    // Save progress
    saveProgress()
    
    setTimeout(() => {
      showAchievement.value = false
    }, 3000)
  } else if (completedToday < 3) {
    achievementMessage.value = `${3 - completedToday} aktivitas lagi untuk ke pulau berikutnya!`
    showAchievement.value = true
    setTimeout(() => {
      showAchievement.value = false
    }, 2000)
  }
}

const saveProgress = () => {
  localStorage.setItem('journey_progress', JSON.stringify({
    currentIsland: currentIsland.value,
    visitedIslands: islands.value.map(i => i.visited),
    lastUpdate: new Date().toISOString()
  }))
}

const loadProgress = () => {
  const saved = localStorage.getItem('journey_progress')
  if (saved) {
    try {
      const data = JSON.parse(saved)
      currentIsland.value = data.currentIsland
      data.visitedIslands.forEach((visited, index) => {
        islands.value[index].visited = visited
      })
    } catch (e) {
      console.error('Failed to load progress:', e)
    }
  }
}

onMounted(() => {
  loadProgress()
})
</script>

<style scoped>
.btn-action {
  @apply flex flex-col items-center justify-center p-6 bg-white border-2 border-gray-200 rounded-xl transition-all duration-200;
}

.btn-action:not(:disabled):hover {
  @apply border-sage shadow-lg;
}

@keyframes fade-in {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in {
  animation: fade-in 0.5s ease-out;
}
</style>

