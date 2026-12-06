<template>
  <div class="card h-100 shadow-sm border-0 hover-shadow">
    <div class="card-body">
  
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="flex-grow-1">
          <h5 class="card-title fw-bold text-dark mb-2">{{ ticket.title }}</h5>
          <div class="d-flex flex-wrap gap-3 text-muted small">
            <span>{{ ticket.project?.name || 'No Project' }}</span>
            <span>{{ formatDate(ticket.created_at) }}</span>
          </div>
        </div>
        <div class="ms-2">
          <span :class="statusClass" class="badge rounded-pill">
            {{ getStatusText(ticket.status) }}
          </span>
        </div>
      </div>

      <p class="card-text text-muted mb-3">{{ ticket.description }}</p>

      <div class="d-flex justify-content-between align-items-center pt-3 border-top">
        <div class="text-muted small">
          {{ ticket.user?.name || 'Unknown User' }}
        </div>

        <div class="btn-group position-relative">
       <button
  @click="$router.push(`/ticket/${ticket.id}`)"
  class="btn btn-outline-primary btn-sm"
  type="button"
>
  View Details
</button>

         
          <button
            class="btn btn-outline-secondary btn-sm dropdown-toggle"
            @click="showStatusDropdown = !showStatusDropdown"
          >
            Edit
          </button>
<ul
  v-if="showStatusDropdown"
  class="dropdown-menu show"
  style="position: absolute; top: 100%; right: 30px; z-index: 2000; background: white;"
>
  <li>
    <button class="dropdown-item" @click="updateStatus('open')">Open</button>
  </li>
  <li>
    <button class="dropdown-item" @click="updateStatus('closed')">Closed</button>
  </li>
</ul>

        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'

const props = defineProps({
  ticket: {
    type: Object,
    required: true
  }
})

const showStatusDropdown = ref(false)

const statusClass = computed(() => {
  switch (props.ticket.status) {
    case 'open':
      return 'bg-success text-white'

    case 'closed':
      return 'bg-danger text-white'
      
    default:
      return 'bg-secondary text-white'
  }
})

const getStatusText = (status) => {
  const statusMap = {
    open: 'Open',
    pending: 'Pending',
    closed: 'Closed',
    in_progress: 'In Progress'
  }
  return statusMap[status] || status
}

const formatDate = (dateString) => {
  if (!dateString) return 'N/A'
  const date = new Date(dateString)
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
}

const updateStatus = async (newStatus) => {
  try {
    const response = await fetch(`https://tickets-api-eb7o.onrender.com/api/tickets/${props.ticket.id}/status`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        Authorization: `Bearer ${localStorage.getItem('auth_token')}`
      },
      body: JSON.stringify({ status: newStatus })
    })

    const data = await response.json()

    if (data.success) {
      props.ticket.status = newStatus
      showStatusDropdown.value = false
    } else {
      alert(data.message || 'Failed to update status.')
    }
  } catch (error) {
    console.error(error)
    alert('An error occurred while updating status.')
  }
}

</script>

<style scoped>
.dropdown-menu {
  z-index: 2000 !important;
}

.hover-shadow {
  transition: all 0.3s ease;
}
.hover-shadow:hover {
  transform: translateY(-2px);
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.card {
  border-radius: 0.75rem;
}

.card-title {
  font-size: 1.1rem;
  line-height: 1.4;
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
</style>
