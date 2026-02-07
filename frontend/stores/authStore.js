import {defineStore} from "pinia";
import {ref} from 'vue'
import AuthService from "@/services/authService.js";
export const useAuthStore = defineStore('auth', () => {
    const isAuthenticated = ref(AuthService.isAuthenticated())

    function checkAuth() {
        const authenticated = AuthService.isAuthenticated()
        isAuthenticated.value = authenticated

        return authenticated
    }


    return {
        isAuthenticated,
        checkAuth
    }
})


