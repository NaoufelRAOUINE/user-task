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
  description: '',
  status: '',
  priority: ''
})
// console.log("Token envoyé :", auth.token)

const fetchTasks = async () => {
  try {
    const res = await fetch('http://localhost:8000/api/tasks', {
      headers: {
        Authorization: `Bearer ${auth.token}`,
        "Content-Type": "application/json"
      }
    })

    if (!res.ok) throw new Error('Impossible de charger les tâches')

    const data = await res.json()
    tasks.value = data['hydra:member'] || []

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
        'Content-Type': 'application/ld+json',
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
    <h1>🗂️ Mes Tâches</h1>

    <!-- Formulaire ajout tâche -->
    <form @submit.prevent="addTask" style="margin-bottom: 2rem">
      <input v-model="newTask.title" type="text" placeholder="Titre de la tâche" required />
      <input v-model="newTask.description" type="text" placeholder="Description" />
      <select v-model="newTask.status">
        <option disabled value="">-- Statut --</option>
        <option value="todo">En attente</option>
        <option value="in_progress">En cours</option>
        <option value="completed">Terminée</option>
      </select>
      <select v-model="newTask.priority">
        <option disabled value="">-- Priorité --</option>
        <option value="low">Basse</option>
        <option value="medium">Moyenne</option>
        <option value="high">Haute</option>
      </select>
      <button type="submit">➕ Ajouter</button>
    </form>

    <!-- États de chargement / erreur -->
    <p v-if="loading">⏳ Chargement des tâches...</p>
    <p v-if="error" style="color: red">❌ {{ error }}</p>
    <p v-if="!loading && !error && tasks.length === 0">Aucune tâche trouvée.</p>

    <!-- Liste des tâches -->
    <div v-if="!loading && !error && tasks.length > 0" class="task-list">
      <div v-for="task in tasks" :key="task.id" class="task-item">
        <div class="task-card">
          <h3>{{ task.title }}</h3>
          <p><strong>Description :</strong> {{ task.description || 'Aucune description' }}</p>
          <p><strong>Statut :</strong>
            <span :class="{
              todo: task.status === 'todo',
              inprogress: task.status === 'in_progress',
              completed: task.status === 'completed'
            }">
              {{ task.status }}
            </span>
          </p>
          <p><strong>Priorité :</strong> {{ task.priority }}</p>
          <p><strong>Créée le :</strong> {{ new Date(task.createdAt).toLocaleString() }}</p>
          <p v-if="task.user">
            <strong>Utilisateur :</strong> {{ task.user.email || task.user.username }}
          </p>
        </div>
      </div>
    </div>

  </div>
</template>


<style>
form {
  display: flex;
  gap: 0.5rem;
  margin-bottom: 1rem;
}

input,
select {
  padding: 0.5rem;
  border: 1px solid #ccc;
  border-radius: 4px;
}

button {
  padding: 0.5rem 1rem;
  background-color: #28a745;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

button:hover {
  background-color: #218838;
}

.task-card {
  border: 1px solid #ccc;
  padding: 1rem;
  margin-bottom: 1rem;
  border-radius: 4px;
}

.task-card h3 {
  margin: 0 0 0.5rem 0;
}

.task-card p {
  margin: 0.25rem 0;
  color: #555;
}

.task-card .status {
  font-weight: bold;
}

.task-card .priority {
  font-style: italic;
}

.task-card button {
  margin-top: 0.5rem;
  padding: 0.25rem 0.5rem;
  background-color: #007bff;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.task-card button:hover {
  background-color: #0056b3;
}
.todo {
  color: orange;
}
.inprogress {
  color: blue;
}
.completed {
  color: green;
}
.task-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}
.task-item {
  flex: 1;
}
.task-card {
  border: 1px solid #ccc;
  padding: 1rem;
  border-radius: 4px;
  background-color: #f9f9f9;
}
.task-card h3 {
  margin-top: 0;
}
.task-card p {
  margin: 0.5rem 0;
}
.task-card strong {
  font-weight: bold;
}
.task-card button {
  margin-top: 0.5rem;
  padding: 0.25rem 0.5rem;
  background-color: #007bff;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
.task-card button:hover {
  background-color: #0056b3;
}
</style>