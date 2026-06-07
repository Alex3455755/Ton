<template>
    <div v-if="loading" class="flex justify-center py-20">
        <div class="w-8 h-8 border-2 border-primary border-t-transparent rounded-full animate-spin" />
    </div>

    <template v-else-if="artist">
        <!-- Hero -->
        <div class="relative h-72 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-primary/60 to-secondary/40" />
            <img v-if="artist.image_url" :src="artist.image_url" class="w-full h-full object-cover opacity-50" />
            <div class="absolute bottom-0 left-0 right-0 px-6 pb-6">
                <div class="flex items-center gap-2 mb-1">
                    <svg v-if="artist.is_verified" class="w-5 h-5 text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                    </svg>
                    <span class="text-sm text-white/70">Артист</span>
                </div>
                <h1 class="text-6xl font-black text-white">{{ artist.name }}</h1>
            </div>
        </div>

        <div class="px-6 py-6">
            <!-- Controls -->
            <div class="flex items-center gap-4 mb-8">
                <button
                    @click="playAll"
                    class="w-14 h-14 rounded-full bg-primary flex items-center justify-center hover:scale-105 transition-transform shadow-lg shadow-primary/40"
                >
                    <svg class="w-6 h-6 text-white ml-1" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </button>
            </div>

            <!-- Popular songs -->
            <h2 class="text-xl font-bold mb-4">Популярное</h2>
            <div class="space-y-1 mb-8">
                <SongRow
                    v-for="(song, i) in artist.songs"
                    :key="song.id"
                    :song="song"
                    :index="i"
                    :songs="artist.songs"
                />
            </div>

            <!-- Bio -->
            <div v-if="artist.bio" class="mt-8">
                <h2 class="text-xl font-bold mb-3">Об артисте</h2>
                <p class="text-gray-400 leading-relaxed">{{ artist.bio }}</p>
            </div>
        </div>
    </template>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { usePlayerStore } from '@/stores/player'
import SongRow from '@/components/ui/SongRow.vue'
import axios from 'axios'

const route = useRoute()
const player = usePlayerStore()
const artist = ref(null)
const loading = ref(true)

async function load() {
    loading.value = true
    try {
        const { data } = await axios.get(`/api/artists/${route.params.id}`)
        artist.value = data
    } finally {
        loading.value = false
    }
}

function playAll() {
    if (artist.value?.songs?.length) {
        player.play(artist.value.songs[0], artist.value.songs)
    }
}

onMounted(load)
</script>
