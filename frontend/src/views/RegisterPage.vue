<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-b from-lavender to-primary-50 px-4 py-12">
    <div class="card max-w-lg w-full animate-fade-in">
      <div class="text-center mb-8">
        <div class="flex justify-center mb-4">
          <img src="/images/logo.png" alt="Pulihkan Logo" class="h-24 object-contain">
        </div>
        <h1 class="text-3xl font-poppins font-bold text-neutral-text mb-2">
          Bergabung dengan Pulihkan
        </h1>
        <p class="text-neutral-text/60">
          Mulai perjalanan pemulihanmu
        </p>
      </div>

      <form @submit.prevent="handleRegister" class="space-y-5">
        <!-- Name -->
        <div>
          <label for="name" class="block text-sm font-medium text-neutral-text mb-2">
            Nama Lengkap
          </label>
          <input
            id="name"
            v-model="form.name"
            type="text"
            required
            class="input"
            placeholder="Nama kamu"
          />
        </div>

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
            minlength="8"
            class="input"
            placeholder="Minimal 8 karakter"
          />
        </div>

        <!-- Password Confirmation -->
        <div>
          <label for="password_confirmation" class="block text-sm font-medium text-neutral-text mb-2">
            Konfirmasi Password
          </label>
          <input
            id="password_confirmation"
            v-model="form.password_confirmation"
            type="password"
            required
            class="input"
            placeholder="Ketik ulang password"
          />
        </div>

        <!-- Optional Fields -->
        <div class="border-t border-primary-200 pt-4 mt-4">
          <p class="text-sm text-neutral-text/70 mb-4">Opsional (dapat diisi nanti)</p>
          
          <div class="space-y-4">
            <div>
              <label for="university" class="block text-sm font-medium text-neutral-text mb-2">
                Universitas
              </label>
              <input
                id="university"
                v-model="form.university"
                type="text"
                class="input"
                placeholder="Nama universitas"
              />
            </div>

            <div>
              <label for="major" class="block text-sm font-medium text-neutral-text mb-2">
                Jurusan
              </label>
              <input
                id="major"
                v-model="form.major"
                type="text"
                class="input"
                placeholder="Nama jurusan"
              />
            </div>

            <div>
              <label for="semester" class="block text-sm font-medium text-neutral-text mb-2">
                Semester
              </label>
              <input
                id="semester"
                v-model="form.semester"
                type="number"
                min="1"
                max="16"
                class="input"
                placeholder="Semester saat ini"
              />
            </div>
          </div>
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
          <span v-else">Daftar</span>
        </button>
      </form>

      <div class="mt-6 text-center">
        <p class="text-neutral-text/60">
          Sudah punya akun?
          <router-link to="/login" class="text-link hover:underline font-medium">
            Masuk di sini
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
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
  university: '',
  major: '',
  semester: null
})

const handleRegister = async () => {
  try {
    await authStore.register(form)
  } catch (error) {
    // Error handled by store
  }
}
</script>
