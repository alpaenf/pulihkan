import { defineStore } from 'pinia'
import { ref } from 'vue'
import { journalAPI, analysisAPI } from '@/api'

export const useJournalStore = defineStore('journal', () => {
  const journals = ref([])
  const currentJournal = ref(null)
  const latestAnalysis = ref(null)
  const weeklyTrend = ref(null)
  const loading = ref(false)
  const error = ref(null)

  const fetchJournals = async (page = 1) => {
    try {
      loading.value = true
      error.value = null
      const response = await journalAPI.getAll(page)
      journals.value = response.data.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Gagal memuat jurnal'
      throw err
    } finally {
      loading.value = false
    }
  }

  const fetchJournal = async (id) => {
    try {
      loading.value = true
      error.value = null
      const response = await journalAPI.getOne(id)
      currentJournal.value = response.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Gagal memuat jurnal'
      throw err
    } finally {
      loading.value = false
    }
  }

  const createJournal = async (data) => {
    try {
      loading.value = true
      error.value = null
      const response = await journalAPI.create(data)
      
      // Refresh journals list
      await fetchJournals()
      
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Gagal menyimpan jurnal'
      throw err
    } finally {
      loading.value = false
    }
  }

  const deleteJournal = async (id) => {
    try {
      loading.value = true
      error.value = null
      await journalAPI.delete(id)
      
      // Remove from list
      journals.value = journals.value.filter(j => j.id !== id)
      
      // If the deleted journal was the latest analysis, refresh it
      if (latestAnalysis.value && latestAnalysis.value.journal_id === id) {
        try {
          await fetchLatestAnalysis()
        } catch (err) {
          // No more analysis available, clear it
          latestAnalysis.value = null
        }
      }
      
    } catch (err) {
      error.value = err.response?.data?.message || 'Gagal menghapus jurnal'
      throw err
    } finally {
      loading.value = false
    }
  }

  const fetchLatestAnalysis = async () => {
    try {
      loading.value = true
      error.value = null
      const response = await analysisAPI.getLatest()
      latestAnalysis.value = response.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Belum ada analisis'
      latestAnalysis.value = null
      throw err
    } finally {
      loading.value = false
    }
  }

  const fetchWeeklyTrend = async () => {
    try {
      loading.value = true
      error.value = null
      const response = await analysisAPI.getWeeklyTrend()
      weeklyTrend.value = response.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Gagal memuat tren'
      throw err
    } finally {
      loading.value = false
    }
  }

  return {
    journals,
    currentJournal,
    latestAnalysis,
    weeklyTrend,
    loading,
    error,
    fetchJournals,
    fetchJournal,
    createJournal,
    deleteJournal,
    fetchLatestAnalysis,
    fetchWeeklyTrend
  }
})
