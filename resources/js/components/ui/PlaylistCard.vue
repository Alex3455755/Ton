<template>
    <RouterLink :to="`/playlist/${playlist.id}`" class="card group">
        <!-- Cover -->
        <div class="relative mb-3 rounded-lg overflow-hidden aspect-square bg-surface-300">
            <img v-if="playlist.cover_url" :src="playlist.cover_url" class="w-full h-full object-cover" />
            <div v-else class="w-full h-full bg-gradient-to-br from-primary/40 to-secondary/40 flex items-center justify-center">
                <svg class="w-10 h-10 text-white/50" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                </svg>
            </div>

            <div class="absolute bottom-2 right-2 opacity-0 group-hover:opacity-100 transition-all translate-y-1 group-hover:translate-y-0">
                <div class="w-10 h-10 rounded-full bg-primary shadow-lg shadow-primary/50 flex items-center justify-center" @click.prevent="playPlaylist">
                    <svg class="w-5 h-5 text-white ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="text-sm font-semibold text-white truncate">{{ playlist.name }}</div>
        <div v-if="playlist.description" class="text-xs text-gray-400 mt-1 line-clamp-2">{{ playlist.description }}</div>
        <div v-else class="text-xs text-gray-400 mt-1">{{ playlist.songs?.length || 0 }} треков</div>
    </RouterLink>
</template>

<script setup>
import { RouterLink } from 'vue-router'
import { usePlayerStore } from '@/stores/player'

const props = defineProps({
    playlist: Object,
})

const player = usePlayerStore()

function playPlaylist() {
    if (props.playlist?.songs?.length) {
        player.play(props.playlist.songs[0], props.playlist.songs)
    }
}
</script>
