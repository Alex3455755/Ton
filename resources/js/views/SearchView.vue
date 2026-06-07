<template>
    <div class="px-6 py-6">
        <h1 class="text-3xl font-bold mb-6">Поиск</h1>

        <!-- Search input -->
        <div class="relative mb-6 max-w-xl">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input
                v-model="query"
                type="text"
                placeholder="Артисты, треки, альбомы..."
                class="w-full bg-white text-black rounded-full pl-12 pr-4 py-3 text-sm outline-none placeholder-gray-500"
                @input="onQueryChange"
            />
            <button
                v-if="query"
                @click="query = ''; localResults = []; itunesResults = []; jamendoResults = []"
                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-black"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Tabs (shown when query is entered) -->
        <div v-if="query" class="flex gap-1 mb-6 bg-surface-200 p-1 rounded-xl w-fit">
            <button
                v-for="tab in tabs"
                :key="tab.id"
                @click="activeTab = tab.id"
                class="px-5 py-2 rounded-lg text-sm font-medium transition-all"
                :class="activeTab === tab.id
                    ? 'bg-gradient-to-r from-primary to-secondary text-white shadow-lg'
                    : 'text-gray-400 hover:text-white'"
            >
                <span class="flex items-center gap-2">
                    {{ tab.label }}
                    <span v-if="tab.count" class="text-xs bg-white/20 px-1.5 py-0.5 rounded-full">{{ tab.count }}</span>
                </span>
            </button>
        </div>

        <!-- LOCAL results -->
        <div v-if="query && activeTab === 'local'">
            <div v-if="loadingLocal" class="flex items-center gap-2 text-gray-400 py-4">
                <div class="w-4 h-4 border-2 border-primary border-t-transparent rounded-full animate-spin" />
                Ищем в библиотеке...
            </div>
            <div v-else-if="localResults.length" class="space-y-1">
                <SongRow v-for="(song, i) in localResults" :key="song.id" :song="song" :index="i" :songs="localResults" />
            </div>
            <div v-else class="text-center py-12 text-gray-400">
                <p>Ничего не найдено в библиотеке TON</p>
                <p class="text-sm mt-1">Попробуй поиск в iTunes или Jamendo</p>
            </div>
        </div>

        <!-- ITUNES results -->
        <div v-if="query && activeTab === 'itunes'">
            <div v-if="loadingItunes" class="flex items-center gap-2 text-gray-400 py-4">
                <div class="w-4 h-4 border-2 border-primary border-t-transparent rounded-full animate-spin" />
                Ищем в iTunes...
            </div>
            <div v-else-if="itunesResults.length" class="space-y-1">
                <OnlineTrackRow
                    v-for="track in itunesResults"
                    :key="track.external_id"
                    :track="track"
                    source="itunes"
                    @play="previewPlay"
                    @import="importTrack"
                />
            </div>
            <div v-else class="text-center py-12 text-gray-400">Ничего не найдено в iTunes</div>
        </div>

        <!-- JAMENDO results -->
        <div v-if="query && activeTab === 'jamendo'">
            <div v-if="!jamendoEnabled" class="bg-surface-200 rounded-xl p-6 text-center">
                <p class="text-white font-semibold mb-2">Для поиска в Jamendo нужен API ключ</p>
                <p class="text-gray-400 text-sm mb-4">
                    Зарегистрируйся на <span class="text-primary">developer.jamendo.com</span> и получи бесплатный ключ
                </p>
                <p class="text-xs text-gray-500">Добавь в .env файл: <code class="bg-surface-300 px-2 py-1 rounded">JAMENDO_CLIENT_ID=твой_ключ</code></p>
            </div>
            <template v-else>
                <div v-if="loadingJamendo" class="flex items-center gap-2 text-gray-400 py-4">
                    <div class="w-4 h-4 border-2 border-primary border-t-transparent rounded-full animate-spin" />
                    Ищем в Jamendo...
                </div>
                <div v-else-if="jamendoResults.length" class="space-y-1">
                    <OnlineTrackRow
                        v-for="track in jamendoResults"
                        :key="track.external_id"
                        :track="track"
                        source="jamendo"
                        @play="previewPlay"
                        @import="importTrack"
                    />
                </div>
                <div v-else class="text-center py-12 text-gray-400">Ничего не найдено в Jamendo</div>
            </template>
        </div>

        <!-- Genres grid (when no query) -->
        <div v-if="!query">
            <h2 class="text-xl font-bold mb-4">Обзор жанров</h2>
            <div class="grid grid-cols-4 gap-3">
                <button
                    v-for="genre in genres"
                    :key="genre.id"
                    @click="query = genre.name; onQueryChange()"
                    class="relative h-28 rounded-xl overflow-hidden cursor-pointer text-left"
                    :style="{ backgroundColor: genre.color }"
                >
                    <span class="absolute bottom-3 left-3 font-bold text-white text-sm z-10">{{ genre.name }}</span>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent" />
                </button>
            </div>
        </div>

        <!-- Mini preview player (floating) -->
        <Teleport to="body">
            <div
                v-if="previewSong"
                class="fixed bottom-28 right-6 glass rounded-2xl p-4 shadow-2xl z-40 w-72 border border-white/10"
            >
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-lg overflow-hidden flex-shrink-0 bg-surface-300">
                        <img v-if="previewSong.cover_url" :src="previewSong.cover_url" class="w-full h-full object-cover" />
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-semibold text-white truncate">{{ previewSong.title }}</div>
                        <div class="text-xs text-gray-400 truncate">{{ previewSong.artist_name }}</div>
                    </div>
                    <button @click="stopPreview" class="text-gray-400 hover:text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="flex items-center gap-3">
                    <button @click="togglePreview" class="w-8 h-8 rounded-full bg-primary flex items-center justify-center flex-shrink-0">
                        <svg v-if="previewPlaying" class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
                        </svg>
                        <svg v-else class="w-4 h-4 text-white ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    </button>
                    <div class="flex-1 h-1 bg-surface-400 rounded-full">
                        <div class="h-full bg-primary rounded-full transition-all" :style="{ width: previewProgress + '%' }" />
                    </div>
                    <span class="text-xs text-gray-400 w-8 text-right">{{ previewTimeLeft }}</span>
                </div>
                <div class="mt-3 flex gap-2">
                    <span class="text-xs bg-orange-500/20 text-orange-400 px-2 py-0.5 rounded-full">
                        30 сек превью
                    </span>
                    <button
                        v-if="!previewSong.already_imported"
                        @click="importTrack(previewSong)"
                        class="text-xs bg-primary/20 text-primary hover:bg-primary/30 px-3 py-0.5 rounded-full transition-colors font-medium"
                    >
                        + В библиотеку
                    </button>
                    <span v-else class="text-xs text-gray-500">Уже в библиотеке</span>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import SongRow from '@/components/ui/SongRow.vue'
