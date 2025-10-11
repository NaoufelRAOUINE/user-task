<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()

const form = ref({ email: '', password: '' })
const error = ref('')

const login = async () => {
    try {
        await auth.login(form.value.email, form.value.password)
        router.push('/')
    } catch (e) {
        error.value = 'Email ou mot de passe invalide'
    }
}
</script>

<template>
    <div>
        <h1>Login</h1>
        <input v-model="form.email" placeholder="Email" />
        <input v-model="form.password" type="password" placeholder="Password" />
        
        <button @click="login">Login</button>
        <p v-if="error" style="color:red">{{ error }}</p>
        <router-link to="/register">Pas de compte ? Inscrivez-vous</router-link>

    </div>
</template>
<style>
input, button {
    display: block;
    margin: 0.5rem 0;
}   
button {
    cursor: pointer;
}
</style>
