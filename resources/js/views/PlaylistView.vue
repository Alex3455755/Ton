<template>
    <div v-if="loading" class="flex justify-center py-20">
        <div class="w-8 h-8 border-2 border-primary border-t-transparent rounded-full animate-spin" />
    </div>

    <template v-else-if="playlist">
        <!-- Header -->
        <div class="relative px-6 pt-6 pb-8"
             :style="{ background: 'linear-gradient(180deg, rgba(245,75,100,0.4) 0%, transparent 100%)' }">
            <div class="flex items-end gap-6">
                <div class="w-52 h-52 rounded-xl shadow-2xl shadow-black/50 overflow-hidden flex-shrink-0 bg-gradient-to-br from-primary to-secondary">
                    <img v-if="playlist.cover_url" :src="playlist.cover_url" class="w-full h-full object-cover" />
                    <div v-else class="w-full h-full flex items-center justify-center">
                        <svg class="w-20 h-20 text-white/50" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                        </svg>
                    </div>
                </div>

                <div>
                    <div class="text-xs font-semibold uppercase text-gray-300 mb-2">Плейлист</div>
                    <h1 class="text-5xl font-black mb-2">{{ playlist.name }}</h1>
                    <p v-if="playlist.description" class="text-gray-400 text-sm mb-3">{{ playlist.description }}</p>
                    <div class="flex items-center gap-2 text-sm text-gray-400">
                        <span class="font-semibold text-white">{{ playlist.user?.name }}</span>
                        <span>•</span>
                        <span>{{ playlist.songs?.length || 0 }} треков</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-4 mt-6">
                <button
                    @click="playAll"
                    class="w-14 h-14 rounded-full bg-primary hover:bg-primary-600 flex items-center justify-center hover:scale-105 transition-all shadow-lg shadow-primary/40"
                >
                    <svg class="w-6 h-6 text-white ml-1" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </button>

                <button
                    v-if="auth.isLoggedIn && canEdit"
                    @click="showAddSong = true"
                    class="btn-secondary"
                >
                    + Добавить трек
                </button>
            </div>
        </div>

        <!-- Songs list -->
        <div class="px-6">
            <div v-if="playlist.songs?.length" class="space-y-1">
                <div
                    v-for="(song, i) in playlist.songs"
                    :key="song.id"
                    class="song-row group"
                    @click="player.play(song, playlist.songs)"
                >
                    <div class="w-5 text-center text-gray-500 text-sm group-hover:hidden">{{ i + 1 }}</div>
                    <div class="w-5 text-center hidden group-hover:flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    </div>

                    <div class="w-10 h-10 rounded overflow-hidden flex-shrink-0 bg-surface-300">
                        <img v-if="song.cover_url" :src="song.cover_url" class="w-full h-full object-cover" />
                        <div v-else class="w-full h-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                            </svg>
                        </div>
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-white truncate" :class="{ 'text-primary': player.currentSong?.id === song.id }">
                            {{ song.title }}
                        </div>
                        <div class="text-xs text-gray-400 truncate">{{ song.artist?.name }}</div>
                    </div>

                    <div class="text-sm text-gray-400">{{ formatDuration(song.duration) }}</div>

                    <button
                        v-if="canEdit"
                        @click.stop="removeSong(song.id)"
                        class="opacity-0 group-hover:opacity-100 text-gray-500 hover:text-red-400 transition-all ml-2"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div v-else class="text-center py-16 text-gray-400">
                <p class="text-lg mb-2">Плейлист пуст</p>
                <p class="text-sm">Добавь треки из поиска</p>
            </div>
        </div>
    </template>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { usePlayerStore } from '@/stores/player'
import { useAuthStore } from '@/stores/auth'
import axios from 'axios'

const route = useRoute()
const player = usePlayerStore()
const auth = useAuthStore()
const playlist = ref(null)
const loading = ref(true)
const showAddSong = ref(false)

const canEdit = computed(() => auth.user?.id === playlist.value?.user_id)

async function load() {
    loading.value = true
    try {
        const { data } = await axios.get(`/api/playlists/${route.params.id}`)
        playlist.value = data
    } finally {
        loading.value = false
    }
}

function playAll() {
    if (playlist.value?.songs?.length) {
        player.play(playlist.value.songs[0], playlist.value.songs)
    }
}

async function removeSong(songId) {
    await axios.delete(`/api/playlists/${playlist.value.id}/songs/${songId}`)
    playlist.value.songs = playlist.value.songs.filter(s => s.id !== songId)
}

function formatDuration(seconds) {
    if (!seconds) return '--:--'
    const m = Math.floor(seconds / 60)
    const s = seconds % 60
    return `${m}:${s.toString().padStart(2, '0')}`
}

onMounted(load)
</script>
