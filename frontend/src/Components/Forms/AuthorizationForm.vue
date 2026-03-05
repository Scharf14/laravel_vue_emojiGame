<script setup>
import {useRoute, useRouter} from 'vue-router';
import {reactive} from "vue";
import apiClient from "../../utils/api.js";

const authUser = reactive({
  email: '',
  password: '',
})

const router = useRouter()
const route = useRoute()


function login() {
  apiClient.post('/auth/login', authUser)
      .then(response => {
        localStorage.setItem('user', JSON.stringify(response.data.user))
        localStorage.setItem('token', response.data.token)
        router.push('/')
      })
      .catch(error => {
        console.log(error)
        alert(error.response.data.message)
      })
}


</script>

<template>

  <div class="login-container">
    <div class="login-form">
      <div class="title">
        Sign in
      </div>
      <div class="input-group">
        <input
            v-model="authUser.email"
            type="email"
            placeholder="Email"
            class="input-field"
        >
      </div>

      <div class="input-group">
        <input
            v-model="authUser.password"
            type="password"
            placeholder="Password"
            class="input-field"
        >
      </div>

      <button @click="login" type="button" class="login-button">
        Login
      </button>
      <div class="sign-account">
        <label class="sign"> New to my game?
          <router-link to="/registration" class="router-link">Create an account</router-link>
        </label>
      </div>
    </div>
  </div>
</template>

<style scoped>

.login-container {
  margin-top: 140px;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
}

.sign-account {
  display: flex;
  justify-content: center;;
  margin-top: 20px;
}
.sign {
  color: #f2e3cc;
}

.sign .router-link {
  color: #79e8f8;
  text-decoration: none;
}

.login-form {
  background: #2d2e33;
  padding: 2rem;
  border-radius: 12px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  width: 100%;
  max-width: 320px;
}

.input-group {
  margin-bottom: 1.5rem;
}

.input-field {
  width: 100%;
  padding: 0.75rem;
  border: 2px solid #e1e5e9;
  border-radius: 8px;
  font-size: 1rem;
  transition: all 0.3s ease;
  background-color: #f8f9fa;
  box-sizing: border-box;
}

.input-field:focus {
  outline: none;
  border-color: #667eea;
  background-color: white;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.input-field::placeholder {
  color: #a0a0a0;
}

.login-button {
  width: 100%;
  background: #2d2e33;
  color: white;
  border: 1px solid #f2e3cc;
  padding: 0.875rem;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.title {
  text-align: center;
  color: #f2e3cc;
  margin-bottom: 2rem;
  font-size: 1.5rem;
  font-weight: 600;


}

</style>