<script setup>
import {useRouter} from "vue-router";
import {reactive, ref} from "vue";
import apiClient from "@/utils/api.js";

const router = useRouter();

function goToAdminPanel() {
  router.push('/admin');
}

// Активная форма: 'movie' или 'excel'
const activeForm = ref('movie')

const movieFormVisible = ref(true)
const excelFormVisible = ref(false)

function showMovieForm() {
  activeForm.value = 'movie'
}

function showExcelForm() {
  activeForm.value = 'excel'
}

// Данные для добавления фильма вручную
const newMovie = reactive({
  name: '',
  difficult_id: '',
  path_to_film: null
});

function handleFileChange(event) {
  newMovie.path_to_film = event.target.files[0];
}

function submitForm() {
  if (!newMovie.name || !newMovie.difficult_id || !newMovie.path_to_film) {
    alert('Заполните все поля и выберите файл')
    return
  }
  const data = new FormData();
  data.append('name', newMovie.name);
  data.append('difficult_id', newMovie.difficult_id);
  data.append('path_to_film', newMovie.path_to_film);

  apiClient.post('/admin/film', data)
      .then((response) => {
        console.log(response);
        // Очистка формы
        newMovie.name = '';
        newMovie.difficult_id = '';
        newMovie.path_to_film = null;
        // Сбросить input file
        const fileInput = document.querySelector('#movie-file-input');
        if (fileInput) fileInput.value = '';
      })
      .catch((error) => console.log(error))
}

// Данные для Excel
const excelFile = ref(null);

function handleExcelFileChange(event) {
  excelFile.value = event.target.files[0];
}

function submitExcel() {
  if (!excelFile.value) {
    alert('Выберите файл Excel')
    return
  }
  const data = new FormData();
  data.append('file', excelFile.value);

  apiClient.post('/admin/excel', data)
      .then((response) => {
        console.log(response);
        excelFile.value = null;
        const fileInput = document.querySelector('#excel-file-input');
        if (fileInput) fileInput.value = '';
      })
      .catch((error) => console.log(error))
}
</script>

<template>
  <div class="movie-editor-menu">
    <button class="back-btn" @click="goToAdminPanel">← Админ панель</button>

    <!-- Переключатели -->
    <div class="options">
      <p @click="showMovieForm" :class="{ active: activeForm === 'movie' }">Добавить фильм</p>
      <p @click="showExcelForm" :class="{ active: activeForm === 'excel' }">Добавить данные из Excel</p>
    </div>

    <!-- Форма добавления фильма вручную -->
    <div v-if="activeForm === 'movie'">
      <label>Название</label>
      <input v-model="newMovie.name" placeholder="Введите название фильма">

      <label>Сложность:</label>
      <select v-model="newMovie.difficult_id">
        <option value="1">easy</option>
        <option value="2">medium</option>
        <option value="3">hard</option>
      </select>

      <input id="movie-file-input" type="file" @change="handleFileChange">
      <button @click="submitForm">Отправить</button>
    </div>

    <!-- Форма загрузки Excel -->
    <div v-if="activeForm === 'excel'">
      <label>Файл Excel:</label>
      <input id="excel-file-input" type="file" accept=".xlsx, .xls" @change="handleExcelFileChange">
      <button @click="submitExcel">Загрузить и импортировать</button>
    </div>
  </div>
</template>

<style scoped>
.movie-editor-menu {
  background: #2d2e33;
  padding: 2rem;
  border-radius: 12px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  width: 500px;
  max-width: 90%;
  border: 1px solid #f2e3cc;
  margin: 0 auto;
}

.back-btn {
  background: none;
  border: none;
  color: #f2e3cc;
  font-size: 0.9rem;
  cursor: pointer;
  padding: 0;
  margin-bottom: 1.5rem;
  opacity: 0.7;
  transition: opacity 0.2s;
}

.back-btn:hover {
  opacity: 1;
}

.options {
  display: flex;
  gap: 12px;
  margin-bottom: 2rem;
  flex-wrap: wrap;
}

.options p {
  background: rgba(242, 227, 204, 0.1);
  padding: 0.5rem 1rem;
  border-radius: 20px;
  color: #f2e3cc;
  font-size: 0.9rem;
  cursor: pointer;
  transition: all 0.2s;
  margin: 0;
}

.options p:hover {
  background: rgba(242, 227, 204, 0.25);
}

.options p.active {
  background: rgba(242, 227, 204, 0.4);
  border: 1px solid #f2e3cc;
}

/* Секции с формами */
.movie-editor-menu > div:not(.options):not(:first-child) {
  background: rgba(0, 0, 0, 0.2);
  padding: 1.25rem;
  border-radius: 10px;
  margin-bottom: 1.5rem;
}

label {
  display: block;
  color: #f2e3cc;
  font-size: 0.85rem;
  margin-bottom: 0.4rem;
  margin-top: 0.8rem;
  opacity: 0.8;
}

label:first-of-type {
  margin-top: 0;
}

input, select {
  width: 100%;
  padding: 0.7rem;
  background: #1e1f24;
  border: 1px solid #3a3c44;
  border-radius: 8px;
  color: #f2e3cc;
  font-size: 0.9rem;
  box-sizing: border-box;
  transition: border-color 0.2s;
}

input:focus, select:focus {
  outline: none;
  border-color: #f2e3cc;
}

input::placeholder {
  color: #5a5c66;
}

button {
  background: rgba(242, 227, 204, 0.15);
  border: 1px solid #f2e3cc;
  color: #f2e3cc;
  padding: 0.6rem 1.2rem;
  border-radius: 8px;
  cursor: pointer;
  font-size: 0.85rem;
  margin-top: 1rem;
  transition: all 0.2s;
  width: 100%;
}

button:hover {
  background: rgba(242, 227, 204, 0.3);
}

/* file input стилизация */
input[type="file"] {
  padding: 0.5rem;
  background: #1e1f24;
  cursor: pointer;
}

input[type="file"]::file-selector-button {
  background: rgba(242, 227, 204, 0.15);
  border: 1px solid #f2e3cc;
  border-radius: 6px;
  padding: 0.4rem 0.8rem;
  color: #f2e3cc;
  cursor: pointer;
  margin-right: 0.8rem;
}

input[type="file"]::file-selector-button:hover {
  background: rgba(242, 227, 204, 0.3);
}

/* select стрелка */
select {
  appearance: none;
  background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23f2e3cc' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'></polyline></svg>");
  background-repeat: no-repeat;
  background-position: right 0.7rem center;
}
</style>