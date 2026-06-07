<template>
    <aside class="w-64 flex-shrink-0 bg-black flex flex-col h-full">
        <!-- Logo -->
        <div class="px-6 py-6">
            <RouterLink to="/" class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                    </svg>
                </div>
                <span class="text-xl font-black tracking-wider gradient-text">TON</span>
            </RouterLink>
        </div>

        <!-- Nav -->
        <nav class="px-3 space-y-1">
            <RouterLink
                v-for="item in navItems"
                :key="item.to"
                :to="item.to"
                class="flex items-center gap-4 px-3 py-3 rounded-lg text-sm font-medium transition-colors"
                :class="$route.path === item.to
                    ? 'text-white bg-surface-200'
                    : 'text-gray-400 hover:text-white hover:bg-surface-100'"
            >
                <component :is="item.icon" class="w-5 h-5 flex-shrink-0" />
                {{ item.label }}
            </RouterLink>
        </nav>

        <div class="mx-3 my-4 h-px bg-white/10" />

        <!-- Library -->
        <div class="px-3 flex-1 overflow-hidden flex flex-col">
            <div class="flex items-center justify-between px-3 mb-3">
                <span class="text-gray-400 text-sm font-semibold uppercase tracking-widest">Библиотека</span>
                <button
                    v-if="auth.isLoggedIn"
                    @click="showCreatePlaylist = true"
                    class="w-6 h-6 rounded-full bg-surface-300 hover:bg-primary flex items-center justify-center transition-colors"
                >
                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </button>
            </div>

            <div v-if="auth.isLoggedIn" class="space-y-1 overflow-y-auto flex-1">
                <RouterLink
                    to="/favorites"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-gray-400 hover:text-white hover:bg-surface-200 transition-colors"
                >
                    <div class="w-9 h-9 rounded bg-gradient-to-br from-primary to-secondary flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-white text-sm font-medium">Любимые треки</div>
                        <div class="text-xs text-gray-500">Плейлист</div>
                    </div>
                </RouterLink>

                <RouterLink
                    v-for="playlist in playlists"
                    :key="playlist.id"
                    :to="`/playlist/${playlist.id}`"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-gray-400 hover:text-white hover:bg-surface-200 transition-colors"
                >
                    <div class="w-9 h-9 rounded bg-surface-300 flex-shrink-0 overflow-hidden">
                        <img v-if="playlist.cover_url" :src="playlist.cover_url" class="w-full h-full object-cover" />
                        <div v-else class="w-full h-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="min-w-0">
                        <div class="text-white text-sm font-medium truncate">{{ playlist.name }}</div>
                        <div class="text-xs text-gray-500">Плейлист</div>
                    </div>
                </RouterLink>
            </div>

            <div v-else class="px-3 py-4">
                <p class="text-gray-500 text-xs mb-3">Войди, чтобы создавать плейлисты</p>
                <RouterLink to="/login" class="btn-primary text-sm px-4 py-2">Войти</RouterLink>
            </div>
        </div>
    </aside>

    <!-- Create playlist modal -->
    <CreatePlaylistModal v-if="showCreatePlaylist" @close="showCreatePlaylist = false" @created="onPlaylistCreated" />
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import CreatePlaylistModal from '@/components/ui/CreatePlaylistModal.vue'
import axios from 'axios'

const auth = useAuthStore()
const playlists = ref([])
const showCreatePlaylist = ref(false)
const $route = useRoute()

const HomeIcon = {
    template: `<svg fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>`
}
const SearchIcon = {
    template: `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>`
}
const WaveIcon = {
    template: `<svg fill="currentColor" viewBox="0 0 24 24"><path d="M3 12h2v4H3zm4-5h2v14H7zm4-3h2v20h-2zm4 5h2v10h-2zm4-3h2v14h-2z"/></svg>`
}

const navItems = [
    { to: '/', label: 'Главная', icon: HomeIcon },
    { to: '/search', label: 'Поиск', icon: SearchIcon },
    { to: '/wave', label: 'Моя волна', icon: WaveIcon },
]

async function loadPlaylists() {
    if (!auth.isLoggedIn) return
    try {
        const { data } = await axios.get('/api/playlists')
        playlists.value = data
    } catch {}
}

function onPlaylistCreated(playlist) {
    playlists.value.unshift(playlist)
    showCreatePlaylist.value = false
}

onMounted(loadPlaylists)
</script>
