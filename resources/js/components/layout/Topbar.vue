<template>
    <header class="flex items-center justify-between px-6 py-4 bg-black/30 backdrop-blur-sm flex-shrink-0">
        <!-- Navigation arrows -->
        <div class="flex items-center gap-2">
            <button
                @click="$router.back()"
                class="w-8 h-8 rounded-full bg-black/50 flex items-center justify-center hover:bg-black/70 transition-colors text-white"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            <button
                @click="$router.forward()"
                class="w-8 h-8 rounded-full bg-black/50 flex items-center justify-center hover:bg-black/70 transition-colors text-white"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

        <!-- Right: Auth -->
        <div class="flex items-center gap-3">
            <template v-if="auth.isLoggedIn">
                <div class="relative" ref="userMenuRef">
                    <button
                        @click="userMenuOpen = !userMenuOpen"
                        class="flex items-center gap-2 bg-black/50 rounded-full py-1 pl-1 pr-3 hover:bg-black/70 transition-colors"
                    >
                        <div class="w-7 h-7 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-xs font-bold text-white">
                            {{ auth.user?.name?.[0]?.toUpperCase() }}
                        </div>
                        <span class="text-sm font-medium text-white">{{ auth.user?.name }}</span>
                    </button>

                    <div
                        v-if="userMenuOpen"
                        class="absolute right-0 top-10 w-44 bg-surface-300 rounded-lg shadow-xl border border-white/10 py-1 z-50"
                    >
                        <RouterLink to="/library" class="block px-4 py-2 text-sm text-gray-300 hover:text-white hover:bg-surface-400 transition-colors">
                            Моя библиотека
                        </RouterLink>
                        <RouterLink to="/favorites" class="block px-4 py-2 text-sm text-gray-300 hover:text-white hover:bg-surface-400 transition-colors">
                            Любимые треки
                        </RouterLink>
                        <div class="h-px bg-white/10 my-1" />
                        <button @click="handleLogout" class="w-full text-left px-4 py-2 text-sm text-gray-300 hover:text-white hover:bg-surface-400 transition-colors">
                            Выйти
                        </button>
                    </div>
                </div>
            </template>

            <template v-else>
                <RouterLink to="/register" class="btn-secondary text-sm">Регистрация</RouterLink>
                <RouterLink to="/login" class="btn-primary text-sm">Войти</RouterLink>
            </template>
        </div>
    </header>
</template>

<script setup>
import { ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { onClickOutside } from '@vueuse/core'

const auth = useAuthStore()
const router = useRouter()
const userMenuOpen = ref(false)
const userMenuRef = ref(null)

onClickOutside(userMenuRef, () => { userMenuOpen.value = false })

async function handleLogout() {
    await auth.logout()
    router.push('/')
}
</script>
