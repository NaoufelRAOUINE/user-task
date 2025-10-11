<script setup>
import { ref, onMounted } from 'vue'
import TaskCard from '@/components/TaskCard.vue'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const tasks = ref([])
const loading = ref(true)
const error = ref('')
const newTask = ref({
  title: '',
  description: ''
})
console.log("Token envoyé :", auth.token)

const fetchTasks = async () => {
  try {
    const res = await fetch('http://localhost:8000/api/tasks', {
      headers: {
        Authorization: `Bearer ${auth.token}`,
        "Content-Type": "application/json"
      }
    })

    if (!res.ok) throw new Error('Impossible de charger les tâches')

    tasks.value = await res.json()
  } catch (e) {
    error.value = e.message
  } finally {
    loading.value = false
  }
}

const addTask = async () => {
  if (!newTask.value.title) return alert('Le titre est obligatoire')

  try {
    const res = await fetch('http://localhost:8000/api/tasks', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Authorization: `Bearer ${auth.token}`
      },
      body: JSON.stringify(newTask.value)
    })

    if (!res.ok) throw new Error('Erreur lors de la création de la tâche')

    const createdTask = await res.json()
    tasks.value.push(createdTask)

    // reset form
    newTask.value.title = ''
    newTask.value.description = ''
  } catch (e) {
    alert(e.message)
  }
}

onMounted(fetchTasks)
</script>

<template>
  <div>
    <h1>Mes Tâches</h1>

    <!-- Formulaire ajout tâche -->
    <form @submit.prevent="addTask" style="margin-bottom: 2rem">
      <input v-model="newTask.title" type="text" placeholder="Titre de la tâche" required />
      <input v-model="newTask.description" type="text" placeholder="Description" />
      <button type="submit">Ajouter</button>
    </form>

    <!-- Affichage -->
    <p v-if="loading">Chargement...</p>
    <p v-if="error" style="color: red">{{ error }}</p>
    <div v-if="!loading && tasks.length === 0">Aucune tâche trouvée</div>

    <div v-for="task in tasks" :key="task.id">
      <TaskCard :task="task" />
    </div>
  </div>
</template>
