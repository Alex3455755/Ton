<template>
    <div class="px-6 py-6">
        <!-- Header -->
        <div class="flex items-end gap-6 mb-8 p-6 rounded-2xl"
             style="background: linear-gradient(135deg, rgba(245,75,100,0.5) 0%, rgba(247,131,97,0.3) 100%)">
            <div class="w-48 h-48 rounded-xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center shadow-2xl">
                <svg class="w-20 h-20 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
            </div>
            <div>
                <div class="text-xs uppercase font-semibold text-gray-300 mb-1">Плейлист</div>
                <h1 class="text-5xl font-black mb-3">Любимые треки</h1>
                <p class="text-gray-400">{{ songs.length }} треков</p>
            </div>
        </div>

        <!-- Play button -->
        <div class="mb-6" v-if="songs.length">
            <button
                @click="player.play(songs[0], songs)"
                class="w-14 h-14 rounded-full bg-primary hover:bg-primary-600 flex items-center justify-center hover:scale-105 transition-all shadow-lg shadow-primary/40"
            >
                <svg class="w-6 h-6 text-white ml-1" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M8 5v14l11-7z"/>
                </svg>
            </button>
        </div>

        <div v-if="loading" class="flex justify-center py-12">
            <div class="w-8 h-8 border-2 border-primary border-t-transparent rounded-full animate-spin" />
        </div>

        <div v-else-if="!songs.length" class="text-center py-16">
            <p class="text-gray-400 text-lg mb-2">Нет любимых треков</p>
            <p class="text-sm text-gray-500 mb-6">Нажимай на сердечко рядом с треком, чтобы добавить его сюда</p>
            <RouterLink to="/" class="btn-primary">Найти музыку</RouterLink>
        </div>

        <div v-else class="space-y-1">
            <SongRow
                v-for="(song, i) in songs"
                :key="song.id"
                :song="song"
                :index="i"
                :songs="songs"
                show-remove
                @remove="onRemove(song.id)"
            />
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { usePlayerStore } from '@/stores/player'
import SongRow from '@/components/ui/SongRow.vue'
import axios from 'axios'

const player = usePlayerStore()
const songs = ref([])
const loading = ref(true)

async function load() {
    loading.value = true
    try {
        const { data } = await axios.get('/api/favorites')
        songs.value = data
    } finally {
        loading.value = false
    }
}

async function onRemove(songId) {
    await axios.post(`/api/favorites/${songId}`)
    songs.value = songs.value.filter(s => s.id !== songId)
}

onMounted(load)
</script>
