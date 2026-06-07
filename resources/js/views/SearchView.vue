<template>
    <div class="px-6 py-6">
        <h1 class="text-3xl font-bold mb-6">Поиск</h1>

        <!-- Search input -->
        <div class="relative mb-8 max-w-xl">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input
                v-model="query"
                type="text"
                placeholder="Артисты, треки, плейлисты..."
                class="w-full bg-white text-black rounded-full pl-12 pr-4 py-3 text-sm outline-none placeholder-gray-500"
                @input="onSearch"
            />
        </div>

        <!-- Search results -->
        <div v-if="query && results.length" class="mb-8">
            <h2 class="text-xl font-bold mb-4">Результаты</h2>
            <div class="space-y-1">
                <SongRow
                    v-for="(song, i) in results"
                    :key="song.id"
                    :song="song"
                    :index="i"
                    :songs="results"
                />
            </div>
        </div>

        <div v-else-if="query && !results.length && !searching" class="text-center py-12">
            <p class="text-gray-400">По запросу «{{ query }}» ничего не найдено</p>
        </div>

        <!-- Genres (when not searching) -->
        <div v-if="!query">
            <h2 class="text-xl font-bold mb-4">Обзор жанров</h2>
            <div class="grid grid-cols-4 gap-3">
                <RouterLink
                    v-for="genre in genres"
                    :key="genre.id"
                    :to="`/search?genre=${genre.id}`"
                    class="relative h-28 rounded-xl overflow-hidden cursor-pointer"
                    :style="{ backgroundColor: genre.color }"
                >
                    <span class="absolute bottom-3 left-3 font-bold text-white text-sm">{{ genre.name }}</span>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent" />
                </RouterLink>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import SongRow from '@/components/ui/SongRow.vue'
import axios from 'axios'

const query = ref('')
const results = ref([])
const genres = ref([])
const searching = ref(false)
let searchTimeout = null

async function onSearch() {
    if (searchTimeout) clearTimeout(searchTimeout)
    if (!query.value.trim()) {
        results.value = []
        return
    }
    searchTimeout = setTimeout(async () => {
        searching.value = true
        try {
            const { data } = await axios.get('/api/songs/search', { params: { q: query.value } })
            results.value = data
        } finally {
            searching.value = false
        }
    }, 300)
}

onMounted(async () => {
    const { data } = await axios.get('/api/genres')
    genres.value = data
})
</script>
