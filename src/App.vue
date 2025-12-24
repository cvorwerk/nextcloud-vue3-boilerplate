<template>
  <NcContent app-name="todo_boilerplate">
    <NcAppNavigation aria-label="Main Navigation">
      <NcAppNavigationItem 
        name="All Tasks" 
        icon="icon-category-organization" 
        :active="true" 
      />
    </NcAppNavigation>

    <NcAppContent>
      <div class="padding-container">
        <h2>My Tasks</h2>
        
        <div class="input-group">
            <input 
                v-model="newTaskTitle" 
                type="text" 
                placeholder="New task..." 
                class="task-input"
                @keyup.enter="addTask"
            />
            <button @click="addTask" :disabled="loading || !newTaskTitle">
                Add
            </button>
        </div>

        <div v-if="loading" class="loading">Loading data...</div>
        
        <div v-else-if="tasks.length === 0" class="empty-state">
            No tasks found. Create one!
        </div>

        <ul v-else class="task-list">
          <li v-for="task in tasks" :key="task.id" class="task-item">
            <label>
                <input type="checkbox" :checked="task.done" />
                {{ task.title }}
            </label>
          </li>
        </ul>
      </div>
    </NcAppContent>
  </NcContent>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { NcContent, NcAppNavigation, NcAppNavigationItem, NcAppContent } from '@nextcloud/vue'
import axios from '@nextcloud/axios'
import { generateUrl } from '@nextcloud/router'

const tasks = ref([])
const loading = ref(true)
const newTaskTitle = ref('')

const fetchTasks = async () => {
  loading.value = true
  try {
    const response = await axios.get(generateUrl('/apps/todo_boilerplate/api/v1/tasks'))
    tasks.value = response.data
  } catch (e) {
    console.error('Error loading tasks', e)
  } finally {
    loading.value = false
  }
}

const addTask = async () => {
    if (!newTaskTitle.value.trim()) return

    try {
        const response = await axios.post(generateUrl('/apps/todo_boilerplate/api/v1/tasks'), {
            title: newTaskTitle.value
        })
        
        tasks.value.push(response.data)
        newTaskTitle.value = ''
    } catch (e) {
        console.error('Error creating task', e)
        alert('Could not save task!')
    }
}

onMounted(() => {
  fetchTasks()
})
</script>

<style scoped>
.padding-container {
  padding: 20px;
  max-width: 600px;
}

.input-group {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}

.task-input {
    flex-grow: 1;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.task-list {
    list-style: none;
    padding: 0;
}

.task-item {
    padding: 10px;
    border-bottom: 1px solid #eee;
}
</style>
