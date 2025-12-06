<template>
  <div class="min-h-screen flex flex-col overflow-hidden">
    <!-- Hero Section -->
    <div class="bg-gradient-to-b from-lavender via-primary-50 to-white relative">
      <!-- Animated Background Elements -->
      <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="floating-circle absolute top-20 left-10 w-32 h-32 bg-sage/10 rounded-full" style="animation-delay: 0s"></div>
        <div class="floating-circle absolute top-40 right-20 w-24 h-24 bg-peach/10 rounded-full" style="animation-delay: 1s"></div>
        <div class="floating-circle absolute bottom-20 left-1/4 w-20 h-20 bg-lavender/30 rounded-full" style="animation-delay: 2s"></div>
        <div class="floating-circle absolute bottom-40 right-1/3 w-28 h-28 bg-sage/5 rounded-full" style="animation-delay: 1.5s"></div>
      </div>

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
        <div class="text-center">
          <h1 class="text-5xl md:text-6xl font-poppins font-bold text-neutral-text mb-6 fade-in-up">
            Pulihkan
          </h1>
          <p class="text-xl md:text-2xl text-neutral-text/80 mb-4 fade-in-up" style="animation-delay: 0.2s">
            Ruang Aman Digital untuk Pemulihan Mental
          </p>
          <p class="text-lg text-neutral-text/60 mb-10 max-w-2xl mx-auto fade-in-up" style="animation-delay: 0.4s">
            AI companion yang membantu mahasiswa mengenali dan memulihkan kelelahan mental 
            akibat kuliah dan kegiatan organisasi
          </p>
          
          <div class="flex justify-center space-x-4 fade-in-up" style="animation-delay: 0.6s">
            <router-link to="/register" class="btn-primary text-lg px-8 hover:scale-105 transition-transform">
              Mulai Sekarang
            </router-link>
            <router-link to="/login" class="btn-outline text-lg px-8 hover:scale-105 transition-transform">
              Masuk
            </router-link>
          </div>

          <!-- Scroll Indicator -->
          <div class="mt-16 scroll-indicator">
            <div class="mx-auto w-6 h-10 border-2 border-sage/30 rounded-full flex justify-center">
              <div class="w-1 h-3 bg-sage/50 rounded-full mt-2 scroll-dot"></div>
            </div>
            <p class="text-sm text-neutral-text/50 mt-2">Scroll untuk melihat lebih</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Features Section -->
    <div class="py-20 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-poppins font-bold text-center mb-4">
          Fitur Utama
        </h2>
        <p class="text-center text-neutral-text/60 mb-12 max-w-2xl mx-auto">
          Semua yang kamu butuhkan untuk memahami dan memulihkan diri dari burnout akademik
        </p>
        
        <div class="grid md:grid-cols-3 gap-8">
          <!-- Feature 1 -->
          <div class="card-hover text-center animate-slide-up">
            <div class="w-16 h-16 bg-sage/10 rounded-full flex items-center justify-center mx-auto mb-4">
              <PencilSquareIcon class="w-8 h-8 text-sage" />
            </div>
            <h3 class="text-xl font-poppins font-semibold mb-3">Jurnal Reflektif</h3>
            <p class="text-neutral-text/70">
              Tulis perasaanmu dengan bebas. Mood tracking, sleep hours, dan task count terintegrasi.
            </p>
          </div>

          <!-- Feature 2 -->
          <div class="card-hover text-center animate-slide-up" style="animation-delay: 0.1s">
            <div class="w-16 h-16 bg-sage/10 rounded-full flex items-center justify-center mx-auto mb-4">
              <ChartBarIcon class="w-8 h-8 text-sage" />
            </div>
            <h3 class="text-xl font-poppins font-semibold mb-3">Analisis AI</h3>
            <p class="text-neutral-text/70">
              Emotion detection, sentiment analysis, dan burnout score dengan Hugging Face AI.
            </p>
          </div>

          <!-- Feature 3 -->
          <div class="card-hover text-center animate-slide-up" style="animation-delay: 0.2s">
            <div class="w-16 h-16 bg-sage/15 rounded-full flex items-center justify-center mx-auto mb-4">
              <ChatBubbleLeftRightIcon class="w-8 h-8 text-sage-dark" />
            </div>
            <h3 class="text-xl font-poppins font-semibold mb-3">AI Counselor</h3>
            <p class="text-neutral-text/70">
              Chat dengan AI untuk konseling dan curhat. Tersedia 24/7 untuk mendengarkanmu.
            </p>
          </div>

          <!-- Feature 4 -->
          <div class="card-hover text-center animate-slide-up" style="animation-delay: 0.3s">
            <div class="w-16 h-16 bg-sage/20 rounded-full flex items-center justify-center mx-auto mb-4">
              <UserGroupIcon class="w-8 h-8 text-sage-dark" />
            </div>
            <h3 class="text-xl font-poppins font-semibold mb-3">Komunitas Anonim</h3>
            <p class="text-neutral-text/70">
              Bagikan cerita secara anonim, beri dukungan, dan pulih bersama dengan sesama pejuang.
            </p>
          </div>

          <!-- Feature 5 -->
          <div class="card-hover text-center animate-slide-up" style="animation-delay: 0.4s">
            <div class="w-16 h-16 bg-sage/25 rounded-full flex items-center justify-center mx-auto mb-4">
              <FilmIcon class="w-8 h-8 text-sage-dark" />
            </div>
            <h3 class="text-xl font-poppins font-semibold mb-3">Rekomendasi Konten</h3>
            <p class="text-neutral-text/70">
              Film dan musik yang sesuai dengan emosimu untuk membantu proses pemulihan.
            </p>
          </div>

          <!-- Feature 6 -->
          <div class="card-hover text-center animate-slide-up" style="animation-delay: 0.5s">
            <div class="w-16 h-16 bg-sage/30 rounded-full flex items-center justify-center mx-auto mb-4">
              <SparklesIcon class="w-8 h-8 text-sage-dark" />
            </div>
            <h3 class="text-xl font-poppins font-semibold mb-3">Mode Relaksasi</h3>
            <p class="text-neutral-text/70">
              Breathing animation, ambient sounds, dan daily affirmation untuk ketenangan.
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- How It Works Section with Detailed Flow -->
    <div class="py-20 bg-gradient-to-b from-white to-primary-50 relative overflow-hidden">
      <!-- Background Pattern -->
      <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle, #8BA888 1px, transparent 1px); background-size: 30px 30px;"></div>
      </div>

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <h2 class="text-3xl font-poppins font-bold text-center mb-4">
          Bagaimana Pulihkan Bekerja?
        </h2>
        <p class="text-center text-neutral-text/60 mb-16 max-w-2xl mx-auto">
          Alur lengkap penggunaan aplikasi dari registrasi hingga pemulihan
        </p>

        <!-- Complete Flow -->
        <div class="max-w-5xl mx-auto">
          <!-- Step 1: Registration -->
          <div class="flex flex-col md:flex-row items-center mb-12 flow-step">
            <div class="md:w-1/3 mb-6 md:mb-0">
              <div class="step-number-large bg-gradient-to-br from-sage to-sage-dark pulse-glow">
                1
              </div>
            </div>
            <div class="md:w-2/3 md:pl-12">
              <h3 class="text-2xl font-bold mb-3 flex items-center">
                <UserPlusIcon class="w-7 h-7 mr-2 text-sage-dark" />
                Daftar Akun
              </h3>
              <p class="text-neutral-text/70 mb-3">
                Buat akun dengan email dan password. Semua data kamu terenkripsi dan aman. 
                Privacy adalah prioritas utama kami.
              </p>
              <ul class="text-sm text-neutral-text/60 space-y-1">
                <li>✓ Gratis selamanya</li>
                <li>✓ Tidak perlu verifikasi email</li>
                <li>✓ Langsung bisa mulai</li>
              </ul>
            </div>
          </div>

          <div class="flow-arrow"></div>

          <!-- Step 2: Write Journal -->
          <div class="flex flex-col md:flex-row-reverse items-center mb-12 flow-step">
            <div class="md:w-1/3 mb-6 md:mb-0">
              <div class="step-number-large bg-gradient-to-br from-sage to-sage-dark pulse-glow" style="animation-delay: 0.2s">
                2
              </div>
            </div>
            <div class="md:w-2/3 md:pr-12 md:text-right">
              <h3 class="text-2xl font-bold mb-3 flex items-center md:justify-end">
                <PencilSquareIcon class="w-7 h-7 md:ml-2 mr-2 md:mr-0 text-sage" />
                Tulis Jurnal Harian
              </h3>
              <p class="text-neutral-text/70 mb-3">
                Ekspresikan perasaanmu dengan bebas. Ceritakan apa yang kamu alami, 
                kesulitan yang dihadapi, atau achievement hari ini.
              </p>
              <ul class="text-sm text-neutral-text/60 space-y-1">
                <li>✓ Mood rating (1-5)</li>
                <li>✓ Jam tidur tadi malam</li>
                <li>✓ Jumlah tugas hari ini</li>
                <li>✓ Cerita bebas tanpa batasan</li>
              </ul>
            </div>
          </div>

          <div class="flow-arrow flow-arrow-reverse"></div>

          <!-- Step 3: AI Analysis -->
          <div class="flex flex-col md:flex-row items-center mb-12 flow-step">
            <div class="md:w-1/3 mb-6 md:mb-0">
              <div class="step-number-large bg-gradient-to-br from-sage-dark to-sage pulse-glow" style="animation-delay: 0.4s">
                3
              </div>
            </div>
            <div class="md:w-2/3 md:pl-12">
              <h3 class="text-2xl font-bold mb-3 flex items-center">
                <CpuChipIcon class="w-7 h-7 mr-2 text-sage-dark" />
                AI Menganalisis Otomatis
              </h3>
              <p class="text-neutral-text/70 mb-3">
                Sistem AI kami (menggunakan Hugging Face models) akan menganalisis tulisanmu 
                dan memberikan insight mendalam tentang kondisi mentalmu.
              </p>
              <ul class="text-sm text-neutral-text/60 space-y-1">
                <li>✓ Emotion Detection (joy, sadness, anger, fear, love, surprise)</li>
                <li>✓ Sentiment Analysis (positive, negative, neutral)</li>
                <li>✓ Burnout Score (0-100)</li>
                <li>✓ Stress Level Assessment</li>
              </ul>
            </div>
          </div>

          <div class="flow-arrow"></div>

          <!-- Step 4: Dashboard & Insights -->
          <div class="flex flex-col md:flex-row-reverse items-center mb-12 flow-step">
            <div class="md:w-1/3 mb-6 md:mb-0">
              <div class="step-number-large bg-gradient-to-br from-sage to-sage-dark pulse-glow" style="animation-delay: 0.6s">
                4
              </div>
            </div>
            <div class="md:w-2/3 md:pr-12 md:text-right">
              <h3 class="text-2xl font-bold mb-3 flex items-center md:justify-end">
                <ChartBarIcon class="w-7 h-7 md:ml-2 mr-2 md:mr-0 text-sage-dark" />
                Lihat Dashboard & Tren
              </h3>
              <p class="text-neutral-text/70 mb-3">
                Dashboard interaktif menampilkan visualisasi burnout score, tren mingguan, 
                dan pola emosional dalam bentuk grafik yang mudah dipahami.
              </p>
              <ul class="text-sm text-neutral-text/60 space-y-1">
                <li>✓ Grafik tren burnout 7 hari</li>
                <li>✓ Emosi dominan minggu ini</li>
                <li>✓ Perubahan mood dari waktu ke waktu</li>
                <li>✓ Weekly summary AI</li>
              </ul>
            </div>
          </div>

          <div class="flow-arrow flow-arrow-reverse"></div>

          <!-- Step 5: Recommendations -->
          <div class="flex flex-col md:flex-row items-center mb-12 flow-step">
            <div class="md:w-1/3 mb-6 md:mb-0">
              <div class="step-number-large bg-gradient-to-br from-sage-dark to-sage pulse-glow" style="animation-delay: 0.8s">
                5
              </div>
            </div>
            <div class="md:w-2/3 md:pl-12">
              <h3 class="text-2xl font-bold mb-3 flex items-center">
                <FilmIcon class="w-7 h-7 mr-2 text-sage-dark" />
                Rekomendasi Personal
              </h3>
              <p class="text-neutral-text/70 mb-3">
                Berdasarkan analisis emosi, kamu akan mendapat rekomendasi film dan musik 
                yang cocok untuk membantu proses pemulihan.
              </p>
              <ul class="text-sm text-neutral-text/60 space-y-1">
                <li>✓ Film sesuai mood (comedy, drama, motivational)</li>
                <li>✓ Musik untuk relaksasi</li>
                <li>✓ Daily affirmation positif</li>
                <li>✓ Activity suggestions</li>
              </ul>
            </div>
          </div>

          <div class="flow-arrow"></div>

          <!-- Step 6: Relaxation -->
          <div class="flex flex-col md:flex-row-reverse items-center mb-12 flow-step">
            <div class="md:w-1/3 mb-6 md:mb-0">
              <div class="step-number-large bg-gradient-to-br from-sage to-sage-dark pulse-glow" style="animation-delay: 1s">
                6
              </div>
            </div>
            <div class="md:w-2/3 md:pr-12 md:text-right">
              <h3 class="text-2xl font-bold mb-3 flex items-center md:justify-end">
                <SparklesIcon class="w-7 h-7 md:ml-2 mr-2 md:mr-0 text-sage-dark" />
                Mode Relaksasi
              </h3>
              <p class="text-neutral-text/70 mb-3">
                Gunakan tools relaksasi untuk menenangkan pikiran: breathing animation, 
                ambient sounds, dan guided meditation.
              </p>
              <ul class="text-sm text-neutral-text/60 space-y-1">
                <li>✓ Breathing exercise (4-7-8 technique)</li>
                <li>✓ Ambient sounds (rain, ocean, forest)</li>
                <li>✓ Visual calming animation</li>
                <li>✓ Timer & progress tracking</li>
              </ul>
            </div>
          </div>

          <div class="flow-arrow flow-arrow-reverse"></div>

          <!-- Step 7: AI Chat -->
          <div class="flex flex-col md:flex-row items-center mb-12 flow-step">
            <div class="md:w-1/3 mb-6 md:mb-0">
              <div class="step-number-large bg-gradient-to-br from-sage-dark to-sage pulse-glow" style="animation-delay: 1.2s">
                7
              </div>
            </div>
            <div class="md:w-2/3 md:pl-12">
              <h3 class="text-2xl font-bold mb-3 flex items-center">
                <ChatBubbleLeftRightIcon class="w-7 h-7 mr-2 text-sage-dark" />
                Chat dengan AI Counselor
              </h3>
              <p class="text-neutral-text/70 mb-3">
                Butuh teman curhat? AI Counselor kami tersedia 24/7 untuk mendengarkan 
                dan memberikan dukungan emosional.
              </p>
              <ul class="text-sm text-neutral-text/60 space-y-1">
                <li>✓ Respons empatik & supportif</li>
                <li>✓ Tersedia kapan saja</li>
                <li>✓ Conversation history tersimpan</li>
                <li>✓ Tidak menghakimi, hanya mendengarkan</li>
              </ul>
            </div>
          </div>

          <div class="flow-arrow"></div>

          <!-- Step 8: Community -->
          <div class="flex flex-col md:flex-row-reverse items-center mb-12 flow-step">
            <div class="md:w-1/3 mb-6 md:mb-0">
              <div class="step-number-large bg-gradient-to-br from-sage to-sage-dark pulse-glow" style="animation-delay: 1.4s">
                8
              </div>
            </div>
            <div class="md:w-2/3 md:pr-12 md:text-right">
              <h3 class="text-2xl font-bold mb-3 flex items-center md:justify-end">
                <UserGroupIcon class="w-7 h-7 md:ml-2 mr-2 md:mr-0 text-sage-dark" />
                Komunitas Anonim
              </h3>
              <p class="text-neutral-text/70 mb-3">
                Bagikan ceritamu secara anonim, baca pengalaman orang lain, 
                dan berikan dukungan. Kamu tidak sendirian!
              </p>
              <ul class="text-sm text-neutral-text/60 space-y-1">
                <li>✓ Share story dengan nama anonim</li>
                <li>✓ Emoji reactions (❤️🤗💪🙏✨)</li>
                <li>✓ Supportive comments</li>
                <li>✓ 100% anonymous</li>
              </ul>
            </div>
          </div>

          <div class="flow-arrow flow-arrow-reverse"></div>

          <!-- Final Step: Recovery -->
          <div class="text-center mt-16 flow-step">
            <div class="step-number-large bg-gradient-to-br from-sage-dark to-sage mx-auto pulse-glow" style="animation-delay: 1.6s">
              ✓
            </div>
            <h3 class="text-3xl font-bold mb-3 mt-6">
              Pulih Bertahap
            </h3>
            <p class="text-neutral-text/70 max-w-2xl mx-auto">
              Dengan rutin menulis, tracking progress, dan mengikuti rekomendasi, 
              kamu akan melihat perubahan positif dalam waktu singkat. Perjalanan pemulihan 
              adalah proses, bukan hasil instan. Kami di sini menemanimu! 🌱
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Stats Section -->
    <div class="py-20 bg-gradient-to-br from-sage to-sage-dark text-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-3 gap-12 text-center">
          <div>
            <div class="text-5xl font-bold mb-2">95%</div>
            <p class="text-white/80">Akurasi AI Emotion Detection</p>
          </div>
          <div>
            <div class="text-5xl font-bold mb-2">24/7</div>
            <p class="text-white/80">AI Counselor Tersedia</p>
          </div>
          <div>
            <div class="text-5xl font-bold mb-2">100%</div>
            <p class="text-white/80">Privacy & Anonimitas Terjaga</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Testimonial Section -->
    <div class="py-20 bg-primary-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-poppins font-bold text-center mb-12">
          Kata Mereka
        </h2>

        <div class="grid md:grid-cols-3 gap-8">
          <div class="bg-white rounded-2xl p-6 shadow-soft">
            <div class="flex items-center mb-4">
              <div class="w-12 h-12 bg-gradient-to-br from-sage to-sage-dark rounded-full flex items-center justify-center text-white font-bold">
                A
              </div>
              <div class="ml-3">
                <h4 class="font-semibold">Anonymous Pejuang</h4>
                <p class="text-sm text-neutral-text/60">Mahasiswa Semester 6</p>
              </div>
            </div>
            <p class="text-neutral-text/70 italic">
              "Akhirnya ada tempat yang beneran ngerti aku tanpa judge. AI-nya helpful banget dan komunitasnya supportive!"
            </p>
          </div>

          <div class="bg-white rounded-2xl p-6 shadow-soft">
            <div class="flex items-center mb-4">
              <div class="w-12 h-12 bg-gradient-to-br from-sage-dark to-sage rounded-full flex items-center justify-center text-white font-bold">
                T
              </div>
              <div class="ml-3">
                <h4 class="font-semibold">Teman Setia</h4>
                <p class="text-sm text-neutral-text/60">Aktivis Organisasi</p>
              </div>
            </div>
            <p class="text-neutral-text/70 italic">
              "Grafiknya bikin aku sadar pola burnout-ku. Sekarang bisa antisipasi sebelum terlambat."
            </p>
          </div>

          <div class="bg-white rounded-2xl p-6 shadow-soft">
            <div class="flex items-center mb-4">
              <div class="w-12 h-12 bg-gradient-to-br from-sage to-sage-dark rounded-full flex items-center justify-center text-white font-bold">
                S
              </div>
              <div class="ml-3">
                <h4 class="font-semibold">Sahabat Pulih</h4>
                <p class="text-sm text-neutral-text/60">Mahasiswa Akhir</p>
              </div>
            </div>
            <p class="text-neutral-text/70 italic">
              "Chat AI-nya kayak punya temen curhat 24/7. Gak perlu takut beban orang lain lagi."
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- CTA Section -->
    <div class="py-20 bg-gradient-to-b from-white to-lavender">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-poppins font-bold mb-6">
          Mulai Perjalanan Pemulihanmu
        </h2>
        <p class="text-lg text-neutral-text/70 mb-8">
          Bukan aplikasi produktivitas. Ini adalah ruang aman digital tempat kamu bisa 
          menulis, refleksi, dan memulihkan diri pelan-pelan.
        </p>
        <router-link to="/register" class="btn-primary text-lg px-10">
          Daftar Gratis
        </router-link>
      </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white py-8 border-t border-primary-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <p class="text-neutral-text/60">
          &copy; 2024 Pulihkan. Built with ❤️ for Indonesian students.
        </p>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { 
  PencilSquareIcon, 
  ChartBarIcon, 
  HeartIcon, 
  ChartPieIcon, 
  SparklesIcon,
  ShieldCheckIcon,
  ChatBubbleLeftRightIcon,
  UserGroupIcon,
  FilmIcon,
  UserPlusIcon,
  CpuChipIcon
} from '@heroicons/vue/24/outline'
</script>

