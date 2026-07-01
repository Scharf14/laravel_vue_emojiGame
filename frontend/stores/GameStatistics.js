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
        apiClient.get('/stats/me')
            .then(response => {
                stats.experience = response.data.stats.experience
                stats.winning_streak = response.data.stats.winning_streak
                stats.level = response.data.stats.level
            })
            .catch(error => console.log(error))
    }

    function saveExperience() {
        apiClient.post('/stats/save/exp', {
            experience: stats.experience
        })
            .then(response => {
                stats.experience = response.data.experience
            })
            .catch(error => {
                console.log('saveExp:', error)
            })
    }
    function saveLevel() {
        apiClient.post('/stats/save/level', {
            experience: stats.experience
        })
            .then(response => {
                stats.level = response.data.level
            })
            .catch(error => {
                console.log('saveLevel:', error)
            })
    }

    function saveStreak() {
        apiClient.post('/stats/save/streak', {
            winning_streak: stats.winning_streak
        })
            .then(response => {
                stats.winning_streak = response.data.winning_streak
            })
            .catch(error => {
                console.log('saveStreak:', error)
            })
    }

    function saveData() {
        saveExperience()
        saveLevel()
        saveStreak()
    }
    function resetStats() {
        apiClient.post('/stats/reset')
        stats.winning_streak = 0
        stats.experience = 0
        stats.level = 0
    }

    return {
        stats,
        getStats,
        saveExperience,
        saveLevel,
        saveStreak,
        saveData,
        resetStats
    }
})

