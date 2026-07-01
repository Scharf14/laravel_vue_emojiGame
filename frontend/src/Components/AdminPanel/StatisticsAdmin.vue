<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import apiClient from '@/utils/api.js'

const router = useRouter()

function goToAdminPanel() {
  router.push('/admin')
}

// Данные статистики
const stats = ref({
  total_users: 0,
  total_guesses: 0,
  correct_percent: 0,
  total_films: 0,
  total_frames: 0,
  top_easy_films: [],      // фильмы, которые угадывают чаще всего
  top_hard_films: [],      // фильмы, которые ошибаются чаще всего
  daily_activity: []       // массив { date, guesses }
})

const loading = ref(true)

// Загрузка статистики с бэка
async function fetchStatistics() {
  loading.value = true
  try {
    const response = await apiClient.get('/admin/statistics')
    stats.value = response.data
  } catch (error) {
    console.error('Ошибка загрузки статистики:', error)
  } finally {
    loading.value = false
  }
}

// Экспорт в CSV (простой пример)
function exportToCSV() {
  let csvContent = "data:text/csv;charset=utf-8,"
  csvContent += "Метрика,Значение\n"
  csvContent += `Всего пользователей,${stats.value.total_users}\n`
  csvContent += `Всего догадок,${stats.value.total_guesses}\n`
  csvContent += `Процент правильных,${stats.value.correct_percent}%\n`
  csvContent += `Всего фильмов,${stats.value.total_films}\n`
  csvContent += `Всего кадров,${stats.value.total_frames}\n\n`

  csvContent += "Топ лёгких фильмов (по правильным ответам)\n"
  csvContent += "Фильм,Правильных ответов\n"
  stats.value.top_easy_films.forEach(film => {
    csvContent += `${film.name},${film.correct_count}\n`
  })

  csvContent += "\nТоп сложных фильмов (по ошибкам)\n"
  csvContent += "Фильм,Ошибок\n"
  stats.value.top_hard_films.forEach(film => {
    csvContent += `${film.name},${film.error_count}\n`
  })

  const encodedUri = encodeURI(csvContent)
  const link = document.createElement('a')
  link.setAttribute('href', encodedUri)
  link.setAttribute('download', 'statistics.csv')
  document.body.appendChild(link)
  link.click()
  document.body.removeChild(link)
}

onMounted(() => {
  fetchStatistics()
})
</script>

<template>
  <div class="statistics-container">
    <button class="back-btn" @click="goToAdminPanel">← Админ панель</button>

    <div v-if="loading" class="loading">Загрузка статистики...</div>

    <div v-else>
      <!-- Карточки основных метрик -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-label">Пользователей</div>
          <div class="stat-value">{{ stats.total_users }}</div>
        </div>
        <div class="stat-card">
          <div class="stat-label">Всего догадок</div>
          <div class="stat-value">{{ stats.total_guesses }}</div>
        </div>
        <div class="stat-card">
          <div class="stat-label">Правильных ответов</div>
          <div class="stat-value">{{ stats.correct_percent }}%</div>
        </div>
        <div class="stat-card">
          <div class="stat-label">Фильмов в базе</div>
          <div class="stat-value">{{ stats.total_films }}</div>
        </div>
        <div class="stat-card">
          <div class="stat-label">Кадров в игре</div>
          <div class="stat-value">{{ stats.total_frames }}</div>
        </div>
      </div>

      <!-- Две таблицы: лёгкие и сложные фильмы -->
      <div class="two-columns">
        <div class="table-block">
          <h3>🎯 Самые угадываемые фильмы</h3>
          <table class="stats-table">
            <thead>
            <tr><th>Фильм</th><th>Правильных ответов</th></tr>
            </thead>
            <tbody>
            <tr v-for="film in stats.top_easy_films" :key="film.id">
              <td>{{ film.name }}</td>
              <td>{{ film.correct_count }}</td>
            </tr>
            <tr v-if="stats.top_easy_films.length === 0">
              <td colspan="2">Нет данных</td>
            </tr>
            </tbody>
          </table>
        </div>

        <div class="table-block">
          <h3>💔 Самые ошибочные фильмы</h3>
          <table class="stats-table">
            <thead>
            <tr><th>Фильм</th><th>Ошибок</th></tr>
            </thead>
            <tbody>
            <tr v-for="film in stats.top_hard_films" :key="film.id">
              <td>{{ film.name }}</td>
              <td>{{ film.error_count }}</td>
            </tr>
            <tr v-if="stats.top_hard_films.length === 0">
              <td colspan="2">Нет данных</td>
            </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Активность по дням -->
      <div class="activity-block">
        <h3>📅 Активность по дням (последние 30 дней)</h3>
        <div class="activity-list">
          <div v-for="day in stats.daily_activity" :key="day.date" class="activity-row">
            <span class="activity-date">{{ day.date }}</span>
            <div class="activity-bar-container">
              <div class="activity-bar" :style="{ width: (day.guesses / maxActivity) * 100 + '%' }"></div>
              <span class="activity-count">{{ day.guesses }} догадок</span>
            </div>
          </div>
          <div v-if="stats.daily_activity.length === 0" class="no-data">Нет активности за этот период</div>
        </div>
      </div>

      <!-- Кнопка экспорта -->
      <div class="export-btn-wrapper">
        <button @click="exportToCSV" class="export-btn">📎 Экспорт в CSV</button>
      </div>
    </div>
  </div>
