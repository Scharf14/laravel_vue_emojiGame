<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import apiClient from '@/utils/api.js'

const router = useRouter()

// Состояния
const users = ref([])
const loading = ref(false)
const error = ref('')
const searchQuery = ref('')
const editingId = ref(null) // null = режим добавления

// Форма
const form = reactive({
  name: '',
  email: '',
  password: '',
  role: 'user',
  active: true
})

// Фильтрация по имени или email
const filteredUsers = computed(() => {
  const query = searchQuery.value.toLowerCase().trim()
  if (!query) return users.value
  return users.value.filter(user =>
      user.name.toLowerCase().includes(query) ||
      user.email.toLowerCase().includes(query)
  )
})

// Загрузка списка
// async function fetchUsers() {
//   loading.value = true
//   error.value = ''
//   try {
//     const res = await apiClient.get('/admin/users')
//     users.value = res.data
//   } catch (err) {
//     console.error(err)
//     error.value = 'Ошибка загрузки пользователей'
//   } finally {
//     loading.value = false
//   }
// }

function fetchUsers() {
  loading.value = true
  error.value = ''
  try {
    apiClient.post('/admin/users')
  } catch (error) {
    console.log(error)
    error.value = 'Ошибка загрузки пользователей'
  } finally {
    loading.value = false
  }
}

// Сброс формы и режима
function resetForm() {
  form.name = ''
  form.email = ''
  form.password = ''
  form.role = 'user'
  form.active = true
  editingId.value = null
  error.value = ''
}

// Заполнить форму для редактирования
function editUser(user) {
  editingId.value = user.id
  form.name = user.name
  form.email = user.email
  form.password = '' // пароль не показываем
  form.role = user.role
  form.active = user.active
}

// Отмена редактирования
function cancelEdit() {
  resetForm()
}

// Валидация
function validate() {
  if (!form.name.trim()) {
    error.value = 'Имя обязательно'
    return false
  }
  if (!form.email.trim()) {
    error.value = 'Email обязателен'
    return false
  }
  const emailRegex = /^[^\s@]+@([^\s@]+\.)+[^\s@]+$/
  if (!emailRegex.test(form.email)) {
    error.value = 'Некорректный email'
    return false
  }
  if (!editingId.value && !form.password.trim()) {
    error.value = 'Пароль обязателен при создании'
    return false
  }
  if (form.password && form.password.length < 4) {
    error.value = 'Пароль должен быть не менее 4 символов'
    return false
  }
  return true
}

// Создание или обновление
async function submitForm() {
  if (!validate()) return

  loading.value = true
  error.value = ''
  try {
    const payload = {
      name: form.name,
      email: form.email,
      role: form.role,
      active: form.active
    }
    if (form.password) payload.password = form.password

    if (editingId.value) {
      await apiClient.put(`/admin/users/${editingId.value}`, payload)
    } else {
      await apiClient.post('/admin/users', payload)
    }
    await fetchUsers()
    resetForm()
  } catch (err) {
    console.error(err)
    error.value = editingId.value ? 'Ошибка обновления' : 'Ошибка создания'
  } finally {
    loading.value = false
  }
}

// Удаление
async function deleteUser(id) {
  if (!confirm('Удалить пользователя? Действие необратимо.')) return
  loading.value = true
  try {
    await apiClient.delete(`/admin/users/${id}`)
    if (editingId.value === id) resetForm()
    await fetchUsers()
  } catch (err) {
    console.error(err)
    error.value = 'Ошибка удаления'
  } finally {
    loading.value = false
  }
}

// Назад в админку
function goToAdminPanel() {
  router.push('/admin')
}

onMounted(fetchUsers)
</script>

<template>
  <div class="users-admin">
    <button class="back-btn" @click="goToAdminPanel">← Админ панель</button>
    <h2 class="title">👥 Пользователи</h2>

    <!-- Поиск -->
    <div class="search-bar">
      <input
          v-model="searchQuery"
          type="text"
          placeholder="🔍 Поиск по имени или email..."
          class="search-input"
      />
    </div>

    <!-- Глобальная ошибка -->
    <div v-if="error" class="error-msg">{{ error }}</div>

    <!-- Список пользователей -->
    <div class="users-list">
      <div class="list-header">
        <span>Имя</span>
        <span>Email</span>
        <span>Роль</span>
        <span>Статус</span>
        <span></span>
      </div>
      <div v-if="loading && !users.length" class="loading">Загрузка...</div>
      <div
          v-for="user in filteredUsers"
          :key="user.id"
          class="user-row"
          :class="{ editing: editingId === user.id }"
      >
        <span class="user-name">{{ user.name }}</span>
        <span class="user-email">{{ user.email }}</span>
        <span>
          <span :class="['role-badge', user.role]">{{ user.role }}</span>
        </span>
        <span>
          <span :class="['status-badge', user.active ? 'active' : 'inactive']">
            {{ user.active ? 'Активен' : 'Заблокирован' }}
          </span>
        </span>
        <span class="actions">
          <button class="edit-btn" @click="editUser(user)">✏️</button>
          <button class="delete-btn" @click="deleteUser(user.id)">🗑️</button>
        </span>
      </div>
      <div v-if="!loading && filteredUsers.length === 0" class="empty">
        Пользователи не найдены
      </div>
    </div>

    <!-- Форма добавления / редактирования -->
    <div class="form-card">
      <h3>{{ editingId ? '✏️ Редактировать' : '➕ Новый пользователь' }}</h3>
      <div class="form-group">
        <label>Имя *</label>
        <input v-model="form.name" type="text" placeholder="Иван Петров" />
      </div>
      <div class="form-group">
        <label>Email *</label>
        <input v-model="form.email" type="email" placeholder="ivan@example.com" />
      </div>
      <div class="form-group">
        <label>{{ editingId ? 'Новый пароль (оставьте пустым, чтобы не менять)' : 'Пароль *' }}</label>
        <input v-model="form.password" type="password" placeholder="****" />
      </div>
      <div class="form-row">
        <div class="form-group half">
          <label>Роль</label>
          <select v-model="form.role">
            <option value="user">Пользователь</option>
            <option value="moderator">Модератор</option>
            <option value="admin">Администратор</option>
          </select>
        </div>
        <div class="form-group half checkbox">
          <label>
            <input v-model="form.active" type="checkbox" />
            Активен
          </label>
        </div>
      </div>
      <div class="form-buttons">
        <button class="submit-btn" @click="submitForm" :disabled="loading">
          {{ editingId ? 'Сохранить' : 'Создать' }}
        </button>
        <button v-if="editingId" class="cancel-btn" @click="cancelEdit">Отмена</button>
      </div>
    </div>
  </div>
