<template>
  <nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <!-- Logo -->
        <router-link to="/" class="flex items-center">
          <img src="/images/logo.png" alt="Pulihkan" class="h-28 object-contain">
        </router-link>

        <!-- Desktop Navigation -->
        <div class="hidden md:flex items-center space-x-1">
          <template v-if="isAuthenticated">
            <router-link 
              to="/dashboard" 
              class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-sage hover:bg-sage/5 rounded-lg transition-colors"
            >
              Dashboard
            </router-link>
            <router-link 
              to="/journal/new" 
              class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-sage hover:bg-sage/5 rounded-lg transition-colors"
            >
              Jurnal
            </router-link>
            <router-link 
              to="/history" 
              class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-sage hover:bg-sage/5 rounded-lg transition-colors"
            >
              Riwayat
            </router-link>
            <router-link 
              to="/relax" 
              class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-sage hover:bg-sage/5 rounded-lg transition-colors"
            >
              Relaksasi
            </router-link>
            <router-link 
              to="/chat" 
              class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-sage hover:bg-sage/5 rounded-lg transition-colors"
            >
              Chat AI
            </router-link>
            <router-link 
              to="/community" 
              class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-sage hover:bg-sage/5 rounded-lg transition-colors"
            >
              Komunitas
            </router-link>
            
            <!-- User Menu -->
            <Menu as="div" class="relative ml-3">
              <MenuButton class="flex items-center space-x-2 px-3 py-2 text-sm font-medium text-gray-700 hover:text-sage hover:bg-sage/5 rounded-lg transition-colors">
                <UserCircleIcon class="w-6 h-6" />
                <span>Akun</span>
              </MenuButton>
              <transition
                enter-active-class="transition duration-100 ease-out"
                enter-from-class="transform scale-95 opacity-0"
                enter-to-class="transform scale-100 opacity-100"
                leave-active-class="transition duration-75 ease-in"
                leave-from-class="transform scale-100 opacity-100"
                leave-to-class="transform scale-95 opacity-0"
              >
                <MenuItems class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                  <MenuItem v-slot="{ active }">
                    <router-link
                      to="/profile"
                      :class="[active ? 'bg-sage/5 text-sage' : 'text-gray-700', 'block px-4 py-2 text-sm']"
                    >
                      Profil Saya
                    </router-link>
                  </MenuItem>
                  <MenuItem v-slot="{ active }">
                    <button
                      @click="handleLogout"
                      :class="[active ? 'bg-red-50 text-red-600' : 'text-gray-700', 'block w-full text-left px-4 py-2 text-sm']"
                    >
                      Keluar
                    </button>
                  </MenuItem>
                </MenuItems>
              </transition>
            </Menu>
          </template>
          
          <template v-else>
            <router-link 
              to="/login" 
              class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-sage transition-colors"
            >
              Masuk
            </router-link>
            <router-link 
              to="/register" 
              class="ml-2 px-4 py-2 text-sm font-medium bg-sage text-white rounded-lg hover:bg-sage-dark transition-colors"
            >
              Daftar Gratis
            </router-link>
          </template>
        </div>

        <!-- Mobile menu button -->
        <button 
          @click="mobileMenuOpen = !mobileMenuOpen" 
          class="md:hidden p-2 rounded-lg text-gray-700 hover:bg-gray-100"
        >
          <Bars3Icon v-if="!mobileMenuOpen" class="w-6 h-6" />
          <XMarkIcon v-else class="w-6 h-6" />
        </button>
      </div>
    </div>

    <!-- Mobile menu -->
    <transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="opacity-0 -translate-y-2"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 -translate-y-2"
    >
      <div v-if="mobileMenuOpen" class="md:hidden border-t border-gray-200 bg-white">
        <div class="px-4 py-3 space-y-1">
          <template v-if="isAuthenticated">
            <router-link 
              to="/dashboard" 
              class="block px-3 py-2 text-sm font-medium text-gray-700 hover:text-sage hover:bg-sage/5 rounded-lg"
              @click="mobileMenuOpen = false"
            >
              Dashboard
            </router-link>
            <router-link 
              to="/journal/new" 
              class="block px-3 py-2 text-sm font-medium text-gray-700 hover:text-sage hover:bg-sage/5 rounded-lg"
              @click="mobileMenuOpen = false"
            >
              Tulis Jurnal
            </router-link>
            <router-link 
              to="/history" 
              class="block px-3 py-2 text-sm font-medium text-gray-700 hover:text-sage hover:bg-sage/5 rounded-lg"
              @click="mobileMenuOpen = false"
            >
              Riwayat
            </router-link>
            <router-link 
              to="/relax" 
              class="block px-3 py-2 text-sm font-medium text-gray-700 hover:text-sage hover:bg-sage/5 rounded-lg"
              @click="mobileMenuOpen = false"
            >
              Relaksasi
            </router-link>
            <router-link 
              to="/chat" 
              class="block px-3 py-2 text-sm font-medium text-gray-700 hover:text-sage hover:bg-sage/5 rounded-lg"
              @click="mobileMenuOpen = false"
            >
              Chat AI
            </router-link>
            <router-link 
              to="/community" 
              class="block px-3 py-2 text-sm font-medium text-gray-700 hover:text-sage hover:bg-sage/5 rounded-lg"
              @click="mobileMenuOpen = false"
            >
              Komunitas
            </router-link>
            <router-link 
              to="/profile" 
              class="block px-3 py-2 text-sm font-medium text-gray-700 hover:text-sage hover:bg-sage/5 rounded-lg"
              @click="mobileMenuOpen = false"
            >
              Profil
            </router-link>
            <button 
              @click="handleLogout" 
              class="block w-full text-left px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50 rounded-lg"
            >
              Keluar
            </button>
          </template>
          <template v-else>
            <router-link 
              to="/login" 
              class="block px-3 py-2 text-sm font-medium text-gray-700 hover:text-sage hover:bg-sage/5 rounded-lg"
              @click="mobileMenuOpen = false"
            >
              Masuk
            </router-link>
            <router-link 
              to="/register" 
              class="block px-3 py-2 text-sm font-medium bg-sage text-white rounded-lg hover:bg-sage-dark"
              @click="mobileMenuOpen = false"
            >
              Daftar Gratis
            </router-link>
          </template>
        </div>
      </div>
    </transition>
  </nav>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { Menu, MenuButton, MenuItems, MenuItem } from '@headlessui/vue'
import { UserCircleIcon, Bars3Icon, XMarkIcon } from '@heroicons/vue/24/outline'

const authStore = useAuthStore()
const router = useRouter()
const mobileMenuOpen = ref(false)

const isAuthenticated = computed(() => authStore.isAuthenticated)

const handleLogout = async () => {
  await authStore.logout()
  mobileMenuOpen.value = false
}
</script>
