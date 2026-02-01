import {defineStore} from 'pinia'
import {computed, reactive} from 'vue'
import apiClient from "@/utils/api.js";

export const useGameStatStore = defineStore('gameStats', () => {
    const stats = reactive({
        winning_streak: null,
        level: null,
        experience: null
    })

    stats.level = computed(() => {
        return Math.floor(stats.experience / 1000)
    })

    function getStats() {
        apiClient.get('/game/statistics/me')
            .then(response => {
                stats.experience = response.data.stats.experience
                stats.winning_streak = response.data.stats.winning_streak
            })
            .catch(error => console.log(error))
    }

    return {
        stats,
        getStats,
    }
})