<style scoped>
/* Floating Animation for Background Circles */
@keyframes float {
  0%, 100% {
    transform: translateY(0) translateX(0) scale(1);
    opacity: 0.6;
  }
  25% {
    transform: translateY(-20px) translateX(10px) scale(1.05);
    opacity: 0.8;
  }
  50% {
    transform: translateY(-10px) translateX(-10px) scale(0.95);
    opacity: 0.7;
  }
  75% {
    transform: translateY(-25px) translateX(5px) scale(1.02);
    opacity: 0.75;
  }
}

.floating-circle {
  animation: float 6s ease-in-out infinite;
}

/* Fade In Up Animation */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.fade-in-up {
  animation: fadeInUp 0.8s ease-out forwards;
  opacity: 0;
}

/* Scroll Indicator Animation */
@keyframes scrollDot {
  0%, 100% {
    transform: translateY(0);
    opacity: 1;
  }
  50% {
    transform: translateY(12px);
    opacity: 0.3;
  }
}

.scroll-dot {
  animation: scrollDot 1.5s ease-in-out infinite;
}

.scroll-indicator {
  animation: fadeInUp 1s ease-out 1s forwards;
  opacity: 0;
}

/* Step Number Large */
.step-number-large {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2.5rem;
  font-weight: bold;
  color: white;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
  transition: all 0.3s ease;
}

