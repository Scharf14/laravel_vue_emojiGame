<script setup>
import {ref} from 'vue'
import apiClient from "@/utils/api.js";
import {useGameStatStore} from "../../stores/GameStatistics.js";

const props = defineProps({
  films: Array
})
const emit = defineEmits(['film', 'remove'])
function answer(film) {
  emit('film', film)
}

function removeStats() {
  emit('remove')
}

const cinema = ref()

</script>

<template>
  <div class="options-container">
    <div class="main-bar">
      <h2>Answer options</h2>
      <div class="answers">
        <button
            v-for="film in films"
            @click="answer(film)"
        >
          {{ film.name }}
        </button>
      </div>
      <button class="get-films-api" @click="removeStats">REMOVESTATS</button>
    </div>
  </div>
</template>

<style scoped>

.get-films-api {
  border: none;
  display: block;
  margin: 15px 0;
  width: 100%;
  border-radius: 10px;
  height: 50px;
  background: #2d2e33;
  color: #f2e3cc;
  border-left: 4px solid #f2e3cc;
  cursor: pointer;
  transition: transform 0.3s ease;
}

.get-films-api:hover {
  transform: translateX(6px);
}


.options-container {
  max-width: 600px;
  margin: 30px auto;
  padding: 0 20px;
  font-family: 'Arial', sans-serif;
  background: #121524;
}

.main-bar {
  background: #121524;
  border-radius: 12px;
  padding: 25px;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
  border: 2px solid #f2e3cc;
}

.main-bar h2 {
  margin: 0 0 25px 0;
  font-size: 22px;
  font-weight: bold;
  text-align: center;
  color: #f2e3cc;
}

.answers {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.answers button {
  display: block;
  width: 100%;
  padding: 15px 20px;
  border: none;
  border-radius: 8px;
  background: #2d2e33;
  color: #f2e3cc;
  font-size: 16px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
  border-left: 4px solid #f2e3cc;
}

.answers button:hover {
  transform: translateX(5px);
}

.answers button:active {
  transform: translateX(2px);
}

.answers button:focus-visible {
  outline: 2px solid #EE9B01;
  outline-offset: 2px;
}
</style>