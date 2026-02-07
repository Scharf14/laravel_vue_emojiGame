import {defineStore} from 'pinia'
import {reactive} from 'vue'
import apiClient from "@/utils/api.js";

export const useGameStatStore = defineStore('gameStats', () => {
    const stats = reactive({
        winning_streak: 0,
        level: 0,
        experience:  0
    })

    function getStats() {
        apiClient.get('/game/statistics/me')
            .then(response => {
                stats.experience = response.data.stats.experience
                stats.winning_streak = response.data.stats.winning_streak
                stats.level = response.data.stats.level
            })
            .catch(error => console.log(error))
    }

    return {
        stats,
        getStats,
    }
})

