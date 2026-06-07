<template>
    <div class="px-6 py-6">
        <!-- Header with gradient -->
        <div class="relative rounded-2xl overflow-hidden mb-8 p-8" style="background: linear-gradient(135deg, #F54B64 0%, #F78361 100%)">
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-2">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M3 12h2v4H3zm4-5h2v14H7zm4-3h2v20h-2zm4 5h2v10h-2zm4-3h2v14h-2z"/>
                    </svg>
                    <h1 class="text-4xl font-black text-white">Моя волна</h1>
                </div>
                <p class="text-white/80 text-lg">Персональный поток музыки на основе твоих вкусов</p>

                <div class="flex items-center gap-3 mt-6">
                    <button
                        @click="playAll"
                        class="flex items-center gap-2 bg-white text-surface font-bold px-6 py-3 rounded-full hover:scale-105 transition-transform"
                    >
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                        Слушать
                    </button>
                    <button
                        @click="refresh"
                        :disabled="refreshing"
                        class="flex items-center gap-2 bg-white/20 hover:bg-white/30 text-white font-semibold px-5 py-3 rounded-full transition-colors"
                    >
                        <svg class="w-4 h-4" :class="{ 'animate-spin': refreshing }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Обновить
                    </button>
                </div>
            </div>

            <!-- Wave visual decoration -->
            <div class="absolute right-8 top-1/2 -translate-y-1/2 flex items-end gap-1 opacity-30">
                <div v-for="i in 20" :key="i" class="w-1.5 bg-white rounded-full"
                     :style="{ height: `${20 + Math.sin(i * 0.8) * 30 + Math.random() * 20}px` }" />
            </div>
        </div>

        <div v-if="loading" class="flex justify-center py-20">
            <div class="w-8 h-8 border-2 border-primary border-t-transparent rounded-full animate-spin" />
        </div>

        <template v-else>
            <div v-if="songs.length" class="space-y-1">
                <SongRow
                    v-for="(song, i) in songs"
                    :key="song.id"
                    :song="song"
                    :index="i"
                    :songs="songs"
                    @played="onSongPlayed(song)"
                />
            </div>
            <div v-else class="text-center py-16">
                <p class="text-gray-400 text-lg mb-4">Слушай больше музыки, чтобы волна научилась твоим вкусам</p>
                <RouterLink to="/" class="btn-primary">На главную</RouterLink>
            </div>
        </template>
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
const refreshing = ref(false)

async function load() {
    loading.value = true
    try {
        const { data } = await axios.get('/api/wave')
        songs.value = data.songs
    } finally {
        loading.value = false
    }
}

async function refresh() {
    refreshing.value = true
    try {
        const { data } = await axios.post('/api/wave/refresh')
        songs.value = data.songs
    } finally {
        refreshing.value = false
    }
}

function playAll() {
    if (songs.value.length) {
        player.play(songs.value[0], songs.value)
    }
}

async function onSongPlayed(song) {
    try {
        await axios.post('/api/wave/play', { song_id: song.id })
    } catch {}
}

onMounted(load)
</script>
