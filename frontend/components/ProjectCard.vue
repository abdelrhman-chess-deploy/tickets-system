<!-- components/ProjectCard.vue -->
<template>
  <div class="card h-100 shadow-sm border-0 hover-shadow">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="flex-grow-1">
          <h5 class="card-title fw-bold text-dark mb-2">{{ project.name }}</h5>
          <div class="d-flex flex-wrap gap-3 text-muted small">
            <span class="d-flex align-items-center">
              {{ formatDate(project.created_at) }}
            </span>
            <span class="d-flex align-items-center">
              {{ project.tickets_count || 0 }} تذكرة
            </span>
          </div>
        </div>
        <div class="ms-2">
          <span class="badge bg-success text-white rounded-pill">
            open
          </span>
        </div>
      </div>
      
      <p class="card-text text-muted mb-3">{{ project.description }}</p>
      
      <div class="d-flex justify-content-between align-items-center pt-3 border-top">

        
        <div class="btn-group" role="group">
         
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  project: {
    type: Object,
    required: true
  }
})

const emit = defineEmits(['view', 'edit'])

const formatDate = (dateString) => {
  if (!dateString) return 'تاريخ غير محدد'
  
  const date = new Date(dateString)
  return date.toLocaleDateString('ar-SA', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
}
</script>

<style scoped>
.hover-shadow {
  transition: all 0.3s ease;
}

.hover-shadow:hover {
  transform: translateY(-2px);
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.card {
  border-radius: 0.75rem;
  transition: all 0.3s ease;
}

.card-title {
  font-size: 1.1rem;
  line-height: 1.4;
  color: #2c3e50;
}

.card-text {
  font-size: 0.9rem;
  line-height: 1.5;
  color: #6c757d;
}

.badge {
  font-size: 0.75rem;
  padding: 0.5rem 0.75rem;
  font-weight: 500;
}

.btn-group .btn {
  border-radius: 0.375rem;
  font-size: 0.8rem;
  padding: 0.375rem 0.75rem;
  font-weight: 500;
}

.btn-group .btn:first-child {
  border-top-right-radius: 0;
  border-bottom-right-radius: 0;
}

.btn-group .btn:last-child {
  border-top-left-radius: 0;
  border-bottom-left-radius: 0;
}

.btn-outline-success {
  border: 1px solid #28a745;
  color: #28a745;
}

.btn-outline-success:hover {
  background: #28a745;
  border-color: #28a745;
  color: white;
}

.btn-outline-secondary {
  border: 1px solid #6c757d;
  color: #6c757d;
}

.btn-outline-secondary:hover {
  background: #6c757d;
  border-color: #6c757d;
  color: white;
}

.text-muted {
  color: #6c757d !important;
}

.small {
  font-size: 0.875rem;
}

/* RTL Support */
.card-body {
  text-align: right;
}

.gap-3 > * {
  margin-left: 0.75rem;
  margin-right: 0;
}
</style>
