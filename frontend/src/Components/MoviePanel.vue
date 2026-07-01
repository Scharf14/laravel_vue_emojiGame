<script setup>
import {onMounted} from "vue";

const props = defineProps({
  imageUrl: Object
})

const emit = defineEmits(['isLoading'])

function sendIsLoading() {
  emit('isLoading')
}

onMounted(() =>
    sendIsLoading(),
)

</script>


<template>
  <div class="film-container">
    <div>
      <p class="panelText" v-if="!props.imageUrl.isLoading"> Download...</p>
      <img class="film-container" v-else :src="props.imageUrl.value">
    </div>
  </div>

</template>

<style scoped>

.film-container {
  display: flex;
  justify-content: center;
  align-items: center;
  background: #121524;
  border: none;
}

.film-container img {
  width: 350px;
  height: 150px;
  border-radius: 14px;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.35);
  object-fit: cover;
  border: 3px solid #f2e3cc;
}

.panelText {
  text-align: center;
  color: #f2e3cc;
  font-size: 18px;
  font-weight: 500;
  letter-spacing: 0.5px;
  padding: 20px;
  background: rgba(18, 21, 36, 0.8);
  border-radius: 10px;
  border: 1px solid rgba(242, 227, 204, 0.2);
  max-width: 500px;
  margin-left: auto;
  margin-right: auto;
}
</style>