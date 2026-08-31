import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './app/router'
import 'bootstrap-icons/font/bootstrap-icons.css'
import './styles/global.css'
import piniaPluginPersistedstate from 'pinia-plugin-persistedstate'

const app = createApp(App)
const pinia = createPinia()

pinia.use(piniaPluginPersistedstate)
app.use(pinia)

app.use(router)
await app.mount('#app')

document.getElementById('__vue-devtools-container__')?.remove()