</template>

<style scoped>
.statistics-container {
  background: #2d2e33;
  padding: 2rem;
  border-radius: 12px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  width: 1000px;
  max-width: 90%;
  margin: 0 auto;
  border: 1px solid #f2e3cc;
}

.back-btn {
  background: none;
  border: none;
  color: #f2e3cc;
  font-size: 0.9rem;
  cursor: pointer;
  padding: 0;
  margin-bottom: 1.5rem;
  opacity: 0.7;
  transition: opacity 0.2s;
}
.back-btn:hover { opacity: 1; }

.loading {
  text-align: center;
  color: #f2e3cc;
  padding: 2rem;
}

/* Сетка карточек */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 1rem;
  margin-bottom: 2rem;
}
.stat-card {
  background: rgba(0, 0, 0, 0.3);
  border-radius: 12px;
  padding: 1rem;
  text-align: center;
}
.stat-label {
  color: #a5a6b0;
  font-size: 0.8rem;
  margin-bottom: 0.5rem;
}
.stat-value {
  color: #f2e3cc;
  font-size: 2rem;
  font-weight: bold;
}

/* Две колонки */
.two-columns {
  display: flex;
  gap: 2rem;
  margin-bottom: 2rem;
  flex-wrap: wrap;
}
.table-block {
  flex: 1;
  min-width: 200px;
}
.table-block h3 {
  color: #f2e3cc;
  font-size: 1.1rem;
  margin-top: 0;
  margin-bottom: 1rem;
  font-weight: normal;
}
.stats-table {
  width: 100%;
  border-collapse: collapse;
  background: rgba(0, 0, 0, 0.2);
  border-radius: 8px;
  overflow: hidden;
}
.stats-table th,
.stats-table td {
  padding: 0.6rem 0.8rem;
  text-align: left;
  color: #f2e3cc;
  border-bottom: 1px solid #3a3c44;
}
.stats-table th {
  background: #1e1f24;
  font-weight: normal;
  opacity: 0.8;
}
.stats-table tr:last-child td {
  border-bottom: none;
}

/* Активность */
.activity-block {
  margin-bottom: 2rem;
}
.activity-block h3 {
  color: #f2e3cc;
  font-size: 1.1rem;
  margin-top: 0;
  margin-bottom: 1rem;
  font-weight: normal;
}
.activity-list {
  background: rgba(0, 0, 0, 0.2);
  border-radius: 8px;
  padding: 0.8rem;
}
.activity-row {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 0.6rem;
}
.activity-date {
  width: 90px;
  color: #a5a6b0;
  font-size: 0.85rem;
}
.activity-bar-container {
  flex: 1;
  background: #1e1f24;
  border-radius: 20px;
  height: 28px;
  position: relative;
  overflow: hidden;
}
.activity-bar {
  background: #f2e3cc;
  height: 100%;
  width: 0%;
  border-radius: 20px;
  transition: width 0.3s;
}
.activity-count {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  font-size: 0.75rem;
  color: #1e1f24;
  font-weight: bold;
  mix-blend-mode: difference;
}
.no-data {
  color: #a5a6b0;
  text-align: center;
  padding: 1rem;
}

/* Кнопка экспорта */
.export-btn-wrapper {
  text-align: center;
  margin-top: 1rem;
}
.export-btn {
  background: rgba(242, 227, 204, 0.15);
  border: 1px solid #f2e3cc;
  color: #f2e3cc;
  padding: 0.6rem 1.5rem;
  border-radius: 30px;
  cursor: pointer;
  font-size: 0.85rem;
  transition: all 0.2s;
}
.export-btn:hover {
  background: rgba(242, 227, 204, 0.3);
}
</style>