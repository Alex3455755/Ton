<template>
    <div
        class="flex items-center gap-4 px-4 py-3 rounded-lg hover:bg-surface-200 transition-colors cursor-pointer group"
        @click="$emit('play', track)"
    >
        <!-- Cover -->
        <div class="w-10 h-10 rounded overflow-hidden flex-shrink-0 bg-surface-300 relative">
            <img v-if="track.cover_url" :src="track.cover_url" class="w-full h-full object-cover" />
            <div v-else class="w-full h-full flex items-center justify-center">
                <svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                </svg>
            </div>
            <!-- Play overlay -->
            <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                <svg class="w-4 h-4 text-white ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M8 5v14l11-7z"/>
                </svg>
            </div>
        </div>

        <!-- Info -->
        <div class="flex-1 min-w-0">
            <div class="text-sm font-medium text-white truncate">{{ track.title }}</div>
            <div class="text-xs text-gray-400 truncate">
                {{ track.artist_name }}
                <span v-if="track.album_name" class="text-gray-500"> · {{ track.album_name }}</span>
            </div>
        </div>

        <!-- Genre tag -->
        <span v-if="track.genre" class="text-xs text-gray-500 hidden group-hover:hidden xl:block truncate max-w-24">
            {{ track.genre }}
        </span>

        <!-- Duration -->
        <span class="text-xs text-gray-500 w-10 text-right flex-shrink-0">
            {{ formatDuration(track.duration) }}
        </span>

        <!-- Source badge -->
        <div class="flex items-center gap-2">
            <span
                class="text-xs px-2 py-0.5 rounded-full flex-shrink-0"
                :class="source === 'jamendo'
                    ? 'bg-green-500/20 text-green-400'
                    : 'bg-orange-500/20 text-orange-400'"
            >
                {{ source === 'jamendo' ? 'Полный' : '30 сек' }}
            </span>

            <!-- Import button -->
            <button
                v-if="!track.already_imported && !importing"
                @click.stop="handleImport"
                class="opacity-0 group-hover:opacity-100 transition-opacity text-xs bg-primary/20 hover:bg-primary/40 text-primary px-3 py-1 rounded-full font-medium flex-shrink-0"
            >
                + В библиотеку
            </button>
            <span v-else-if="importing" class="w-4 h-4 border border-primary border-t-transparent rounded-full animate-spin flex-shrink-0" />
            <span v-else class="text-xs text-gray-500 opacity-0 group-hover:opacity-100 flex-shrink-0">✓ Добавлен</span>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue'

const props = defineProps({
    track: Object,
    source: String,
})
const emit = defineEmits(['play', 'import'])

const importing = ref(false)

function formatDuration(s) {
    if (!s) return '--:--'
    return `${Math.floor(s / 60)}:${String(s % 60).padStart(2, '0')}`
}

async function handleImport() {
    importing.value = true
    await emit('import', props.track)
    importing.value = false
    props.track.already_imported = true
}
</script>
