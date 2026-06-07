<template>
    <div
        class="song-row"
        @click="handlePlay"
        :class="{ 'bg-surface-200': isCurrentSong }"
    >
        <!-- Index / Play button -->
        <div class="w-5 text-center flex-shrink-0">
            <span v-if="!isCurrentSong" class="text-gray-500 text-sm group-hover:hidden">{{ index + 1 }}</span>
            <svg v-if="isCurrentSong" class="w-4 h-4 text-primary mx-auto" fill="currentColor" viewBox="0 0 24 24">
                <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/>
            </svg>
            <svg v-else class="w-4 h-4 text-white mx-auto hidden group-hover:block" fill="currentColor" viewBox="0 0 24 24">
                <path d="M8 5v14l11-7z"/>
            </svg>
        </div>

        <!-- Cover -->
        <div class="w-10 h-10 rounded overflow-hidden flex-shrink-0 bg-surface-300">
            <img v-if="song.cover_url" :src="song.cover_url" class="w-full h-full object-cover" />
            <div v-else class="w-full h-full flex items-center justify-center">
                <svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                </svg>
            </div>
        </div>

        <!-- Info -->
        <div class="flex-1 min-w-0">
            <div
                class="text-sm font-medium truncate"
                :class="isCurrentSong ? 'text-primary' : 'text-white'"
            >
                {{ song.title }}
            </div>
            <div class="text-xs text-gray-400 truncate">
                <RouterLink
                    :to="`/artist/${song.artist?.id}`"
                    class="hover:underline hover:text-white transition-colors"
                    @click.stop
                >
                    {{ song.artist?.name }}
                </RouterLink>
                <span v-if="song.album"> · {{ song.album.title }}</span>
            </div>
        </div>

        <!-- Duration -->
        <div class="text-sm text-gray-400 hidden group-hover:flex items-center mr-2">
            <button
                v-if="auth.isLoggedIn"
                @click.stop="toggleFavorite"
                :class="isFavorite ? 'text-primary' : 'text-gray-500 hover:text-white'"
                class="transition-colors mr-3"
            >
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
            </button>
        </div>
        <div class="text-sm text-gray-400 w-10 text-right group-hover:hidden">
            {{ formatDuration(song.duration) }}
        </div>

        <!-- Remove button -->
        <button
            v-if="showRemove"
            @click.stop="$emit('remove', song.id)"
            class="opacity-0 group-hover:opacity-100 text-gray-500 hover:text-red-400 transition-all"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { usePlayerStore } from '@/stores/player'
import { useAuthStore } from '@/stores/auth'
import axios from 'axios'

const props = defineProps({
    song: Object,
    index: Number,
    songs: Array,
    showRemove: Boolean,
})
const emit = defineEmits(['remove', 'played'])

const player = usePlayerStore()
const auth = useAuthStore()
const isFavorite = ref(false)

const isCurrentSong = computed(() => player.currentSong?.id === props.song.id)

function handlePlay() {
    player.play(props.song, props.songs)
    emit('played', props.song)
}

function formatDuration(seconds) {
    if (!seconds) return '--:--'
    return `${Math.floor(seconds / 60)}:${String(seconds % 60).padStart(2, '0')}`
}

async function toggleFavorite() {
    const { data } = await axios.post(`/api/favorites/${props.song.id}`)
    isFavorite.value = data.liked
}

onMounted(async () => {
    if (auth.isLoggedIn) {
        try {
            const { data } = await axios.get(`/api/favorites/${props.song.id}/check`)
            isFavorite.value = data.liked
        } catch {}
    }
})
</script>
