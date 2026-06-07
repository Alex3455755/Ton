<template>
    <div class="card group relative" @click="player.play(song, songs)">
        <!-- Cover -->
        <div class="relative mb-3 rounded-lg overflow-hidden aspect-square bg-surface-300">
            <img v-if="song.cover_url" :src="song.cover_url" class="w-full h-full object-cover" />
            <div v-else class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary/20 to-secondary/20">
                <svg class="w-10 h-10 text-gray-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                </svg>
            </div>

            <!-- Play button overlay -->
            <div class="absolute bottom-2 right-2 opacity-0 group-hover:opacity-100 transition-all translate-y-1 group-hover:translate-y-0">
                <div class="w-10 h-10 rounded-full bg-primary shadow-lg shadow-primary/50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="text-sm font-semibold text-white truncate" :class="{ 'text-primary': isPlaying }">
            {{ song.title }}
        </div>
        <div class="text-xs text-gray-400 truncate mt-1">{{ song.artist?.name }}</div>
    </div>
</template>

<script setup>
import { computed } from 'vue'
import { usePlayerStore } from '@/stores/player'

const props = defineProps({
    song: Object,
    songs: Array,
})

const player = usePlayerStore()
const isPlaying = computed(() => player.currentSong?.id === props.song.id && player.isPlaying)
</script>
