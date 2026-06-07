import axios from 'axios'

window.axios = axios
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest'
window.axios.defaults.withCredentials = true

const token = localStorage.getItem('ton_token')
if (token) {
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`
}
