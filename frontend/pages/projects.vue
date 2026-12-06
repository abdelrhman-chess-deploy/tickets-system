<template>
  <div class="min-vh-100 bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
      <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">
          Project Management System
        </a>
      
      </div>
    </nav>

    <div class="container-fluid py-4">
      <!-- Header -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h2 class="h3 fw-bold text-dark mb-1">Projects</h2>
          <p class="text-muted mb-0">Manage all projects and activities</p>
        </div>
        <button @click="showForm = !showForm" class="btn btn-primary">
          {{ showForm ? 'Cancel' : 'Add New Project' }}
        </button>
      </div>

      <!-- Add Project Form -->
      <div v-if="showForm" class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white border-bottom">
          <h5 class="card-title mb-0 fw-semibold text-dark">Add New Project</h5>
        </div>
        <div class="card-body">
          <form @submit.prevent="createProject">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold text-dark">Project Name</label>
                <input v-model="form.name" type="text" class="form-control" placeholder="Project name" required />
              </div>
           
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold text-dark">Description</label>
              <textarea v-model="form.description" rows="4" class="form-control" placeholder="Project description" required></textarea>
            </div>
            <div class="d-flex justify-content-end gap-2">
              <button type="button" @click="showForm = false" class="btn btn-outline-secondary">Cancel</button>
              <button type="submit" :disabled="creating" class="btn btn-primary">
                <span v-if="creating" class="d-flex align-items-center">
                  <div class="spinner-border spinner-border-sm me-2" role="status">
                    <span class="visually-hidden">Creating...</span>
                  </div>
                  Creating...
                </span>
                <span v-else>Create Project</span>
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Error Message -->
      <div v-if="error" class="alert alert-danger" role="alert">
        <span class="me-2">⚠️</span>
        {{ error }}
      </div>

      <!-- Loading State -->
      <div v-if="pending" class="text-center py-5">
        <div class="spinner-border text-primary mb-3" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
        <p class="text-muted">Loading projects...</p>
      </div>

      <!-- Empty State -->
      <div v-else-if="!projects.length" class="text-center py-5">
        <div class="text-muted mb-3" style="font-size: 3rem;">📁</div>
        <h5 class="text-muted">No Projects Found</h5>
        <p class="text-muted">Start by adding a new project</p>
        <button @click="showForm = true" class="btn btn-primary">Add New Project</button>
      </div>


      <div v-else class="row g-4">
        <div v-for="project in projects" :key="project.id" class="col-lg-4 col-md-6">
          <ProjectCard :project="project" @edit="editProject" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useAuth } from '~/composables/useAuth'
import ProjectCard from '~/components/ProjectCard.vue'

const { api, user, logout } = useAuth()

const projects = ref([])
const pending = ref(true)
const creating = ref(false)
const error = ref(null)
const showForm = ref(false)

const form = ref({
  name: '',
  description: '',

})

const fetchProjects = async () => {
  try {
    pending.value = true
    const response = await api.get('/projects')
    projects.value = response.data || []
  } catch (err) {
    console.error('Error fetching projects:', err)
    error.value = 'Failed to load projects'
  } finally {
    pending.value = false
  }
}

const createProject = async () => {
  if (!form.value.name || !form.value.description ) {
    error.value = 'Please fill in all required fields'
    return
  }

  try {
    creating.value = true
    error.value = null
    const response = await api.post('/projects', form.value)
    projects.value.unshift(response.data)
    showForm.value = false
    form.value = { name: '', description: '' }
  } catch (err) {
    console.error('Error creating project:', err)
    error.value = 'Failed to create project'
  } finally {
    creating.value = false
  }
}

const editProject = (project) => {
  console.log('Edit project:', project)

}

onMounted(fetchProjects)
</script>

<style scoped>
.navbar-brand {
  font-size: 1.5rem;
  color: white !important;
}

.card {
  border-radius: 0.75rem;
  transition: all 0.3s ease;
  border: none;
}

.card-header {
  border-radius: 0.75rem 0.75rem 0 0 !important;
  background: rgba(255, 255, 255, 0.95);
  border-bottom: 1px solid rgba(0, 0, 0, 0.125);
}

.form-label {
  color: #2c3e50 !important;
  font-size: 1rem;
  margin-bottom: 0.5rem;
}

.form-control {
  border-radius: 0.5rem;
  border: 2px solid #e9ecef;
  padding: 0.75rem 1rem;
  font-size: 1rem;
  transition: all 0.3s ease;
  color: #2c3e50;
}

.form-control:focus {
  border-color: #0d6efd;
  box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
  color: #2c3e50;
}

.form-control::placeholder {
  color: #6c757d;
  font-weight: 400;
}

.btn {
  border-radius: 0.5rem;
  font-weight: 600;
  padding: 0.75rem 1.5rem;
  transition: all 0.3s ease;
  font-size: 1rem;
}

.btn-primary {
  background-color: #0d6efd;
  border: none;
  color: white;
}

.btn-primary:hover {
  background-color: #0b5ed7;
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(13, 110, 253, 0.3);
}

.btn-primary:disabled {
  background-color: #6c757d;
  transform: none;
  box-shadow: none;
}

.btn-outline-secondary {
  border: 2px solid #e9ecef;
  color: #6c757d;
  font-weight: 500;
}

.btn-outline-secondary:hover {
  background: #f8f9fa;
  border-color: #dee2e6;
  color: #495057;
}

.alert {
  border-radius: 0.75rem;
  border: none;
  font-weight: 500;
}

.alert-danger {
  background-color: #dc3545;
  color: white;
}

.h3 {
  color: #2c3e50;
  font-weight: 700;
}

.text-muted {
  color: #6c757d !important;
}

.spinner-border {
  width: 1rem;
  height: 1rem;
}
</style>
