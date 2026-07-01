<script setup>
import {reactive, ref, shallowRef} from 'vue'
import apiClient from "@/utils/api.js";
import ReviewsAdmin from "@/Components/AdminPanel/ReviewsAdmin.vue";
import MovieEditorAdmin from "@/Components/AdminPanel/MovieEditorAdmin.vue";
import StatisticsAdmin from "@/Components/AdminPanel/StatisticsAdmin.vue";
import UserAdmin from "@/Components/AdminPanel/UserAdmin.vue";
import AdminPanel from "@/Components/AdminPanel.vue";


const showMovieForm = ref(false)
const showXLSXForm = ref(false)

const newMovie = reactive({
  name: '',
  difficult_id: '',
  path_to_film: ''
})

const xlsxInput = ref()

function addMovie() {
  const data = new FormData()

  data.append('name', newMovie.name)
  data.append('difficult_id', newMovie.difficult_id)
  data.append('path_to_film', newMovie.path_to_film)

  apiClient.post('/admin/film', data, {
    headers: {
      "Content-Type": 'multipart/form-data'
    }
  }).then(response => console.log(response))
  newMovie.name = ''
  newMovie.difficult_id = ''
  newMovie.path_to_film = ''
  showMovieForm.value = false
}

function addXLSX() {
  const data = new FormData()
  const file = xlsxInput.value

  data.append('file', file)

  apiClient.post('/admin/xlsx', data, {
    headers: {
      "Content-Type": 'multipart/form-data'
    }
  }).then(response => console.log(response.data))
  showXLSXForm.value = false
}

const cancelAddMovie = () => {
  showMovieForm.value = false
  newMovie.name = ''
  newMovie.difficulty = ''
}

function saveSelectFilm(e) {
  newMovie.path_to_film = e.target.files[0]
}

function saveSelectXLSX(e) {
  xlsxInput.value = e.target.files[0]
  console.log(xlsxInput.value)
}

const adminOptions = [
  {name:"Reviews", path: "/admin/reviews"},
  {name:"Users", path: "/admin/user"},
  {name:"Statistics", path: "/admin/statistics"},
  {name:"MovieEditor", path: "/admin/movie"},
]

</script>

<template>

  <div class="admin-panel">

    <h3 class="title">
        Admin Panel
    </h3>

    <div class="admin-button">
      <RouterLink v-for="opt in adminOptions" :to=opt.path class="router-link">
        {{opt.name}}
      </RouterLink>
    </div>
    <router-view class="view"/>


  </div>

</template>

<style scoped>

.admin-panel {
  background: #2d2e33;
  padding: 2.5rem;
  border-radius: 12px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  /* Убираем width: 430px */
  max-width: 800px;      /* Опционально: ограничиваем максимальную ширину */
  width: auto;
  margin: 0 auto;        /* Центрируем саму панель на странице */
  border: 1px solid #f2e3cc;
}

.admin-button {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
}

.title {
  color: #f2e3cc;
  margin-bottom: 2rem;
  font-size: 1.5rem;
  text-align: center;
  font-weight: 600;
}

.router-link {
  font-size: 25px;
  font-weight: normal;
  color: #f2e3cc;
  text-align: center;
  background: none;
  border: none;
  text-decoration: none;
}

.view{
  margin-top: 30px;
}

.inactive {
  display:none;
}

.active {
  display: block;
}

</style>