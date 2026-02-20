<script setup>
import apiClient from "@/utils/api.js";
import {useRouter} from 'vue-router';
import {onMounted} from "vue";
import {useGameStatStore} from "../../stores/GameStatistics.js";
import {useAvatarStore} from "../../stores/AvatarProfile.js";

const router = useRouter();
const avatarStore = useAvatarStore()
const statStore = useGameStatStore()

function logout() {
  apiClient.post('/auth/logout')
      .then(response => {
        localStorage.removeItem('token')
        localStorage.removeItem('user')
        localStorage.removeItem('stat')

        router.push('/authorization')
      })
      .catch(error => {
        console.error('5. Ошибка logout:', {
          message: error.message,
          status: error.response?.status,
          data: error.response?.data
        })
      })
}

onMounted(() => {
  statStore.getStats()
  avatarStore.getAvatar()
})
</script>

<template>
  <div class="container">
    <header>
      <div class="component-card layout">
        <nav>
          <ul>
            <li>
              <router-link to="/admin" class="router-link">Admin panel</router-link>
            </li>
            <li>
              <router-link to="/registration" class="router-link">Registration</router-link>
            </li>
            <li>
              <router-link to="/authorization" class="router-link">login</router-link>
            </li>
            <li @click="logout">
              <router-link to="/authorization" class="router-link">logout</router-link>
            </li>
            <li>
              <router-link to="/" class="router-link">Play</router-link>
            </li>
            <li>
              <div class="exp"> Winning streak: {{ statStore.stats.winning_streak }}</div>
              <br>
              <div class="exp"> Level: {{ statStore.stats.level }}</div>
            </li>
            <li>
              <router-link to="/profile">
                <img :src="avatarStore.avatar">
              </router-link>
            </li>
          </ul>
        </nav>
      </div>
    </header>
  </div>
  <slot></slot>
</template>

<style scoped>

.container {
  padding: 20px;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.layout {
  background: #2d2e33;
  color: #f2e3cc;
  text-align: center;
  width: 50%;
  margin: 0 auto;
  border: 2px solid #f2e3cc;
}

a, .router-link {
  text-decoration: none;
  color: #f2e3cc;
}

ul {
  list-style: none;
  background: #2d2e33;
  display: flex;
  justify-content: center;
}

li {
  padding: 10px 30px;
}

img {
  width: 80px;
  height: 90px; /* фиксированная высота */
  object-fit: cover;
  border: 3px solid #f2e3cc;
  border-radius: 10px;
}
</style>