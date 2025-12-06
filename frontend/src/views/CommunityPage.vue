<template>
  <div class="min-h-screen bg-primary-50">
    <NavBar />
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Komunitas Pulihkan</h1>
        <p class="text-gray-600">Berbagi cerita, berikan dukungan, dan pulih bersama secara anonim</p>
      </div>

      <!-- Loading State -->
      <div v-if="loading && stories.length === 0" class="text-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto"></div>
        <p class="text-gray-600 mt-4">Memuat cerita...</p>
      </div>

      <!-- Empty State -->
      <div v-else-if="!loading && stories.length === 0" class="text-center py-12">
        <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        <h3 class="mt-4 text-lg font-medium text-gray-900">Belum ada cerita yang dibagikan</h3>
        <p class="mt-2 text-gray-600">Jadilah yang pertama berbagi cerita di komunitas!</p>
      </div>

      <!-- Stories Feed -->
      <div v-else class="space-y-6">
        <div 
          v-for="story in stories" 
          :key="story.id"
          class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 p-6"
        >
          <!-- Story Header -->
          <div class="flex items-start justify-between mb-4">
            <div class="flex items-center space-x-3">
              <div class="w-10 h-10 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-full flex items-center justify-center text-white font-semibold">
                {{ story.anonymous_name.charAt(0) }}
              </div>
              <div>
                <h3 class="font-semibold text-gray-800">{{ story.anonymous_name }}</h3>
                <p class="text-sm text-gray-500">{{ formatDate(story.created_at) }}</p>
              </div>
            </div>
            <span 
              class="px-3 py-1 text-xs font-medium rounded-full"
              :class="getEmotionClass(story.emotion)"
            >
              {{ getEmotionLabel(story.emotion) }}
            </span>
          </div>

          <!-- Story Content -->
          <p class="text-gray-700 mb-4 whitespace-pre-wrap">{{ story.content }}</p>

          <!-- Story Metadata -->
          <div class="flex items-center text-sm text-gray-500 mb-4">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
            <span>{{ story.view_count }} views</span>
            <span class="mx-2">•</span>
            <span>{{ story.comments_count }} komentar</span>
          </div>

          <!-- Reactions -->
          <div class="flex items-center space-x-2 mb-4 pb-4 border-b">
            <button
              v-for="emoji in reactionEmojis"
              :key="emoji"
              @click="toggleReaction(story.id, emoji)"
              class="px-3 py-2 rounded-lg transition-all duration-200 flex items-center space-x-1"
              :class="hasUserReacted(story, emoji) 
                ? 'bg-indigo-100 border-2 border-indigo-500 scale-110' 
                : 'bg-gray-100 hover:bg-gray-200 border-2 border-transparent'"
            >
              <span class="text-xl">{{ emoji }}</span>
              <span 
                v-if="getReactionCount(story, emoji) > 0" 
                class="text-sm font-medium"
                :class="hasUserReacted(story, emoji) ? 'text-indigo-600' : 'text-gray-600'"
              >
                {{ getReactionCount(story, emoji) }}
              </span>
            </button>
          </div>

          <!-- Comments Section -->
          <div>
            <!-- Show Comments Button -->
            <button
              v-if="!story.showComments"
              @click="loadComments(story.id)"
              class="text-indigo-600 hover:text-indigo-700 font-medium text-sm mb-3"
            >
              Lihat {{ story.comments_count }} komentar
            </button>

            <!-- Comments List -->
            <div v-else class="space-y-3 mb-4">
              <div
                v-for="comment in story.comments"
                :key="comment.id"
                class="bg-gray-50 rounded-lg p-3"
              >
                <div class="flex items-start space-x-2">
                  <div class="w-8 h-8 bg-gradient-to-br from-green-400 to-teal-500 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                    {{ comment.anonymous_name.charAt(0) }}
                  </div>
                  <div class="flex-1">
                    <p class="font-medium text-sm text-gray-800">{{ comment.anonymous_name }}</p>
                    <p class="text-gray-700 text-sm mt-1">{{ comment.content }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ formatDate(comment.created_at) }}</p>
                  </div>
                </div>
              </div>

              <!-- Hide Comments Button -->
              <button
                @click="story.showComments = false"
                class="text-gray-600 hover:text-gray-700 font-medium text-sm"
              >
                Sembunyikan komentar
              </button>
            </div>

            <!-- Add Comment Form -->
            <div class="flex space-x-2">
              <input
                v-model="story.newComment"
                @keyup.enter="addComment(story.id, story.newComment)"
                type="text"
                placeholder="Tulis dukungan untuk Anonymous..."
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                maxlength="500"
              />
              <button
                @click="addComment(story.id, story.newComment)"
                :disabled="!story.newComment || story.newComment.trim().length === 0"
                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition-colors"
              >
                Kirim
              </button>
            </div>
          </div>
        </div>

        <!-- Load More -->
        <div v-if="hasMore" class="text-center py-4">
          <button
            @click="loadMore"
            :disabled="loadingMore"
            class="px-6 py-3 bg-white text-indigo-600 rounded-lg shadow-md hover:shadow-lg disabled:opacity-50 transition-all duration-200"
          >
            {{ loadingMore ? 'Memuat...' : 'Muat Lebih Banyak' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { communityAPI } from '../api'
import NavBar from '../components/NavBar.vue'

const stories = ref([])
const loading = ref(false)
const loadingMore = ref(false)
const currentPage = ref(1)
const hasMore = ref(true)

const reactionEmojis = ['❤️', '🤗', '💪', '🙏', '✨', '👏', '🫂']

const emotionLabels = {
  joy: 'Bahagia',
  sadness: 'Sedih',
  anger: 'Marah',
  fear: 'Takut',
  love: 'Cinta',
  surprise: 'Terkejut'
}

onMounted(() => {
  loadStories()
})

const loadStories = async () => {
  try {
    loading.value = true
    const response = await communityAPI.getStories(1)
    
    stories.value = response.data.data.map(story => ({
      ...story,
      showComments: false,
      newComment: '',
      comments: []
    }))
    
    currentPage.value = response.data.current_page
    hasMore.value = currentPage.value < response.data.last_page
  } catch (error) {
    console.error('Error loading stories:', error)
    alert('Gagal memuat cerita komunitas')
  } finally {
    loading.value = false
  }
}

const loadMore = async () => {
  try {
    loadingMore.value = true
    const nextPage = currentPage.value + 1
    const response = await communityAPI.getStories(nextPage)
    
    const newStories = response.data.data.map(story => ({
      ...story,
      showComments: false,
      newComment: '',
      comments: []
    }))
    
    stories.value = [...stories.value, ...newStories]
    currentPage.value = response.data.current_page
    hasMore.value = currentPage.value < response.data.last_page
  } catch (error) {
    console.error('Error loading more stories:', error)
    alert('Gagal memuat cerita')
  } finally {
    loadingMore.value = false
  }
}

const toggleReaction = async (storyId, emoji) => {
  try {
    const response = await communityAPI.reactToStory(storyId, emoji)
    
    // Update reaction counts
    const story = stories.value.find(s => s.id === storyId)
    if (story) {
      story.reaction_counts = response.data.reaction_counts
      story.user_reaction = response.data.user_reaction
    }
  } catch (error) {
    console.error('Error toggling reaction:', error)
    alert('Gagal memberikan reaksi')
  }
}

const hasUserReacted = (story, emoji) => {
  return story.user_reaction === emoji
}

const getReactionCount = (story, emoji) => {
  return story.reaction_counts?.[emoji] || 0
}

const loadComments = async (storyId) => {
  try {
    const story = stories.value.find(s => s.id === storyId)
    if (!story) return
    
    const response = await communityAPI.getComments(storyId)
    story.comments = response.data
    story.showComments = true
  } catch (error) {
    console.error('Error loading comments:', error)
    alert('Gagal memuat komentar')
  }
}

const addComment = async (storyId, content) => {
  if (!content || content.trim().length === 0) return
  
  try {
    const story = stories.value.find(s => s.id === storyId)
    if (!story) return
    
    const response = await communityAPI.commentOnStory(storyId, content)
    
    // Add new comment to list
    if (!story.comments) story.comments = []
    story.comments.push(response.data)
    story.comments_count++
    story.newComment = ''
    
    alert('Komentar berhasil ditambahkan')
  } catch (error) {
    console.error('Error adding comment:', error)
    alert('Gagal menambahkan komentar')
  }
}

const getEmotionClass = (emotion) => {
  const classes = {
    joy: 'bg-yellow-100 text-yellow-800',
    sadness: 'bg-blue-100 text-blue-800',
    anger: 'bg-red-100 text-red-800',
    fear: 'bg-purple-100 text-purple-800',
    love: 'bg-pink-100 text-pink-800',
    surprise: 'bg-green-100 text-green-800'
  }
  return classes[emotion] || 'bg-gray-100 text-gray-800'
}

const getEmotionLabel = (emotion) => {
  return emotionLabels[emotion] || emotion
}

const formatDate = (dateString) => {
  const date = new Date(dateString)
  const now = new Date()
  const diff = now - date
  
  const minutes = Math.floor(diff / 60000)
  const hours = Math.floor(diff / 3600000)
  const days = Math.floor(diff / 86400000)
  
  if (minutes < 1) return 'Baru saja'
  if (minutes < 60) return `${minutes} menit lalu`
  if (hours < 24) return `${hours} jam lalu`
  if (days < 7) return `${days} hari lalu`
  
  return date.toLocaleDateString('id-ID', { 
    day: 'numeric', 
    month: 'short',
    year: date.getFullYear() !== now.getFullYear() ? 'numeric' : undefined
  })
}
</script>
