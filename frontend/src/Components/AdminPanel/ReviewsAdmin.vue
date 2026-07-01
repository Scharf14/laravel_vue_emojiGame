<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import apiClient from '@/utils/api.js'

const router = useRouter()

function goToAdminPanel() {
  router.push('/admin')
}

const reviews = ref([])
const loading = ref(true)

// Загрузка отзывов с бэка
async function fetchReviews() {
  loading.value = true
  try {
    const response = await apiClient.get('/admin/reviews')
    reviews.value = response.data
  } catch (error) {
    console.error('Ошибка загрузки отзывов:', error)
  } finally {
    loading.value = false
  }
}

// Отметить отзыв как прочитанный
async function markAsRead(reviewId) {
  try {
    await apiClient.patch(`/admin/reviews/${reviewId}/read`)
    // Обновляем локально статус
    const review = reviews.value.find(r => r.id === reviewId)
    if (review) review.is_read = true
  } catch (error) {
    console.error('Ошибка при отметке прочитанного:', error)
  }
}

// Удалить отзыв
async function deleteReview(reviewId) {
  if (!confirm('Удалить отзыв?')) return
  try {
    await apiClient.delete(`/admin/reviews/${reviewId}`)
    reviews.value = reviews.value.filter(r => r.id !== reviewId)
  } catch (error) {
    console.error('Ошибка удаления отзыва:', error)
  }
}

onMounted(() => {
  fetchReviews()
})
</script>

<template>
  <div class="reviews-container">
    <button class="back-btn" @click="goToAdminPanel">← Админ панель</button>

    <div v-if="loading" class="loading">Загрузка отзывов...</div>

    <div v-else>
      <div class="reviews-header">
        <h2>Отзывы и обращения</h2>
        <span class="badge">Всего: {{ reviews.length }}</span>
      </div>

      <div v-if="reviews.length === 0" class="empty-state">
        Нет отзывов
      </div>

      <div v-else class="reviews-list">
        <div v-for="review in reviews" :key="review.id" class="review-card" :class="{ unread: !review.is_read }">
          <div class="review-header">
            <div class="user-info">
              <span class="user-name">{{ review.user_name || 'Аноним' }}</span>
              <span class="user-email">{{ review.user_email }}</span>
              <span class="review-date">{{ new Date(review.created_at).toLocaleString() }}</span>
            </div>
            <div class="review-actions">
              <button v-if="!review.is_read" @click="markAsRead(review.id)" class="mark-read-btn" title="Отметить прочитанным">✅</button>
              <button @click="deleteReview(review.id)" class="delete-btn" title="Удалить">🗑️</button>
            </div>
          </div>
          <div class="review-content">
            {{ review.message }}
          </div>
          <div v-if="review.rating" class="review-rating">
            Оценка: {{ review.rating }} / 5
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.reviews-container {
  background: #2d2e33;
  padding: 2rem;
  border-radius: 12px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  width: 900px;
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
.back-btn:hover {
  opacity: 1;
}

.loading {
  text-align: center;
  color: #f2e3cc;
  padding: 2rem;
}

.reviews-header {
  display: flex;
  justify-content: space-between;
  align-items: baseline;
  margin-bottom: 1.5rem;
  flex-wrap: wrap;
}
.reviews-header h2 {
  color: #f2e3cc;
  font-size: 1.4rem;
  margin: 0;
  font-weight: normal;
}
.badge {
  background: rgba(242, 227, 204, 0.2);
  padding: 0.2rem 0.7rem;
  border-radius: 20px;
  color: #f2e3cc;
  font-size: 0.8rem;
}

.empty-state {
  text-align: center;
  color: #a5a6b0;
  padding: 2rem;
}

.reviews-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.review-card {
  background: rgba(0, 0, 0, 0.25);
  border-radius: 10px;
  padding: 1rem;
  transition: all 0.2s;
  border-left: 3px solid transparent;
}
.review-card.unread {
  background: rgba(242, 227, 204, 0.1);
  border-left-color: #f2e3cc;
}
.review-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 0.6rem;
  flex-wrap: wrap;
  gap: 0.5rem;
}
.user-info {
  display: flex;
  flex-wrap: wrap;
  align-items: baseline;
  gap: 0.8rem;
}
.user-name {
  color: #f2e3cc;
  font-weight: bold;
}
.user-email {
  color: #a5a6b0;
  font-size: 0.8rem;
}
.review-date {
  color: #6c6e7a;
  font-size: 0.75rem;
}
.review-actions {
  display: flex;
  gap: 0.5rem;
}
.mark-read-btn, .delete-btn {
  background: none;
  border: none;
  cursor: pointer;
  font-size: 1.1rem;
  padding: 0;
  opacity: 0.7;
  transition: opacity 0.2s;
  margin: 0;
  width: auto;
}
.mark-read-btn:hover, .delete-btn:hover {
  opacity: 1;
  background: none;
  transform: scale(1.05);
}
.review-content {
  color: #e0e0e0;
  font-size: 0.9rem;
  line-height: 1.4;
  margin-bottom: 0.5rem;
  word-break: break-word;
}
.review-rating {
  color: #f2e3cc;
  font-size: 0.8rem;
  opacity: 0.8;
}
</style>