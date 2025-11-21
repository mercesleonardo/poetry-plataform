import { createApp } from 'vue'
import { createPinia } from 'pinia'
import router from './router'

import { vMaska } from "maska/vue"

import 'bootstrap/dist/css/bootstrap.min.css'
import 'bootstrap/dist/js/bootstrap.bundle.min.js'

import './style.css'
import App from './App.vue'

const app = createApp(App)

app.use(createPinia())
app.use(router)

app.directive("maska", vMaska)

app.mount('#app')
