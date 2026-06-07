<template>
    <div class="fixed bottom-0 left-0 right-0 h-24 glass border-t border-white/5 px-4 flex items-center gap-4 z-40">
        <!-- Song info -->
        <div class="flex items-center gap-3 w-72 min-w-0">
            <div class="w-14 h-14 rounded-lg flex-shrink-0 overflow-hidden bg-surface-300">
                <img
                    v-if="player.currentSong?.cover_url"
                    :src="player.currentSong.cover_url"
                    class="w-full h-full object-cover"
                />
                <div v-else class="w-full h-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                    </svg>
                </div>
            </div>
            <div v-if="player.currentSong" class="min-w-0">
                <div class="text-sm font-semibold text-white truncate">{{ player.currentSong.title }}</div>
                <div class="text-xs text-gray-400 truncate">{{ player.currentSong.artist?.name }}</div>
            </div>
            <div v-else class="text-sm text-gray-500">Выберите трек</div>

            <button
                v-if="player.currentSong && auth.isLoggedIn"
                @click="toggleFavorite"
                class="ml-auto flex-shrink-0 transition-colors"
                :class="isFavorite ? 'text-primary' : 'text-gray-500 hover:text-white'"
            >
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
            </button>
        </div>

        <!-- Controls -->
        <div class="flex-1 flex flex-col items-center gap-2">
            <div class="flex items-center gap-6">
                <!-- Shuffle -->
                <button @click="player.toggleShuffle()" :class="player.shuffle ? 'text-primary' : 'text-gray-400 hover:text-white'" class="transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M10.59 9.17L5.41 4 4 5.41l5.17 5.17 1.42-1.41zM14.5 4l2.04 2.04L4 18.59 5.41 20 17.96 7.46 20 9.5V4h-5.5zm.33 9.41l-1.41 1.41 3.13 3.13L14.5 20H20v-5.5l-2.04 2.04-3.13-3.13z"/>
                    </svg>
                </button>

                <!-- Prev -->
                <button @click="player.prev()" class="text-gray-400 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 6h2v12H6zm3.5 6l8.5 6V6z"/>
                    </svg>
                </button>

                <!-- Play/Pause -->
                <button
                    @click="player.togglePlay()"
                    class="w-10 h-10 rounded-full bg-white flex items-center justify-center hover:scale-105 transition-transform"
                >
                    <svg v-if="player.isPlaying" class="w-5 h-5 text-black" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
                    </svg>
                    <svg v-else class="w-5 h-5 text-black ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </button>

                <!-- Next -->
                <button @click="player.next()" class="text-gray-400 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 18l8.5-6L6 6v12zM16 6v12h2V6h-2z"/>
                    </svg>
                </button>

                <!-- Repeat -->
                <button @click="player.toggleRepeat()" class="transition-colors" :class="player.repeat !== 'none' ? 'text-primary' : 'text-gray-400 hover:text-white'">
                    <svg v-if="player.repeat === 'one'" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 7h10v3l4-4-4-4v3H5v6h2V7zm10 10H7v-3l-4 4 4 4v-3h12v-6h-2v4zm-4-2V9h-1l-2 1v1h1.5v4H13z"/>
                    </svg>
                    <svg v-else class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 7h10v3l4-4-4-4v3H5v6h2V7zm10 10H7v-3l-4 4 4 4v-3h12v-6h-2v4z"/>
                    </svg>
                </button>
            </div>

            <!-- Progress bar -->
            <div class="flex items-center gap-2 w-full max-w-lg">
                <span class="text-xs text-gray-400 w-10 text-right">{{ player.formatTime(player.currentTime) }}</span>
                <div
                    class="flex-1 h-1 bg-surface-400 rounded-full cursor-pointer group relative"
                    @click="handleSeek"
                >
                    <div
                        class="h-full bg-white group-hover:bg-primary rounded-full transition-colors relative"
                        :style="{ width: progressPercent + '%' }"
                    >
                        <div class="absolute right-0 top-1/2 -translate-y-1/2 w-3 h-3 rounded-full bg-white opacity-0 group-hover:opacity-100 transition-opacity" />
                    </div>
                </div>
                <span class="text-xs text-gray-400 w-10">{{ player.formatTime(player.duration) }}</span>
            </div>
        </div>

        <!-- Volume -->
        <div class="w-40 flex items-center gap-2">
            <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                <path v-if="player.volume > 0" d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/>
                <path v-else d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/>
            </svg>
            <input
                type="range"
                min="0"
                max="1"
                step="0.01"
                :value="player.volume"
                @input="player.setVolume(parseFloat($event.target.value))"
                class="flex-1 h-1 appearance-none bg-surface-400 rounded-full cursor-pointer [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-3 [&::-webkit-slider-thumb]:h-3 [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-white"
            />
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { usePlayerStore } from '@/stores/player'
import { useAuthStore } from '@/stores/auth'
import axios from 'axios'

const player = usePlayerStore()
const auth = useAuthStore()
const isFavorite = ref(false)

const progressPercent = computed(() => {
    if (!player.duration) return 0
    return (player.currentTime / player.duration) * 100
})

function handleSeek(e) {
    if (!player.duration) return
    const rect = e.currentTarget.getBoundingClientRect()
    const ratio = (e.clientX - rect.left) / rect.width
    player.seek(ratio * player.duration)
}

async function toggleFavorite() {
    if (!player.currentSong) return
    const { data } = await axios.post(`/api/favorites/${player.currentSong.id}`)
    isFavorite.value = data.liked
}

async function checkFavorite(songId) {
    if (!auth.isLoggedIn || !songId) return
    try {
        const { data } = await axios.get(`/api/favorites/${songId}/check`)
        isFavorite.value = data.liked
    } catch {
        isFavorite.value = false
    }
}

watch(() => player.currentSong?.id, (id) => {
    if (id) checkFavorite(id)
})
</script>
