<template>
    <div class="fixed inset-0 bg-black/70 flex items-center justify-center z-50" @click.self="$emit('close')">
        <div class="bg-surface-200 rounded-2xl p-6 w-full max-w-md shadow-2xl">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold">Создать плейлист</h2>
                <button @click="$emit('close')" class="text-gray-400 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form @submit.prevent="handleCreate" class="space-y-4">
                <div>
                    <label class="block text-sm text-gray-400 mb-2">Название</label>
                    <input
                        v-model="form.name"
                        type="text"
                        required
                        placeholder="Мой плейлист"
                        class="w-full bg-surface-300 border border-white/10 rounded-lg px-4 py-3 text-white text-sm outline-none focus:border-primary transition-colors"
                    />
                </div>

                <div>
                    <label class="block text-sm text-gray-400 mb-2">Описание (необязательно)</label>
                    <textarea
                        v-model="form.description"
                        rows="3"
                        placeholder="Добавь описание..."
                        class="w-full bg-surface-300 border border-white/10 rounded-lg px-4 py-3 text-white text-sm outline-none focus:border-primary transition-colors resize-none"
                    />
                </div>

                <div class="flex items-center gap-3">
                    <input
                        v-model="form.is_public"
                        type="checkbox"
                        id="public"
                        class="w-4 h-4 accent-primary"
                    />
                    <label for="public" class="text-sm text-gray-400 cursor-pointer">Публичный плейлист</label>
                </div>

                <div v-if="error" class="bg-red-500/20 border border-red-500/30 text-red-400 text-sm rounded-lg px-4 py-3">
                    {{ error }}
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" @click="$emit('close')" class="flex-1 btn-secondary py-3">
                        Отмена
                    </button>
                    <button type="submit" :disabled="loading" class="flex-1 btn-primary py-3 flex items-center justify-center gap-2">
                        <span v-if="loading" class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" />
                        Создать
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'

const emit = defineEmits(['close', 'created'])

const loading = ref(false)
const error = ref('')
const form = ref({ name: '', description: '', is_public: false })

async function handleCreate() {
    loading.value = true
    error.value = ''
    try {
        const { data } = await axios.post('/api/playlists', form.value)
        emit('created', data)
    } catch (e) {
        error.value = e.response?.data?.message || 'Ошибка создания'
    } finally {
        loading.value = false
    }
}
</script>