</template>

<style scoped>
.users-admin {
  background: #2d2e33;
  padding: 2rem;
  border-radius: 12px;
  border: 1px solid #f2e3cc;
  max-width: 1000px;
  margin: 0 auto;
  color: #f2e3cc;
}
.back-btn {
  background: none;
  border: none;
  color: #f2e3cc;
  opacity: 0.7;
  cursor: pointer;
  margin-bottom: 1.2rem;
}
.back-btn:hover { opacity: 1; }
.title {
  text-align: center;
  margin-bottom: 1.5rem;
  font-weight: normal;
}
.search-bar {
  margin-bottom: 1.5rem;
}
.search-input {
  width: 100%;
  padding: 0.6rem;
  background: #1e1f24;
  border: 1px solid #3a3c44;
  border-radius: 8px;
  color: #f2e3cc;
}
.error-msg {
  background: rgba(255, 80, 80, 0.2);
  border-left: 4px solid #ff5252;
  padding: 0.6rem;
  margin-bottom: 1rem;
  border-radius: 6px;
}
.users-list {
  background: rgba(0,0,0,0.2);
  border-radius: 10px;
  overflow-x: auto;
  margin-bottom: 2rem;
}
.list-header, .user-row {
  display: grid;
  grid-template-columns: 1.5fr 2fr 0.8fr 0.8fr 70px;
  gap: 0.5rem;
  padding: 0.7rem 1rem;
  align-items: center;
  border-bottom: 1px solid #3a3c44;
}
.list-header {
  background: #1e1f24;
  font-weight: bold;
  font-size: 0.85rem;
}
.user-row.editing {
  background: rgba(242,227,204,0.1);
}
.user-name, .user-email {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.role-badge, .status-badge {
  display: inline-block;
  padding: 0.2rem 0.6rem;
  border-radius: 20px;
  font-size: 0.75rem;
  text-align: center;
}
.role-badge.user { background: #1e88e5; }
.role-badge.moderator { background: #ffb74d; color: #1e1f24; }
.role-badge.admin { background: #e53935; }
.status-badge.active { background: #2e7d32; }
.status-badge.inactive { background: #555; }
.actions {
  display: flex;
  gap: 0.4rem;
}
.edit-btn, .delete-btn {
  background: none;
  border: none;
  cursor: pointer;
  font-size: 1.1rem;
  opacity: 0.7;
}
.edit-btn:hover { opacity: 1; }
.delete-btn:hover { opacity: 1; color: #ff8888; }
.loading, .empty {
  text-align: center;
  padding: 1.5rem;
  color: #aaa;
}
.form-card {
  background: rgba(0,0,0,0.2);
  padding: 1.2rem;
  border-radius: 10px;
}
.form-card h3 {
  margin-bottom: 1rem;
  font-weight: normal;
}
.form-group {
  margin-bottom: 1rem;
}
.form-group label {
  display: block;
  font-size: 0.85rem;
  margin-bottom: 0.3rem;
  opacity: 0.8;
}
.form-group input, .form-group select {
  width: 100%;
  padding: 0.6rem;
  background: #1e1f24;
  border: 1px solid #3a3c44;
  border-radius: 8px;
  color: #f2e3cc;
}
.form-row {
  display: flex;
  gap: 1rem;
}
.form-group.half {
  flex: 1;
}
.checkbox label {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  cursor: pointer;
}
.checkbox input {
  width: auto;
  transform: scale(1.1);
}
.form-buttons {
  display: flex;
  gap: 0.8rem;
  margin-top: 1rem;
}
.submit-btn, .cancel-btn {
  flex: 1;
  background: rgba(242,227,204,0.15);
  border: 1px solid #f2e3cc;
  padding: 0.6rem;
  border-radius: 8px;
  color: #f2e3cc;
  cursor: pointer;
  transition: 0.2s;
}
.submit-btn:hover, .cancel-btn:hover {
  background: rgba(242,227,204,0.3);
}
.cancel-btn {
  background: rgba(255,80,80,0.2);
  border-color: #ff8888;
}
</style>