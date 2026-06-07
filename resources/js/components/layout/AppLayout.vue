<template>
    <div class="flex h-screen bg-surface overflow-hidden font-sans">
        <!-- Sidebar -->
        <Sidebar />

        <!-- Main content -->
        <div class="flex flex-col flex-1 overflow-hidden">
            <!-- Topbar -->
            <Topbar />

            <!-- Page content -->
            <main class="flex-1 overflow-y-auto bg-gradient-to-b from-surface-200 to-surface pb-32">
                <RouterView />
            </main>
        </div>

        <!-- Player -->
        <Player />
    </div>
</template>

<script setup>
import Sidebar from './Sidebar.vue'
import Topbar from './Topbar.vue'
import Player from './Player.vue'
import { RouterView } from 'vue-router'
</script>
