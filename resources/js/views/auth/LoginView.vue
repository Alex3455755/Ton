<template>
    <div class="min-h-screen bg-surface flex items-center justify-center">
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="text-center mb-8">
                <RouterLink to="/" class="inline-flex items-center gap-2">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-black gradient-text">TON</span>
                </RouterLink>
            </div>

            <div class="bg-surface-200 rounded-2xl p-8 shadow-2xl">
                <h2 class="text-2xl font-bold mb-6 text-center">Войти в TON</h2>

                <form @submit.prevent="handleLogin" class="space-y-4">
                    <div>
                        <label class="block text-sm text-gray-400 mb-2">Email</label>
                        <input
                            v-model="form.email"
                            type="email"
                            required
                            class="w-full bg-surface-300 border border-white/10 rounded-lg px-4 py-3 text-white text-sm outline-none focus:border-primary transition-colors"
                        />
                    </div>

                    <div>
                        <label class="block text-sm text-gray-400 mb-2">Пароль</label>
                        <input
                            v-model="form.password"
                            type="password"
                            required
                            class="w-full bg-surface-300 border border-white/10 rounded-lg px-4 py-3 text-white text-sm outline-none focus:border-primary transition-colors"
                        />
                    </div>

                    <div v-if="error" class="bg-red-500/20 border border-red-500/30 text-red-400 text-sm rounded-lg px-4 py-3">
                        {{ error }}
                    </div>

                    <button
                        type="submit"
                        :disabled="loading"
                        class="w-full btn-primary py-3 flex items-center justify-center gap-2"
                    >
                        <span v-if="loading" class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" />
                        <span>{{ loading ? 'Вхожу...' : 'Войти' }}</span>
                    </button>
                </form>

                <p class="text-center text-sm text-gray-400 mt-6">
                    Нет аккаунта?
                    <RouterLink to="/register" class="text-primary hover:underline font-medium">Зарегистрироваться</RouterLink>
                </p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()
const loading = ref(false)
const error = ref('')
const form = ref({ email: '', password: '' })

async function handleLogin() {
    loading.value = true
    error.value = ''
    try {
        await auth.login(form.value.email, form.value.password)
        router.push('/')
    } catch (e) {
        error.value = e.response?.data?.message || 'Ошибка входа'
    } finally {
        loading.value = false
    }
}
</script>
