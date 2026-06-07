<template>
    <div class="px-6 py-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold">Моя библиотека</h1>
            <button
                @click="showCreate = true"
                class="btn-primary flex items-center gap-2"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Создать плейлист
            </button>
        </div>

        <div v-if="loading" class="flex justify-center py-20">
            <div class="w-8 h-8 border-2 border-primary border-t-transparent rounded-full animate-spin" />
        </div>

        <div v-else-if="!playlists.length" class="text-center py-16">
            <div class="w-20 h-20 rounded-full bg-surface-200 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                </svg>
            </div>
            <p class="text-gray-400 text-lg mb-2">Нет плейлистов</p>
            <p class="text-sm text-gray-500 mb-6">Создай свой первый плейлист</p>
            <button @click="showCreate = true" class="btn-primary">Создать плейлист</button>
        </div>

        <div v-else class="grid grid-cols-5 gap-4">
            <PlaylistCard
                v-for="playlist in playlists"
                :key="playlist.id"
                :playlist="playlist"
            />
        </div>

        <CreatePlaylistModal v-if="showCreate" @close="showCreate = false" @created="onCreated" />
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import PlaylistCard from '@/components/ui/PlaylistCard.vue'
import CreatePlaylistModal from '@/components/ui/CreatePlaylistModal.vue'
import axios from 'axios'

const playlists = ref([])
const loading = ref(true)
const showCreate = ref(false)

async function load() {
    loading.value = true
    try {
        const { data } = await axios.get('/api/playlists')
        playlists.value = data
    } finally {
        loading.value = false
    }
}

function onCreated(playlist) {
    playlists.value.unshift(playlist)
    showCreate.value = false
}

onMounted(load)
</script>