import OnlineTrackRow from '@/components/ui/OnlineTrackRow.vue'
import axios from 'axios'

const query = ref('')
const activeTab = ref('itunes')

const localResults = ref([])
const itunesResults = ref([])
const jamendoResults = ref([])
const genres = ref([])

const loadingLocal = ref(false)
const loadingItunes = ref(false)
const loadingJamendo = ref(false)

const jamendoEnabled = ref(false)

// Preview player
const previewSong = ref(null)
const previewPlaying = ref(false)
const previewProgress = ref(0)
const previewTimeLeft = ref('0:30')
let previewAudio = null

const tabs = computed(() => [
    { id: 'itunes', label: 'iTunes', count: itunesResults.value.length || null },
    { id: 'jamendo', label: 'Jamendo (полные)', count: jamendoResults.value.length || null },
    { id: 'local', label: 'Библиотека TON', count: localResults.value.length || null },
])

let searchTimeout = null

function onQueryChange() {
    if (searchTimeout) clearTimeout(searchTimeout)
    if (!query.value.trim()) {
        localResults.value = []
        itunesResults.value = []
        jamendoResults.value = []
        return
    }
    searchTimeout = setTimeout(() => {
        runSearch()
    }, 400)
}

async function runSearch() {
    const q = query.value.trim()
    if (!q) return

    // Run all searches in parallel
    loadingLocal.value = true
    loadingItunes.value = true
    loadingJamendo.value = jamendoEnabled.value

    const [localRes, itunesRes, jamendoRes] = await Promise.allSettled([
        axios.get('/api/songs/search', { params: { q } }),
        axios.get('/api/import/itunes', { params: { q, limit: 25 } }),
        jamendoEnabled.value ? axios.get('/api/import/jamendo', { params: { q, limit: 25 } }) : Promise.resolve(null),
    ])

    if (localRes.status === 'fulfilled') localResults.value = localRes.value.data
    if (itunesRes.status === 'fulfilled') itunesResults.value = itunesRes.value.data.results || []
    if (jamendoRes.status === 'fulfilled' && jamendoRes.value) {
        jamendoResults.value = jamendoRes.value.data.results || []
    }

    loadingLocal.value = false
    loadingItunes.value = false
    loadingJamendo.value = false
}

function previewPlay(track) {
    stopPreview()
    previewSong.value = track
    previewAudio = new Audio(track.preview_url)
    previewAudio.play()
    previewPlaying.value = true

    previewAudio.addEventListener('timeupdate', () => {
        if (!previewAudio) return
        const dur = previewAudio.duration || 30
        previewProgress.value = (previewAudio.currentTime / dur) * 100
        const left = Math.max(0, Math.ceil(dur - previewAudio.currentTime))
        previewTimeLeft.value = `0:${String(left).padStart(2, '0')}`
    })
    previewAudio.addEventListener('ended', () => {
        previewPlaying.value = false
        previewProgress.value = 100
    })
}

function togglePreview() {
    if (!previewAudio) return
    if (previewPlaying.value) {
        previewAudio.pause()
        previewPlaying.value = false
    } else {
        previewAudio.play()
        previewPlaying.value = true
    }
}

function stopPreview() {
    if (previewAudio) {
        previewAudio.pause()
        previewAudio = null
    }
    previewSong.value = null
    previewPlaying.value = false
    previewProgress.value = 0
}

async function importTrack(track) {
    try {
        const { data } = await axios.post('/api/import', {
            external_id: track.external_id,
            source: track.source,
            title: track.title,
            artist_name: track.artist_name,
            album_name: track.album_name,
            cover_url: track.cover_url,
            preview_url: track.preview_url,
            duration: track.duration,
            genre: track.genre,
        })
        // Mark as imported in results
        const markImported = (list) => {
            const item = list.find(t => t.external_id === track.external_id)
            if (item) item.already_imported = true
        }
        markImported(itunesResults.value)
        markImported(jamendoResults.value)
        if (previewSong.value?.external_id === track.external_id) {
            previewSong.value.already_imported = true
        }
        return data
    } catch (e) {
        console.error('Import error', e)
    }
}

onMounted(async () => {
    const [genreRes, jamendoCheck] = await Promise.allSettled([
        axios.get('/api/genres'),
        axios.get('/api/import/jamendo', { params: { q: 'test', limit: 1 } }),
    ])
    if (genreRes.status === 'fulfilled') genres.value = genreRes.value.data
    jamendoEnabled.value = jamendoCheck.status === 'fulfilled' && !jamendoCheck.value.data.error
})

onUnmounted(() => stopPreview())
</script>