.step-number-large:hover {
  transform: scale(1.1) rotate(5deg);
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
}

/* Pulse Glow Animation */
@keyframes pulseGlow {
  0%, 100% {
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
  }
  50% {
    box-shadow: 0 15px 50px rgba(139, 168, 136, 0.4);
  }
}

.pulse-glow {
  animation: pulseGlow 3s ease-in-out infinite;
}

/* Flow Step Animation */
@keyframes slideInLeft {
  from {
    opacity: 0;
    transform: translateX(-50px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes slideInRight {
  from {
    opacity: 0;
    transform: translateX(50px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

.flow-step {
  animation: slideInLeft 0.8s ease-out forwards;
  opacity: 0;
}

.flow-step:nth-child(even) {
  animation: slideInRight 0.8s ease-out forwards;
}

/* Flow Arrow */
.flow-arrow {
  width: 2px;
  height: 60px;
  background: linear-gradient(to bottom, #8BA888, transparent);
  margin: 0 auto 40px;
  position: relative;
  animation: flowDown 1.5s ease-in-out infinite;
}

.flow-arrow::after {
  content: '';
  position: absolute;
  bottom: -8px;
  left: 50%;
  transform: translateX(-50%);
  width: 0;
  height: 0;
  border-left: 6px solid transparent;
  border-right: 6px solid transparent;
  border-top: 8px solid #8BA888;
}

.flow-arrow-reverse {
  background: linear-gradient(to bottom, transparent, #8BA888);
}

@keyframes flowDown {
  0%, 100% {
    opacity: 0.5;
    height: 60px;
  }
  50% {
    opacity: 1;
    height: 80px;
  }
}

/* Intersection Observer Animation */
@keyframes revealStep {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Card Hover Enhanced */
.card-hover {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.card-hover:hover {
  transform: translateY(-10px) scale(1.02);
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.card-hover:hover .w-16 {
  transform: scale(1.1) rotate(5deg);
  transition: transform 0.3s ease;
}

/* Gradient Text Animation */
@keyframes gradientShift {
  0%, 100% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
}

.animate-gradient {
  background: linear-gradient(90deg, #8BA888, #F4A896, #E8D4F8, #8BA888);
  background-size: 300% 300%;
  animation: gradientShift 5s ease infinite;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

/* Smooth Scroll Behavior */
html {
  scroll-behavior: smooth;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .step-number-large {
    width: 80px;
    height: 80px;
    font-size: 2rem;
  }
  
  .flow-arrow {
    height: 40px;
  }
  
  .flow-step:nth-child(even) {
    animation: slideInLeft 0.8s ease-out forwards;
  }
}
</style>
