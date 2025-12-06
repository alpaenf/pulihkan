<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-b from-lavender to-primary-50 px-4">
    <div class="card max-w-md w-full animate-fade-in">
      <div class="text-center mb-8">
        <div class="flex justify-center mb-4">
          <img src="/images/logo.png" alt="Pulihkan Logo" class="h-24 object-contain">
        </div>
        <h1 class="text-3xl font-poppins font-bold text-neutral-text mb-2">
          Selamat Datang Kembali
        </h1>
        <p class="text-neutral-text/60">
          Masuk ke ruang amanmu
        </p>
      </div>

      <form @submit.prevent="handleLogin" class="space-y-6">
        <!-- Email -->
        <div>
          <label for="email" class="block text-sm font-medium text-neutral-text mb-2">
            Email
          </label>
          <input
            id="email"
            v-model="form.email"
            type="email"
            required
            class="input"
            placeholder="nama@email.com"
          />
        </div>

        <!-- Password -->
        <div>
          <label for="password" class="block text-sm font-medium text-neutral-text mb-2">
            Password
          </label>
          <input
            id="password"
            v-model="form.password"
            type="password"
            required
            class="input"
            placeholder="••••••••"
          />
        </div>

        <!-- Error Message -->
        <div v-if="authStore.error" class="p-4 bg-status-alert/10 border border-status-alert rounded-xl">
          <p class="text-sm text-status-alert">{{ authStore.error }}</p>
        </div>

        <!-- Submit Button -->
        <button
          type="submit"
          :disabled="authStore.loading"
          class="btn-primary w-full"
        >
          <span v-if="authStore.loading">Memproses...</span>
          <span v-else>Masuk</span>
        </button>
      </form>

      <div class="mt-6 text-center">
        <p class="text-neutral-text/60">
          Belum punya akun?
          <router-link to="/register" class="text-link hover:underline font-medium">
            Daftar di sini
          </router-link>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive } from 'vue'
import { useAuthStore } from '@/stores/auth'

const authStore = useAuthStore()

const form = reactive({
  email: '',
  password: ''
})

const handleLogin = async () => {
  try {
    await authStore.login(form)
  } catch (error) {
    // Error handled by store
  }
}
</script>
