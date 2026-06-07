<template>
    <div class="px-6 py-6">
        <!-- Greeting -->
        <h1 class="text-3xl font-bold mb-6">
            {{ greeting }}, {{ auth.user?.name || 'гость' }}
        </h1>

        <div v-if="loading" class="flex justify-center py-20">
            <div class="w-8 h-8 border-2 border-primary border-t-transparent rounded-full animate-spin" />
        </div>

        <template v-else>
            <!-- Featured playlists grid -->
            <div v-if="data.featured_playlists?.length" class="grid grid-cols-3 gap-3 mb-8">
                <RouterLink
                    v-for="playlist in data.featured_playlists.slice(0, 6)"
                    :key="playlist.id"
                    :to="`/playlist/${playlist.id}`"
                    class="flex items-center gap-3 bg-surface-200/70 hover:bg-surface-300 rounded-lg overflow-hidden transition-colors group"
                >
                    <div class="w-16 h-16 flex-shrink-0 overflow-hidden">
                        <img v-if="playlist.cover_url" :src="playlist.cover_url" class="w-full h-full object-cover" />
                        <div v-else class="w-full h-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                            </svg>
                        </div>
                    </div>
                    <span class="font-semibold text-sm pr-4 truncate">{{ playlist.name }}</span>
                    <div class="ml-auto mr-3 opacity-0 group-hover:opacity-100 transition-opacity">
                        <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shadow-lg shadow-primary/50">
                            <svg class="w-4 h-4 text-white ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </div>
                    </div>
                </RouterLink>
            </div>

            <!-- Popular songs -->
            <section class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold">Популярное прямо сейчас</h2>
                </div>
                <div class="grid grid-cols-5 gap-4">
                    <SongCard
                        v-for="song in data.popular_songs"
                        :key="song.id"
                        :song="song"
                        :songs="data.popular_songs"
                    />
                </div>
            </section>

            <!-- Featured playlists horizontal scroll -->
            <section class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold">Подборки для тебя</h2>
                </div>
                <div class="grid grid-cols-4 gap-4">
                    <PlaylistCard
                        v-for="playlist in data.featured_playlists"
                        :key="playlist.id"
                        :playlist="playlist"
                    />
                </div>
            </section>

            <!-- New releases -->
            <section class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold">Новые релизы</h2>
                </div>
                <div class="space-y-1">
                    <SongRow
                        v-for="(song, i) in data.new_releases"
                        :key="song.id"
                        :song="song"
                        :index="i"
                        :songs="data.new_releases"
                    />
                </div>
            </section>

            <!-- Genres -->
            <section class="mb-8">
                <h2 class="text-xl font-bold mb-4">Жанры и настроения</h2>
                <div class="grid grid-cols-4 gap-3">
                    <RouterLink
                        v-for="genre in data.genres"
                        :key="genre.id"
                        :to="`/search?genre=${genre.id}`"
                        class="relative h-24 rounded-xl overflow-hidden flex items-end p-3"
                        :style="{ backgroundColor: genre.color }"
                    >
                        <span class="font-bold text-white text-sm z-10">{{ genre.name }}</span>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent" />
                    </RouterLink>
                </div>
            </section>

            <!-- Featured artists -->
            <section v-if="data.featured_artists?.length" class="mb-8">
                <h2 class="text-xl font-bold mb-4">Популярные артисты</h2>
                <div class="grid grid-cols-6 gap-4">
                    <RouterLink
                        v-for="artist in data.featured_artists"
                        :key="artist.id"
                        :to="`/artist/${artist.id}`"
                        class="card text-center group"
                    >
                        <div class="w-24 h-24 rounded-full overflow-hidden mx-auto mb-3 bg-surface-300">
                            <img v-if="artist.image_url" :src="artist.image_url" class="w-full h-full object-cover" />
                            <div v-else class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary/30 to-secondary/30">
                                <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="text-sm font-semibold text-white truncate">{{ artist.name }}</div>
                        <div class="text-xs text-gray-400">Артист</div>
                    </RouterLink>
                </div>
            </section>
        </template>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import SongCard from '@/components/ui/SongCard.vue'
import SongRow from '@/components/ui/SongRow.vue'
import PlaylistCard from '@/components/ui/PlaylistCard.vue'
import axios from 'axios'

const auth = useAuthStore()
const loading = ref(true)
const data = ref({})

const greeting = computed(() => {
    const h = new Date().getHours()
    if (h < 6) return 'Доброй ночи'
    if (h < 12) return 'Доброе утро'
    if (h < 18) return 'Добрый день'
    return 'Добрый вечер'
})

onMounted(async () => {
    try {
        const { data: res } = await axios.get('/api/home')
        data.value = res
    } finally {
        loading.value = false
    }
})
</script>
