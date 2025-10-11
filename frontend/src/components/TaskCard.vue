<script setup>
defineProps({
  task: {
    type: Object,
    required: true
  }
})
</script>

<template>
  <div class="task-card">
    <h3>{{ task.title }}</h3>
    <p>{{ task.description }}</p>
    <p>Status: <strong>{{ task.completed ? '✅ Terminé' : '⏳ En cours' }}</strong></p>
  </div>
</template>

<style scoped>
.task-card {
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 1rem;
  margin: 0.5rem 0;
  background: #f9f9f9;
}
</style>
