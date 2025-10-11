<script setup>
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
</script>

<template>
  <div>
    <h1>Bienvenue {{ auth.user?.email }}</h1>
    <router-link to="/tasks">Voir mes tâches</router-link>
    <button @click="auth.logout">Déconnexion</button>
  </div>
</template>
