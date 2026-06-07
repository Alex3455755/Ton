import { defineStore } from 'pinia'
import { ref, computed, watch } from 'vue'
import axios from 'axios'

export const usePlayerStore = defineStore('player', () => {
    const queue = ref([])
    const currentIndex = ref(-1)
    const isPlaying = ref(false)
    const volume = ref(0.8)
    const currentTime = ref(0)
    const duration = ref(0)
    const shuffle = ref(false)
    const repeat = ref('none') // none | one | all
    const audio = ref(null)

    const currentSong = computed(() => queue.value[currentIndex.value] || null)

    function initAudio() {
        if (!audio.value) {
            audio.value = new Audio()
            audio.value.volume = volume.value

            audio.value.addEventListener('timeupdate', () => {
                currentTime.value = audio.value.currentTime
            })
            audio.value.addEventListener('loadedmetadata', () => {
                duration.value = audio.value.duration
            })
            audio.value.addEventListener('ended', () => {
                handleEnded()
            })
        }
    }

    function handleEnded() {
        if (repeat.value === 'one') {
            audio.value.currentTime = 0
            audio.value.play()
        } else if (repeat.value === 'all' || currentIndex.value < queue.value.length - 1) {
            next()
        } else {
            isPlaying.value = false
        }
    }

    async function play(song, songs = null) {
        initAudio()

        if (songs) {
            queue.value = songs
            currentIndex.value = songs.findIndex(s => s.id === song.id)
        } else if (queue.value.findIndex(s => s.id === song.id) !== -1) {
            currentIndex.value = queue.value.findIndex(s => s.id === song.id)
        } else {
            queue.value = [song]
            currentIndex.value = 0
        }

        const current = queue.value[currentIndex.value]
        audio.value.src = current.song_url
        audio.value.play()
        isPlaying.value = true

        try {
            await axios.post(`/api/songs/${current.id}/play`)
        } catch {}
    }

    function togglePlay() {
        if (!audio.value) return
        if (isPlaying.value) {
            audio.value.pause()
            isPlaying.value = false
        } else {
            audio.value.play()
            isPlaying.value = true
        }
    }

    function next() {
        if (queue.value.length === 0) return
        if (shuffle.value) {
            currentIndex.value = Math.floor(Math.random() * queue.value.length)
        } else if (currentIndex.value < queue.value.length - 1) {
            currentIndex.value++
        } else if (repeat.value === 'all') {
            currentIndex.value = 0
        } else {
            return
        }
        const current = queue.value[currentIndex.value]
        audio.value.src = current.song_url
        audio.value.play()
        isPlaying.value = true
    }

    function prev() {
        if (audio.value && audio.value.currentTime > 3) {
            audio.value.currentTime = 0
            return
        }
        if (currentIndex.value > 0) {
            currentIndex.value--
        } else if (repeat.value === 'all') {
            currentIndex.value = queue.value.length - 1
        } else {
            return
        }
        const current = queue.value[currentIndex.value]
        audio.value.src = current.song_url
        audio.value.play()
        isPlaying.value = true
    }

    function seek(time) {
        if (audio.value) {
            audio.value.currentTime = time
        }
    }

    function setVolume(val) {
        volume.value = val
        if (audio.value) {
            audio.value.volume = val
        }
    }

    function toggleShuffle() {
        shuffle.value = !shuffle.value
    }

    function toggleRepeat() {
        const modes = ['none', 'all', 'one']
        const idx = modes.indexOf(repeat.value)
        repeat.value = modes[(idx + 1) % modes.length]
    }

    function formatTime(seconds) {
        if (!seconds || isNaN(seconds)) return '0:00'
        const m = Math.floor(seconds / 60)
        const s = Math.floor(seconds % 60)
        return `${m}:${s.toString().padStart(2, '0')}`
    }

    return {
        queue,
        currentIndex,
        isPlaying,
        volume,
        currentTime,
        duration,
        shuffle,
        repeat,
        currentSong,
        play,
        togglePlay,
        next,
        prev,
        seek,
        setVolume,
        toggleShuffle,
        toggleRepeat,
        formatTime,
    }
})
