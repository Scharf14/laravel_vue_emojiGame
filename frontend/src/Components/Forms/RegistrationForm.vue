<script setup>
import {useRouter} from 'vue-router';
import {reactive} from "vue";
import apiClient from "@/utils/api.js";

const newUser = reactive({
  name: '',
  email: '',
  password: '',
})

const router = useRouter()

function register() {
  apiClient.post('/auth/register', newUser)
      .then(response => {
        localStorage.setItem('token', response.data.token)
        localStorage.setItem('user', JSON.stringify(response.data.user))
        router.push('/')
      })
      .catch(error => {
        console.log(error)
        alert(error.response.data.message)
      })
}

</script>

<template>
  <div class="register-container">
    <div class="register-card">
      <h2 class="title">Registration</h2>
      <form class="register-form" @submit.prevent="register">
        <div class="input-group">
          <label class="label">Name</label>
          <input
              v-model="newUser.name"
              type="text"
              class="input"
              placeholder="Enter your name"
              required
          >
        </div>

        <div class="input-group">
          <label class="label">Email</label>
          <input
              v-model="newUser.email"
              type="email"
              class="input"
              placeholder="Enter your email"
              required
          >
        </div>

        <div class="input-group">
          <label class="label">Password</label>
          <input
              v-model="newUser.password"
              type="password"
              class="input"
              placeholder="Enter your password"
              required
          >
        </div>

        <button @click="register" type="button" class="register-button">
          Register
        </button>
        <div class="create-account">
          <label class="sign">
            Already have an account?
            <router-link to="/authorization" class="router-link">Sign in -></router-link>
          </label>
        </div>


      </form>
    </div>
  </div>
</template>

<style scoped>
.register-container {
  margin-top: 140px;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
}

.create-account {
  display: flex;
  justify-content: center;;
}

.sign {
  color: #f2e3cc;
  margin-left: 15px;
}

.sign .router-link {
  color: #79e8f8;
  text-decoration: none;
}

.register-card {
  background: #2d2e33;
  padding: 2.5rem;
  border-radius: 12px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  width: 100%;
  max-width: 400px;
}

.title {
  text-align: center;
  color: #f2e3cc;
  margin-bottom: 2rem;
  font-size: 1.5rem;
  font-weight: 600;
}

.register-form {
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


.register-button {
  background: #2d2e33;
  color: white;
  padding: 0.875rem;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  margin-top: 0.5rem;
  border: 1px solid #f2e3cc;
}

.register-button:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.register-button:active {
  transform: translateY(0);
}
</style>