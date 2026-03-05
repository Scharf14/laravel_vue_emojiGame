import {createRouter, createWebHistory} from "vue-router";
import GameView from "@/Components/Pages/GamePage.vue";
import RegistrationView from "@/Components/Pages/RegistrationPage.vue";
import AuthorizationView from "@/Components/Pages/AuthorizationPage.vue";
import UserDataView from "@/Components/Pages/UserDataPage.vue";
import AdminPanel from "@/Components/Pages/AdminPanelPage.vue";
import {useAuthStore} from "../stores/authStore.js";


const routes = [
    {path: '/', component: GameView, name: 'root'},
    {path: '/registration', component: RegistrationView, name: 'register'},
    {path: '/authorization', component: AuthorizationView, name: 'login'},
    {path: '/profile', component: UserDataView, name: 'profile'},
    {path: '/admin', component: AdminPanel, name: 'admin'},
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

router.beforeEach((to, from) => {
    const authStore = useAuthStore()
    const publicRoutes = ['login', 'register']

    if (!isAuthenticated(authStore) && !publicRoutes.includes(to.name)) {
        if (publicRoutes.includes(from.name)) {
            return false
        } else return {name: 'register'}
    }

})


function isAuthenticated(authStore) {
    return authStore.checkAuth()
}

//TODO Если нет данных пользователя, изначально отправлять его на страницу регистрации, добавить кнопку на форму регистрации "У вас уже есть аккаунт? Войти"
export default router