<script setup>
import {computed, ref} from 'vue'
import {useGameStatStore} from "../../stores/GameStatistics.js";

const statStore = useGameStatStore()

const props = defineProps({
  experience: Number
})

const stats = computed(() => {
  return props.experience
})
</script>

<template>
  <div class="win-container">
    <div>
      <p>Experience: {{ statStore.stats.experience }}</p>
    </div>
  </div>
</template>

<style scoped>
.win-container {
  margin-top: 60px;
  display: flex;
  justify-content: center;
  align-items: center;
  font-weight: bold;
  color: #f2e3cc;
  background: #121524;
}

</style>