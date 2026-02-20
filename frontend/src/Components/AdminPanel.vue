<script setup>
import {reactive, ref} from 'vue'
import apiClient from "@/utils/api.js";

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
  console.log(xlsxInput.value)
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

</script>

<template>
  <div class="admin-container">
    <div class="admin-card">
      <h2 class="title">Admin panel</h2>

      <div class="admin-content">
        <button
            @click="showMovieForm=true"
            class="admin-button primary"
            v-if="!showMovieForm">Add film
        </button>

        <button
            @click="showXLSXForm=true"
            class="admin-button primary"
            v-if="!showXLSXForm"> Add XLSX
        </button>

        <div v-if="showXLSXForm" class="movie-form">
          <h3 class="form-title">add xlsx</h3>

          <div class="admin-form">
            <div class="input-group">
              <label class="label">File</label>
              <input
                  type="file"
                  required
                  @change="saveSelectXLSX"
                  class="input">
              <div class="form-buttons">
                <button class="admin-button primary" @click="addXLSX">Add</button>
                <button class="admin-button secondary" @click="showXLSXForm=false">Cancel</button>
              </div>
            </div>
          </div>
        </div>

        <div v-if="showMovieForm" class="movie-form">
          <h3 class="form-title">Add new film</h3>

          <form class="admin-form">
            <div class="input-group">
              <label class="label">Name film</label>
              <input
                  v-model="newMovie.name"
                  type="text"
                  class="input"
                  placeholder="Enter the movie title"
                  required>
            </div>


            <div class="input-group">
              <label class="label">Difficult</label>
              <select v-model="newMovie.difficult_id" class="input" required>
                <option value="">Take difficult</option>
                <option value="1">easy</option>
                <option value="2">medium</option>
                <option value="3">hard</option>
              </select>
            </div>
            <div class="input-group">
              <label class="label">File</label>
              <input
                  type="file"
                  @change="saveSelectFilm"
                  class="input"
                  id="file-upload"
                  required>
            </div>
            <div class="form-buttons">
              <button type="submit" class="admin-button primary" @click="addMovie">Add film</button>
              <button
                  @click="cancelAddMovie"
                  class="admin-button secondary">Cancel
              </button>
            </div>
          </form>
        </div>


      </div>
    </div>
  </div>
</template>

<style scoped>

.admin-container {
  margin-top: 140px;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  background: #121524;
}

.admin-card {
  background: #2d2e33;
  padding: 2.5rem;
  border-radius: 12px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  width: 100%;
  max-width: 500px;
  border: 1px solid #f2e3cc;
}

.title {
  text-align: center;
  color: #f2e3cc;
  margin-bottom: 2rem;
  font-size: 1.5rem;
  font-weight: 600;
}

.admin-content {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.movie-form {
  background: #2d2e33;
  padding: 1.5rem;
  border-radius: 8px;
  border: 2px solid #e1e5e9;
}

.form-title {
  color: #f2e3cc;
  margin-bottom: 1.5rem;
  font-size: 1.2rem;
  font-weight: 600;
  text-align: center;
}

.admin-form {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.input-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.label {
  font-weight: 500;
  color: #f2e3cc;
  font-size: 0.9rem;
}

.input {
  padding: 0.75rem;
  border: 2px solid #e1e5e9;
  border-radius: 8px;
  font-size: 1rem;
  transition: all 0.3s ease;
  background-color: white;
}

.input::-webkit-file-upload-button {
  display: none;
}

.input::placeholder {
  color: black;
}

.form-buttons {
  display: flex;
  gap: 1rem;
  margin-top: 1rem;
}

.form-buttons .admin-button {
  flex: 1;
}

.admin-button {
  border: none;
  padding: 0.875rem;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  text-align: center;
  width: 100%;
}

.admin-button.primary {
  background: #2d2e33;
  color: #f2e3cc;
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

</style>