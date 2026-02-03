// src/router/index.js
import { createRouter, createWebHistory } from 'vue-router'
import App from '@/App.vue'
import Dashboard from '@/views/Dashboard.vue'
import Login from '@/views/Login.vue'
import Intervention from '@/views/Intervention.vue'
import Client from '@/views/Client.vue'
import ReparationsVoiture from '@/views/ReparationsVoiture.vue'

const routes = [
  { path: '/', redirect: '/login' },
  { path: '/login', component: Login },
  { path: '/dashboard', component: Dashboard },
  { path: '/interventions', component: Intervention }, // <-- route ajoutée
  { path: '/clients', component: Client },
  { path: '/cars', component: ReparationsVoiture },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})


export default router
