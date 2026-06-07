<template>
    <div class="fixed inset-0 bg-black/80 flex items-center justify-center z-50 p-4" @click.self="$emit('close')">
        <div class="bg-surface-200 rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden">
            <div class="flex items-center justify-between px-6 py-5 border-b border-white/10">
                <h2 class="text-lg font-bold">Загрузить трек</h2>
                <button @click="$emit('close')" class="text-gray-400 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form @submit.prevent="handleUpload" class="px-6 py-5 space-y-4 max-h-[80vh] overflow-y-auto">

                <!-- Cover + Audio file row -->
                <div class="flex gap-4">
                    <!-- Cover -->
                    <div
                        class="w-28 h-28 rounded-xl flex-shrink-0 overflow-hidden cursor-pointer relative group bg-surface-300 border-2 border-dashed border-white/20 hover:border-primary transition-colors"
                        @click="$refs.coverInput.click()"
                    >
                        <img v-if="coverPreview" :src="coverPreview" class="w-full h-full object-cover" />
                        <div v-else class="w-full h-full flex flex-col items-center justify-center gap-1">
                            <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-xs text-gray-500">Обложка</span>
                        </div>
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                            </svg>
                        </div>
                        <input ref="coverInput" type="file" accept="image/*" class="hidden" @change="onCoverChange" />
                    </div>

                    <!-- Audio file -->
                    <div
                        class="flex-1 rounded-xl cursor-pointer bg-surface-300 border-2 border-dashed hover:border-primary transition-colors flex flex-col items-center justify-center gap-2 p-4"
                        :class="audioFile ? 'border-primary/50' : 'border-white/20'"
                        @click="$refs.audioInput.click()"
                        @dragover.prevent
                        @drop.prevent="onAudioDrop"
                    >
                        <svg class="w-8 h-8" :class="audioFile ? 'text-primary' : 'text-gray-500'" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                        </svg>
                        <div class="text-center">
                            <p class="text-sm font-medium" :class="audioFile ? 'text-primary' : 'text-gray-400'">
                                {{ audioFile ? audioFile.name : 'Выбери MP3 файл' }}
                            </p>
                            <p v-if="!audioFile" class="text-xs text-gray-500 mt-1">MP3, WAV, OGG, FLAC · до 50 МБ</p>
                            <p v-if="detectedDuration" class="text-xs text-gray-400 mt-1">
                                Длительность: {{ formatDuration(detectedDuration) }}
                            </p>
                        </div>
                        <input ref="audioInput" type="file" accept=".mp3,.wav,.ogg,.flac,audio/*" class="hidden" @change="onAudioChange" />
                    </div>
                </div>

                <!-- Title -->
                <div>
                    <label class="block text-sm text-gray-400 mb-1.5">Название трека *</label>
                    <input
                        v-model="form.title"
                        type="text"
                        required
                        placeholder="Введи название..."
                        class="w-full bg-surface-300 border border-white/10 rounded-lg px-4 py-2.5 text-white text-sm outline-none focus:border-primary transition-colors"
                    />
                </div>

                <!-- Artist -->
                <div>
                    <label class="block text-sm text-gray-400 mb-1.5">Исполнитель *</label>
                    <div class="flex gap-2">
                        <select
                            v-if="!newArtist"
                            v-model="form.artist_id"
                            class="flex-1 bg-surface-300 border border-white/10 rounded-lg px-4 py-2.5 text-white text-sm outline-none focus:border-primary transition-colors"
                        >
                            <option value="" disabled>Выбери исполнителя</option>
                            <option v-for="a in artists" :key="a.id" :value="a.id">{{ a.name }}</option>
                        </select>
                        <input
                            v-else
                            v-model="form.new_artist_name"
                            type="text"
                            placeholder="Имя нового артиста"
                            class="flex-1 bg-surface-300 border border-white/10 rounded-lg px-4 py-2.5 text-white text-sm outline-none focus:border-primary transition-colors"
                        />
                        <button
                            type="button"
                            @click="newArtist = !newArtist; form.artist_id = ''; form.new_artist_name = ''"
                            class="px-3 py-2 text-xs rounded-lg border transition-colors"
                            :class="newArtist ? 'border-primary text-primary' : 'border-white/20 text-gray-400 hover:border-white/40'"
                        >
                            {{ newArtist ? 'Выбрать' : '+ Новый' }}
                        </button>
                    </div>
                </div>

                <!-- Genre -->
                <div>
                    <label class="block text-sm text-gray-400 mb-1.5">Жанр</label>
                    <select
                        v-model="form.genre_id"
                        class="w-full bg-surface-300 border border-white/10 rounded-lg px-4 py-2.5 text-white text-sm outline-none focus:border-primary transition-colors"
                    >
                        <option value="">Без жанра</option>
                        <option v-for="g in genres" :key="g.id" :value="g.id">{{ g.name }}</option>
                    </select>
                </div>

                <!-- Errors -->
                <div v-if="errors.length" class="bg-red-500/20 border border-red-500/30 rounded-lg px-4 py-3">
                    <p v-for="err in errors" :key="err" class="text-red-400 text-sm">{{ err }}</p>
                </div>

                <!-- Progress bar -->
                <div v-if="uploading" class="space-y-2">
                    <div class="flex justify-between text-xs text-gray-400">
                        <span>Загрузка...</span>
                        <span>{{ uploadProgress }}%</span>
                    </div>
                    <div class="h-1.5 bg-surface-400 rounded-full overflow-hidden">
                        <div
                            class="h-full bg-gradient-to-r from-primary to-secondary rounded-full transition-all duration-300"
                            :style="{ width: uploadProgress + '%' }"
                        />
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex gap-3 pt-1">
                    <button type="button" @click="$emit('close')" class="flex-1 btn-secondary py-2.5">
                        Отмена
                    </button>
                    <button
                        type="submit"
                        :disabled="uploading || !audioFile || !form.title || (!form.artist_id && !form.new_artist_name)"
                        class="flex-1 btn-primary py-2.5 flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100"
                    >
                        <span v-if="uploading" class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" />
                        <span>{{ uploading ? 'Загружаю...' : 'Загрузить' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const emit = defineEmits(['close', 'uploaded'])

const artists = ref([])
const genres = ref([])
const audioFile = ref(null)
const coverFile = ref(null)
const coverPreview = ref(null)
const detectedDuration = ref(0)
const uploading = ref(false)
const uploadProgress = ref(0)
const errors = ref([])
const newArtist = ref(false)

const form = ref({
    title: '',
    artist_id: '',
    new_artist_name: '',
    genre_id: '',
})

function onCoverChange(e) {
    const file = e.target.files[0]
    if (!file) return
    coverFile.value = file
    coverPreview.value = URL.createObjectURL(file)
}

function onAudioChange(e) {
    const file = e.target.files[0]
    if (file) setAudioFile(file)
}

function onAudioDrop(e) {
    const file = e.dataTransfer.files[0]
    if (file && file.type.startsWith('audio/')) setAudioFile(file)
}

function setAudioFile(file) {
    audioFile.value = file
    if (!form.value.title) {
        form.value.title = file.name.replace(/\.[^/.]+$/, '').replace(/[-_]/g, ' ')
    }
    const audio = new Audio()
    audio.src = URL.createObjectURL(file)
    audio.addEventListener('loadedmetadata', () => {
        detectedDuration.value = Math.round(audio.duration)
        URL.revokeObjectURL(audio.src)
    })
}

function formatDuration(s) {
    return `${Math.floor(s / 60)}:${String(s % 60).padStart(2, '0')}`
}

async function handleUpload() {
    errors.value = []

    if (!audioFile.value) { errors.value = ['Выбери аудио файл']; return }
    if (!form.value.title) { errors.value = ['Введи название трека']; return }

    let artistId = form.value.artist_id

    // Create new artist if needed
    if (newArtist.value && form.value.new_artist_name) {
        try {
            const { data } = await axios.post('/api/artists', { name: form.value.new_artist_name })
            artistId = data.id
        } catch (e) {
            errors.value = ['Ошибка создания артиста']
            return
        }
    }

    if (!artistId) { errors.value = ['Выбери исполнителя']; return }

    const fd = new FormData()
    fd.append('title', form.value.title)
    fd.append('artist_id', artistId)
    fd.append('duration', detectedDuration.value || 0)
    fd.append('file', audioFile.value)
    if (coverFile.value) fd.append('cover', coverFile.value)
    if (form.value.genre_id) fd.append('genre_id', form.value.genre_id)

    uploading.value = true
    uploadProgress.value = 0

    try {
        const { data } = await axios.post('/api/songs', fd, {
            headers: { 'Content-Type': 'multipart/form-data' },
            onUploadProgress: (e) => {
                uploadProgress.value = Math.round((e.loaded / e.total) * 100)
            },
        })
        emit('uploaded', data)
    } catch (e) {
        const errs = e.response?.data?.errors
        errors.value = errs ? Object.values(errs).flat() : [e.response?.data?.message || 'Ошибка загрузки']
    } finally {
        uploading.value = false
    }
}

onMounted(async () => {
    const [a, g] = await Promise.all([
        axios.get('/api/artists'),
        axios.get('/api/genres'),
    ])
    artists.value = a.data
    genres.value = g.data
})
</script>
