<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const form = ref({ email: '', password: '' })
const error = ref('')

const register = async () => {
    try {
        const res = await fetch('http://localhost:8000/api/register', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(form.value)
        })
        if (!res.ok) throw new Error('Register failed')
        router.push('/login')
    } catch (e) {
        error.value = 'Impossible de créer le compte'
    }
}
</script>

<template>
    <div>
        <h1>Register</h1>
        <input v-model="form.email" placeholder="Email" />
        <input v-model="form.password" type="password" placeholder="Password" />
        <input type="text" v-model="form.firstName" placeholder="Prénom" />
        <input type="text" v-model="form.lastName" placeholder="Nom" />
        <button @click="register">Register</button>
        <p v-if="error">{{ error }}</p>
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
