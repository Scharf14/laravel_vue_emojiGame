<script setup>
import Layout from "@/Components/Layout.vue";
import {computed, onMounted, ref} from "vue";
import apiClient from "@/utils/api.js";
import {useGameStatStore} from "../../../stores/GameStatistics.js";
import {useAvatarStore} from "../../../stores/AvatarProfile.js";

const avatarStore = useAvatarStore()
const statStore = useGameStatStore()

const user = ref({
  name: '',
  email: '',
})

const profile = JSON.parse(localStorage.getItem('user'))

const computedLevel = computed(() => {
  return Math.floor(statStore.stats.experience / 1000)
})


function storeAvatar() {
  const data = new FormData()
  data.append('path_to_avatar', avatarStore.avatar)
  apiClient.post('/profile/avatar/store', data, {
        headers: {
          "Content-Type": 'multipart/form-data'
        }
      }
  )
      .then(response => {
        avatarStore.getAvatar()
      })
      .catch(e => {
        console.log(e)
      })
}

function uploadAvatar() {
  const data = new FormData()
  data.append('path_to_avatar', avatarStore.avatar)
  apiClient.post('/profile/avatar/upload', data, {
        headers: {
          "Content-Type": 'multipart/form-data'
        }
      }
  )
      .then(response => {
        avatarStore.getAvatar()
      })
      .catch(e => {
        console.log(e)
      })
}

function callAvatarMethods() {
  storeAvatar();
  uploadAvatar()
}

onMounted(() => {
  avatarStore.getAvatar()
})

function handleFileUpload(event) {
  avatarStore.avatar = event.target.files[0]
}

function showLog() {
  console.log('hello world')
}

</script>

<template>
  <Layout>
    <div class="container-profile">
      <div class="title">
        <span>Player profile</span>
      </div>
      <div class="profile-content">
        <div class="avatar-section">
          <div class="avatar">
            <img :src="avatarStore.avatar" alt="">
          </div>
        </div>
        <div class="profile-section">
          <div class="data-name">Name: {{ profile.name }}</div>
          <div class="data-email">Mail: {{ profile.email }}</div>
          <div class="send-data-avatar">
            <input type="file" id="avatar-input" @change="handleFileUpload">
            <label for="avatar-input" class="custom-file-btn">Take avatar</label>
            <button type="submit" class="submit-btn" @click="callAvatarMethods">Change</button>
          </div>
          <div class="change-name">
            <button class="custom-file-btn" @click="showLog">Change name</button>
          </div>
        </div>
      </div>
      <div class="game-data">
        <div class="game-item">Experience: {{ statStore.stats.experience }}</div>
        <div class="game-item">Level: {{ computedLevel }}</div>
        <div class="game-item">Winning streak: {{ statStore.stats.winningStreak }}</div>
      </div>
    </div>
  </Layout>

</template>

<style scoped>

.container-profile {
  margin: 140px auto;
  background: #2d2e33;
  border-radius: 12px;
  padding: 24px;
  max-width: 420px;
  min-width: 380px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  border: 1px solid #eaeaea;
  transition: padding 0.2s ease;
}

.button-change-name {
  font-size: 20px;
  background: #2d2e33;
  border: none;
  color: white;
  cursor: pointer;
  width: 100px;
}

.title {
  text-align: center;
  margin-bottom: 24px;
  padding-bottom: 12px;
  border-bottom: 2px solid #f0f0f0;
}

.title span {
  font-size: 22px;
  font-weight: 600;
  color: #f2e3cc;
  letter-spacing: 0.5px;
}

.profile-content {
  display: flex;
  align-items: flex-start;
  gap: 20px;
  margin-bottom: 24px;
}

.avatar-section {
  flex-shrink: 0;
}

.avatar {
  width: 100px;
  height: 100px;
  border-radius: 8px;
  background: linear-gradient(135deg, #f5f5f5, #f2e3cc);
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  border: 2px solid #f0f0f0;
}

.avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;

}

.profile-section {
  display: flex;
  flex-direction: column;
  gap: 8px;
  flex-grow: 1;
}

.data-name {
  font-size: 20px;
  font-weight: 600;
  color: white;
  line-height: 1.3;
}

.data-email {
  font-size: 20px;
  color: white;
  padding: 6px 0;
  border-radius: 6px;
}

.game-data {
  padding-top: 20px;
  border-top: 1px solid #f0f0f0;
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
  gap: 12px;
}

.game-data * {
  font-size: 16px;
  font-weight: 500;
  color: white;
  padding: 10px;
  text-align: center;
  border-radius: 6px;
  border: 1px solid #f2e3cc;
  background: transparent;
  min-height: 44px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.send-data-avatar {
  display: inline-block;
}

.send-data-avatar input[type="file"] {
  display: none; /* Прячем стандартный input */
}

.custom-file-btn {
  display: inline-block;
  background-color: #2d2e33;
  color: white;
  padding: 10px 20px;
  border-radius: 6px;
  border: 1px solid #f2e3cc;
  cursor: pointer;
  font-size: 14px;
  transition: background 0.2s;
}

.submit-btn {
  display: inline-block;
  color: white;
  background: #2d2e33;
  padding: 10px 20px;
  cursor: pointer;
  margin-left: 25px;
  border: 1px solid #f2e3cc;
  border-radius: 6px;
}
</style>
