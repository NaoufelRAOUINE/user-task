<script setup>
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
auth.loadToken()
</script>

<template>
  <router-view />
</template>
<style>
</style>