import api from './client'

export const authAPI = {
  register(data) {
    return api.post('/register', data)
  },
  
  login(credentials) {
    return api.post('/login', credentials)
  },
  
  logout() {
    return api.post('/logout')
  },
  
  getProfile() {
    return api.get('/profile')
  },
  
  deleteAccount() {
    return api.delete('/profile')
  }
}

export const journalAPI = {
  getAll(page = 1) {
    return api.get('/journals', { params: { page } })
  },
  
  getOne(id) {
    return api.get(`/journals/${id}`)
  },
  
  create(data) {
    return api.post('/journals', data)
  },
  
  delete(id) {
    return api.delete(`/journals/${id}`)
  }
}

export const analysisAPI = {
  getAll(page = 1) {
    return api.get('/analysis-results', { params: { page } })
  },
  
  getLatest() {
    return api.get('/analysis-results/latest')
  },
  
  getWeeklyTrend() {
    return api.get('/analysis-results/weekly-trend')
  }
}

export const recommendationAPI = {
  getRecommendations() {
    return api.get('/recommendations')
  },
  
  getDailyAffirmation() {
    return api.get('/daily-affirmation')
  }
}

export const chatAPI = {
  getConversations() {
    return api.get('/chat/conversations')
  },
  
  getConversation(id) {
    return api.get(`/chat/conversations/${id}`)
  },
  
  sendMessage(data) {
    return api.post('/chat/send', data)
  },
  
  deleteConversation(id) {
    return api.delete(`/chat/conversations/${id}`)
  }
}

export const communityAPI = {
  getStories(page = 1) {
    return api.get('/community/stories', { params: { page } })
  },
  
  shareStory(data) {
    return api.post('/community/share', data)
  },
  
  unshareStory(id) {
    return api.delete(`/community/stories/${id}`)
  },
  
  reactToStory(id, emoji) {
    return api.post(`/community/stories/${id}/react`, { emoji })
  },
  
  commentOnStory(id, content) {
    return api.post(`/community/stories/${id}/comment`, { content })
  },
  
  getComments(id) {
    return api.get(`/community/stories/${id}/comments`)
  },
  
  checkShared(journalId) {
    return api.get(`/community/check-shared/${journalId}`)
  }
}
