<script setup>

const props = defineProps({
  level: Number
})

</script>

<template>
  <div class="levelContainer">
    <div>
      <p> Level: {{props.level}}</p>
    </div>
  </div>
</template>

<style scoped>
.levelContainer {
  margin-top: 40px;
  display: flex;
  justify-content: center;
  align-items: center;
  color: #f2e3cc;
  font-weight: bold;
  background: #121524;
}

</style>
