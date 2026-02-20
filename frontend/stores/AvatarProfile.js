import apiClient from "@/utils/api.js";
import {defineStore} from "pinia";
import {reactive, ref} from 'vue'

export const useAvatarStore = defineStore('avatar', () => {
    const avatar = ref('')

    function getAvatar() {
        apiClient.get('/profile/avatar/show', {
            responseType: 'blob',
            headers: {
                'Cache-control': 'no-cache'
            }
        })
            .then(response => {
                avatar.value = URL.createObjectURL(response.data)
            })
            .catch(e => {
                console.log('loadAvatar', e)
                avatar.value = '../public/face.jpeg' //TODO: Отдавать с сервера картинку анонимного пользователя, если у юзера нет изображений в бд
            })
    }

    return {
        avatar,
        getAvatar
    }
})


