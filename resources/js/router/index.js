import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const routes = [
    {
        path: '/',
        component: () => import('@/components/layout/AppLayout.vue'),
        children: [
            { path: '', name: 'home', component: () => import('@/views/HomeView.vue') },
            { path: 'search', name: 'search', component: () => import('@/views/SearchView.vue') },
            { path: 'library', name: 'library', component: () => import('@/views/LibraryView.vue'), meta: { auth: true } },
            { path: 'wave', name: 'wave', component: () => import('@/views/WaveView.vue'), meta: { auth: true } },
            { path: 'playlist/:id', name: 'playlist', component: () => import('@/views/PlaylistView.vue') },
            { path: 'artist/:id', name: 'artist', component: () => import('@/views/ArtistView.vue') },
            { path: 'favorites', name: 'favorites', component: () => import('@/views/FavoritesView.vue'), meta: { auth: true } },
        ],
    },
    { path: '/login', name: 'login', component: () => import('@/views/auth/LoginView.vue') },
    { path: '/register', name: 'register', component: () => import('@/views/auth/RegisterView.vue') },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

router.beforeEach((to) => {
    const auth = useAuthStore()
    if (to.meta.auth && !auth.isLoggedIn) {
        return { name: 'login' }
    }
})

export default router
