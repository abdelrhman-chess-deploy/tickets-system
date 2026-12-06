<template>
  <div class="min-vh-100 bg-light">
    <div class="container-fluid py-4">
      <!-- Stats Cards Row -->
      <div class="row gx-4 mb-4 px-2">
        <div class="col-xl-3 col-lg-6 col-md-6 stat-card-wrapper">
          <TicketStatsCard 
            :count="statusCounts.new" 
            label="New Ticket" 
            type="new"
          />
        </div>
        <div class="col-xl-3 col-lg-6 col-md-6 stat-card-wrapper">
          <TicketStatsCard 
            :count="statusCounts.open" 
            label="Opened Ticket" 
            type="opened"
          />
        </div>
        <div class="col-xl-3 col-lg-6 col-md-6 stat-card-wrapper">
          <TicketStatsCard 
            :count="statusCounts.pending" 
            label="Pending Ticket" 
            type="pending"
          />
        </div>
        <div class="col-xl-3 col-lg-6 col-md-6 stat-card-wrapper">
          <TicketStatsCard 
            :count="statusCounts.closed" 
            label="Closed Ticket" 
            type="closed"
          />
        </div>
      </div>

      <!-- Tickets Table -->
      <div class="px-2">
        <TicketTable :tickets="tickets" :userType="user?.role" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from '~/composables/useAuth'



const { user, initAuth } = useAuth()
const { api } = useAuth()

const tickets = ref([])
const projects = ref([])
const pending = ref(true)
const creating = ref(false)
const error = ref(null)
const showForm = ref(false)

const form = ref({
  project_id: '',
  title: '',
  description: ''
})

// ✅ Count tickets by status
const statusCounts = computed(() => {
  const counts = {
    new: 0,
    open: 0,
    pending: 0,
    closed: 0
  }

  for (const ticket of tickets.value) {
    const status = ticket.status?.toLowerCase()
    if (counts[status] !== undefined) {
      counts[status]++
    }
  }

  return counts
})

// ✅ Fetch data
const fetchTickets = async () => {
  try {
    pending.value = true
    const response = await api.get('/tickets')
    tickets.value = response.data || []
    
    // Add some sample data if no tickets exist
    if (tickets.value.length === 0) {
      tickets.value = [
        {
          id: 1,
          title: 'Create new feature Lorem Ipsum dolor sit amet',
          description: 'This is a sample ticket description',
          priority: 'High Priority',
          status: 'open',
          ticket_type: 'Enhancer',
          client: { name: 'John Doe', company_name: 'Tech Corp' },
          created_at: '2024-01-15T10:30:00Z',
          updated_at: '2024-01-15T10:30:00Z',
          replies: [{ user: { name: 'Support User' } }]
        },
        {
          id: 2,
          title: 'Bug fix for login system',
          description: 'Users cannot login with correct credentials',
          priority: 'Medium Priority',
          status: 'pending',
          ticket_type: 'Issues',
          client: { name: 'Jane Smith', company_name: 'Web Solutions' },
          created_at: '2024-01-14T14:20:00Z',
          updated_at: '2024-01-14T14:20:00Z',
          replies: [{ user: { name: 'Admin User' } }]
        },
        {
          id: 3,
          title: 'Add payment integration',
          description: 'Integrate PayPal and Stripe payment methods',
          priority: 'Low',
          status: 'closed',
          ticket_type: 'New Feature',
          client: { name: 'Mike Johnson', company_name: 'E-Commerce Inc' },
          created_at: '2024-01-13T09:15:00Z',
          updated_at: '2024-01-13T09:15:00Z',
          replies: [{ user: { name: 'Developer User' } }]
        }
      ]
    }
  } catch (err) {
    console.error('Error fetching tickets:', err)
    error.value = 'Failed to load tickets'
  } finally {
    pending.value = false
  }
}

const fetchProjects = async () => {
  try {
    const response = await api.get('/projects')
    projects.value = response.data || []
  } catch (err) {
    console.error('Error fetching projects:', err)
  }
}

const createTicket = async () => {
  if (!form.value.project_id || !form.value.title || !form.value.description) {
    error.value = 'Please fill in all required fields'
    return
  }

  try {
    creating.value = true
    error.value = null
    const response = await api.post('/tickets', form.value)
    tickets.value.unshift(response.data)
    showForm.value = false
    form.value = { project_id: '', title: '', description: '' }
  } catch (err) {
    console.error('Error creating ticket:', err)
    error.value = 'Failed to create ticket'
  } finally {
    creating.value = false
  }
}

onMounted(async () => {
  await initAuth()
  await fetchTickets()
  await fetchProjects()
})
</script>

<style scoped>
.stat-card-wrapper {
  border-left: 1px solid #dee2e6;
  border-right: 1px solid #dee2e6;
  padding-left: 10px;
  padding-right: 10px;
}

.stat-card-wrapper:first-child {
  border-left: none;
}

.stat-card-wrapper:last-child {
  border-right: none;
}

/* للشاشات الصغيرة: استخدم فاصل سفلي بدلاً من الجوانب */
@media (max-width: 991px) {
  .stat-card-wrapper {
    border-left: none;
    border-right: none;
    border-bottom: 1px solid #dee2e6;
    margin-bottom: 15px;
    padding-bottom: 15px;
  }
}
.navbar-brand {
  font-size: 1.5rem;
  color: white !important;
}

.card {
  border-radius: 0.75rem;
  border: none;
}

.card-header {
  border-radius: 0.75rem 0.75rem 0 0;
  background: white;
  border-bottom: 1px solid #dee2e6;
}

.form-label {
  font-size: 1rem;
  margin-bottom: 0.5rem;
}

.form-control,
.form-select {
  border-radius: 0.5rem;
  border: 1px solid #ced4da;
  padding: 0.75rem 1rem;
  font-size: 1rem;
  color: #2c3e50;
}

.form-control:focus,
.form-select:focus {
  border-color: #0d6efd;
  box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

.form-control::placeholder {
  color: #6c757d;
}

.btn {
  border-radius: 0.5rem;
  font-weight: 600;
  padding: 0.75rem 1.5rem;
  font-size: 1rem;
}

.btn-primary {
  background-color: #0d6efd;
  border: none;
  color: white;
}

.btn-primary:hover {
  background-color: #0b5ed7;
}

.btn-primary:disabled {
  background-color: #6c757d;
}

.btn-outline-secondary {
  border: 1px solid #ced4da;
  color: #6c757d;
}

.btn-outline-secondary:hover {
  background-color: #f8f9fa;
  color: #495057;
}

.alert {
  border-radius: 0.75rem;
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

.spinner-border {
  width: 1rem;
  height: 1rem;
}
</style>
