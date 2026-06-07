import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import axios from 'axios'

export const useAuthStore = defineStore('auth', () => {
    const user = ref(JSON.parse(localStorage.getItem('ton_user') || 'null'))
    const token = ref(localStorage.getItem('ton_token') || null)

    const isLoggedIn = computed(() => !!token.value)

    function setAuth(userData, tokenData) {
        user.value = userData
        token.value = tokenData
        localStorage.setItem('ton_user', JSON.stringify(userData))
        localStorage.setItem('ton_token', tokenData)
        axios.defaults.headers.common['Authorization'] = `Bearer ${tokenData}`
    }

    async function login(email, password) {
        const { data } = await axios.post('/api/login', { email, password })
        setAuth(data.user, data.token)
        return data
    }

    async function register(name, email, password, passwordConfirmation) {
        const { data } = await axios.post('/api/register', {
            name,
            email,
            password,
            password_confirmation: passwordConfirmation,
        })
        setAuth(data.user, data.token)
        return data
    }

    async function logout() {
        try {
            await axios.post('/api/logout')
        } catch {}
        user.value = null
        token.value = null
        localStorage.removeItem('ton_user')
        localStorage.removeItem('ton_token')
        delete axios.defaults.headers.common['Authorization']
    }

    return { user, token, isLoggedIn, login, register, logout }
})
