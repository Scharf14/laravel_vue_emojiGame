<script setup>
import {onMounted, reactive, ref} from 'vue'
import Level from '../Level.vue'
import WinningStreak from '../Experience.vue';
import AnswerOptions from '../AnswerOptions.vue';
import Layout from '../Layout.vue';
import Emoji from '../Image.vue';
import apiClient from "@/utils/api.js";
import {useGameStatStore} from "../../../stores/GameStatistics.js";
import {useAvatarStore} from "../../../stores/AvatarProfile.js";

const films = ref()
const imageUrl = ref(null)
const rightId = ref()
const rightAnswer = ref(null)
const storage = useGameStatStore()
const difficultiesId = ref()

const stats = reactive({
  level: storage.stats.level,
  winning_streak: storage.stats.winning_streak,
  experience: storage.stats.experience
})

const streakTiers = [
  {streak: 0, bonus: 0},
  {streak: 3, bonus: 50},
  {streak: 6, bonus: 100},
  {streak: 9, bonus: 150}
]

const rewardLimits = {
  1: 100,
  2: 150,
  3: 200
}


function getGameData() {
  apiClient.get('/game/data')
      .then(response => {
        films.value = response.data.films.map(film => film.name)
        rightId.value = response.data.correctFilm.id
        rightAnswer.value = response.data.films.find(film => film.id === rightId.value).name
        difficultiesId.value = response.data.films.find(film => film.id === rightId.value).difficult_id
        getFrame(rightId.value)
      })
      .catch(error => {
        console.log('Перехват в getGameData', error)
      })
}

function getFrame(rightId) {
  apiClient.get('/game/frame/' + rightId, {
    responseType: 'blob',
    headers: {
      'Cache-Control': 'no-cache',
    },
  })
      .then(response => {
        imageUrl.value = URL.createObjectURL(response.data)
      })
      .catch(error => {
        console.log(error)
      })
}


function saveData() {
  saveExperience()
  saveLevel()
  saveStreak()
}

function saveExperience() {
  apiClient.post('/game/statistics/save/experience', {
    experience: stats.experience
  })
      .then(response => {
        stats.experience = response.data.experience
      })
      .catch(error => {
        console.log('saveExp:', error)
      })
}

function saveLevel() {
  apiClient.post('/game/statistics/save/level', {
    experience: stats.experience
  })
      .then(response => {
        stats.level = response.data.level
      })
      .catch(error => {
        console.log('saveLevel:', error)
      })
}

function saveStreak() {
  apiClient.post('/game/statistics/save/streak', {
    winning_streak: stats.winning_streak
  })
      .then(response => {
        stats.winning_streak = response.data.winning_streak
      })
      .catch(error => {
        console.log('saveStreak:', error)
      })
}

function getStatistics() {
  apiClient.get('/game/statistics/me')
      .then(response => {
        stats.winning_streak = response.data.stats.winning_streak
        stats.experience = response.data.stats.experience
      })
      .catch(error => {
        console.log('saveData:', error)
      })
}

function getStreakBonus() {
  const arr = streakTiers.length
  for (let i = arr - 1; i >= 0; i--) {
    if (stats.winning_streak >= streakTiers[i].streak) {
      return streakTiers[i].bonus
    }
  }
  return 0
}

function answer(film) {
  const flag = film === rightAnswer.value
  const bonus = getStreakBonus()
  if (flag) {
    stats.winning_streak++
    stats.experience += rewardLimits[difficultiesId.value] + bonus

  } else {
    stats.winning_streak = 0
    stats.experience -= 200
  }


  storage.stats = stats
  saveData()
  getGameData()
}

function removeStats() {
  apiClient.post('/game/statistics/remove')
  storage.stats.winning_streak = 0
  storage.stats.experience = 0
  storage.stats.level = 0
}

onMounted(() => {
  getStatistics()
  getGameData()
})
</script>

<template>
  <div class="container">
    <Layout
    >
      <div class="game-container">

        <Level :level="storage.stats.level"/>

        <WinningStreak class="component-card experience"/>

        <Emoji class="component-card emoji-container" :imageUrl="imageUrl"/>

        <AnswerOptions
            class="component-card answer-options"
            :films="films"
            @film=" film => { answer(film) }"
            @remove="removeStats"
        />

      </div>
    </Layout>

  </div>
</template>

<style>
* {
  padding: 0;
  margin: 0;
}

body {
  background: #121524;
}

.game-container {

}

/* Общий стиль для всех компонентов */
.component-card {
  background: white;
  border-radius: 12px;
  padding: 20px;
  margin-bottom: 20px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);

}

/* Состояния для правильных/неправильных ответов */
.correct {
  border: 3px solid #68904D;
  background: #f0f9f0;
}

.incorrect {
  border: 3px solid #dc3545;
  background: #fdf2f2;
}

.feedback {
  text-align: center;
  padding: 10px;
  margin-top: 10px;
  border-radius: 6px;
  font-weight: bold;
}

.feedback.correct {
  color: #68904D;
  background: #f0f9f0;
}

.feedback.incorrect {
  color: #dc3545;
  background: #fdf2f2;
}
</style>