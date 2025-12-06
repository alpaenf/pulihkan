<template>
  <div class="min-h-screen bg-primary-50">
    <NavBar />
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-poppins font-bold text-neutral-text mb-2">
          Chat dengan AI Counselor 🤗
        </h1>
        <p class="text-neutral-text/70">
          Ceritakan apa yang kamu rasakan, aku di sini untuk mendengarkan
        </p>
      </div>

      <!-- Chat Container -->
      <div class="card h-[600px] flex flex-col">
        <!-- Messages Area -->
        <div 
          ref="messagesContainer"
          class="flex-1 overflow-y-auto p-6 space-y-4 scroll-smooth"
        >
          <!-- Welcome Message -->
          <div v-if="messages.length === 0" class="text-center py-12">
            <div class="text-6xl mb-4">💬</div>
            <p class="text-neutral-text/60 mb-2">Halo! Aku di sini untuk mendengarkan kamu</p>
            <p class="text-sm text-neutral-text/50">Mulai dengan "Hai" atau langsung cerita apa yang kamu rasakan</p>
          </div>

          <!-- Chat Messages -->
          <div
            v-for="(message, index) in messages"
            :key="index"
            :class="[
              'flex',
              message.role === 'user' ? 'justify-end' : 'justify-start'
            ]"
          >
            <div
              :class="[
                'max-w-[70%] rounded-2xl px-4 py-3 animate-fade-in',
                message.role === 'user'
                  ? 'bg-sage text-white rounded-br-none'
                  : 'bg-lavender text-neutral-text rounded-bl-none'
              ]"
            >
              <p class="whitespace-pre-wrap">{{ message.content }}</p>
              <span class="text-xs opacity-70 mt-1 block">
                {{ formatTime(message.created_at) }}
              </span>
            </div>
          </div>

          <!-- Typing Indicator -->
          <div v-if="isTyping" class="flex justify-start">
            <div class="bg-lavender rounded-2xl rounded-bl-none px-4 py-3">
              <div class="flex space-x-1">
                <div class="w-2 h-2 bg-neutral-text/40 rounded-full animate-bounce" style="animation-delay: 0ms"></div>
                <div class="w-2 h-2 bg-neutral-text/40 rounded-full animate-bounce" style="animation-delay: 150ms"></div>
                <div class="w-2 h-2 bg-neutral-text/40 rounded-full animate-bounce" style="animation-delay: 300ms"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Input Area -->
        <div class="border-t border-primary-200 p-4">
          <form @submit.prevent="sendMessage" class="flex gap-2">
            <input
              v-model="newMessage"
              type="text"
              placeholder="Ketik pesanmu di sini..."
              class="flex-1 px-4 py-3 rounded-xl border border-primary-200 focus:outline-none focus:border-sage transition-colors"
              :disabled="isTyping"
            />
            <button
              type="submit"
              :disabled="!newMessage.trim() || isTyping"
              class="btn-primary px-6 py-3 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <span v-if="!isTyping">Kirim</span>
              <span v-else>...</span>
            </button>
          </form>
          <p class="text-xs text-neutral-text/50 mt-2 text-center">
            Ini adalah AI counselor. Untuk bantuan profesional, hubungi psikolog.
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, nextTick, onMounted } from 'vue'
import { chatAPI } from '@/api'
import NavBar from '@/components/NavBar.vue'

const messages = ref([])
const newMessage = ref('')
const isTyping = ref(false)
const currentConversationId = ref(null)
const messagesContainer = ref(null)

onMounted(() => {
  // Load last conversation or start fresh
  loadLastConversation()
})

const loadLastConversation = async () => {
  try {
    const response = await chatAPI.getConversations()
    if (response.data.length > 0) {
      const lastConversation = response.data[0]
      currentConversationId.value = lastConversation.id
      
      // Load messages
      const convResponse = await chatAPI.getConversation(lastConversation.id)
      messages.value = convResponse.data.messages || []
      
      await nextTick()
      scrollToBottom()
    }
  } catch (error) {
    // Start fresh conversation
    console.log('Starting new conversation')
  }
}

const sendMessage = async () => {
  if (!newMessage.value.trim()) return

  const userMessage = {
    role: 'user',
    content: newMessage.value,
    created_at: new Date().toISOString()
  }

  messages.value.push(userMessage)
  const messageText = newMessage.value
  newMessage.value = ''

  await nextTick()
  scrollToBottom()

  // Show typing indicator
  isTyping.value = true

  try {
    const response = await chatAPI.sendMessage({
      message: messageText,
      conversation_id: currentConversationId.value
    })

    if (response.data.conversation_id) {
      currentConversationId.value = response.data.conversation_id
    }

    // Add AI response
    messages.value.push({
      role: 'ai',
      content: response.data.ai_message.content,
      created_at: response.data.ai_message.created_at
    })

    await nextTick()
    scrollToBottom()
  } catch (error) {
    console.error('Error sending message:', error)
    
    // More detailed error message
    let errorMsg = 'Maaf, aku sedang mengalami kendala. '
    if (error.response?.status === 503) {
      errorMsg += 'AI service sedang loading model, tunggu sebentar ya! 😊'
    } else if (error.code === 'ERR_NETWORK') {
      errorMsg += 'Koneksi ke AI service terputus. Pastikan service berjalan di port 8001.'
    } else {
      errorMsg += 'Coba lagi ya! 😊'
    }
    
    // Add error message
    messages.value.push({
      role: 'ai',
      content: errorMsg,
      created_at: new Date().toISOString()
    })
  } finally {
    isTyping.value = false
  }
}

const scrollToBottom = () => {
  if (messagesContainer.value) {
    messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight
  }
}

const formatTime = (dateString) => {
  if (!dateString) return ''
  const date = new Date(dateString)
  return date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
}
</script>
