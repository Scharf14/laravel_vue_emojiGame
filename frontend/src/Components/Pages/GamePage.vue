<script setup>
import {onMounted, reactive, ref} from 'vue'
import Level from '../Level.vue'
import AnswerOptions from '../AnswerOptions.vue';
import Layout from '../Layout.vue';
import apiClient from "@/utils/api.js";
import {useGameStatStore} from "../../../stores/GameStatistics.js";
import Experience from "@/Components/Experience.vue";
import MoviePanel from "@/Components/MoviePanel.vue";

const films = ref()
const rightFilmId = ref()
const rightAnswer = ref(null)
const rightDifficultyId = ref()
const imageUrl = reactive({
  value: null,
  isLoading: false
})
const storage = useGameStatStore()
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
let startTime = 0
function isLoadingMoviePanel() {
  imageUrl.isLoading = false
}
function getGameData() {
  apiClient.get('/game/data')
      .then(response => {
        films.value = response.data.films.map(film => ({name: film.name, id: film.id, difficult_id: film.difficult_id}))
        rightFilmId.value = response.data.correctFilm.id
        rightAnswer.value = response.data.films.find(film => film.id === rightFilmId.value).name
        rightDifficultyId.value = response.data.films.find(film => film.id === rightFilmId.value).difficult_id
        getFrame(rightFilmId.value)
      })
      .catch(error => {
        console.log('Перехват в getGameData', error)
      })
  startTime = Date.now()
}

function metricsData({timeSpent, filmName, filmId}){
  const is_correct = (filmName === rightAnswer.value) ? 1 : 0;
  console.log(is_correct);
  apiClient.post('/metric/store', {
    is_correct: is_correct,
    timeSpent: timeSpent,
    films_id: filmId
  })
}

function getFrame(rightFilmId) {
  imageUrl.isLoading = true
  apiClient.get('/game/frame/' + rightFilmId, {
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

function getStreakBonus() {
  const arr = streakTiers.length
  for (let i = arr - 1; i >= 0; i--) {
    if (storage.stats.winning_streak >= streakTiers[i].streak) {
      return streakTiers[i].bonus
    }
  }
  return 0
}

function answer(film) {
  const timeSpent = (Date.now() - startTime)
  const flag = film.name === rightAnswer.value
  const bonus = getStreakBonus()
  if (flag) {
    storage.stats.winning_streak++
    storage.stats.experience += rewardLimits[rightDifficultyId.value] + bonus
  } else {
    storage.stats.winning_streak = 0
    storage.stats.experience -= 200
  }
  storage.saveData()
  metricsData({timeSpent: timeSpent, filmId: film.id, filmName: film.name})
  getGameData()
}

onMounted(() => {
  storage.getStats()
  getGameData()
})

</script>

<template>
  <div class="container">
    <Layout
    >
      <div class="game-container">

        <Level :level="storage.stats.level"/>

        <Experience class="component-card experience"/>

        <MoviePanel class="component-card emoji-container" :imageUrl @isLoading="isLoadingMoviePanel"/>

        <AnswerOptions
            class="component-card answer-options"
            :films="films"
            @film=" film => { answer(film)}"
            @remove="storage.resetStats"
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

.component-card {
  background: white;
  border-radius: 12px;
  padding: 20px;
  margin-bottom: 20px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}
</style>