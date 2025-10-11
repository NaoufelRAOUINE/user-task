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
<style>
button {
  margin-top: 1rem;
  cursor: pointer;
}

button:hover {
  background-color: #f8d7da;
}

button {
  padding: 0.5rem 1rem;
  background-color: #dc3545;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

button:hover {
  background-color: #c82333;
}
</style>
