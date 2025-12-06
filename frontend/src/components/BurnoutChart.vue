<template>
  <div class="chart-container">
    <Line :data="chartData" :options="chartOptions" />
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { Line } from 'vue-chartjs'
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend,
  Filler
} from 'chart.js'

ChartJS.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend,
  Filler
)

const props = defineProps({
  trendData: {
    type: Object,
    required: true
  }
})

const chartData = computed(() => ({
  labels: props.trendData.labels,
  datasets: [
    {
      label: 'Skor Burnout',
      data: props.trendData.burnout_scores,
      borderColor: '#A8D5BA',
      backgroundColor: 'rgba(168, 213, 186, 0.1)',
      fill: true,
      tension: 0.4,
      pointBackgroundColor: '#A8D5BA',
      pointBorderColor: '#fff',
      pointBorderWidth: 2,
      pointRadius: 5,
      pointHoverRadius: 7
    }
  ]
}))

const chartOptions = {
  responsive: true,
  maintainAspectRatio: true,
  plugins: {
    legend: {
      display: false
    },
    tooltip: {
      backgroundColor: 'rgba(255, 255, 255, 0.95)',
      titleColor: '#374151',
      bodyColor: '#374151',
      borderColor: '#A8D5BA',
      borderWidth: 1,
      padding: 12,
      displayColors: false,
      callbacks: {
        label: (context) => `Burnout: ${context.parsed.y}`
      }
    }
  },
  scales: {
    y: {
      beginAtZero: true,
      max: 100,
      ticks: {
        color: '#9CA3AF'
      },
      grid: {
        color: '#F5F5F5'
      }
    },
    x: {
      ticks: {
        color: '#9CA3AF'
      },
      grid: {
        display: false
      }
    }
  }
}
</script>

<style scoped>
.chart-container {
  position: relative;
  height: 300px;
}
</style>
