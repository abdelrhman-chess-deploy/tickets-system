<template>
  <div class="ticket-table card p-4 shadow-sm rounded-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h5 class="fw-bold mb-0">All Tickets</h5>
      <button 
        v-if="userType !== 'support'" 
        class="btn btn-primary rounded-pill px-4" 
        @click="goToDashboard"
      >
        + Add new Ticket
      </button>
    </div>

    <div class="table-responsive">
      <table class="table align-middle text-center">
        <thead class="table-header">
          <tr>
            <th>Key</th>
            <th>Subject</th>
            <th>Priority</th>
            <th>Status</th>
            <th>Customer</th>
            <th>Type</th>
            <th>Last Update</th>
            <th>Last Reply</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="tickets.length === 0" class="text-center">
            <td colspan="9" class="py-4 text-muted">
              <i class="bi bi-inbox fs-1 d-block mb-2"></i>
              No tickets found
            </td>
          </tr>
          <tr
            v-for="ticket in tickets"
            :key="ticket.id"
            class="ticket-row"
          >
            <td>#{{ ticket.id }}</td>
            <td>{{ truncate(ticket.title, 30) }}</td>
            <td>
              <span :class="['badge rounded-pill', getPriorityClass(ticket.priority)]">
                {{ ticket.priority }}
              </span>
            </td>
            <td>
              <div v-if="userType === 'support'" class="dropdown">
                <button
                  class="btn btn-sm dropdown-toggle text-primary"
                  type="button"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                  @click.stop
                >
                  {{ ticket.status }}
                </button>
                <ul class="dropdown-menu">
                  <li v-for="option in ['open', 'pending', 'closed']" :key="option">
                    <a
                      class="dropdown-item"
                      href="#"
                      @click.prevent="changeStatus(ticket.id, option)"
                    >
                      {{ option }}
                    </a>
                  </li>
                </ul>
              </div>

              <span v-else class="badge bg-secondary text-capitalize">
                {{ ticket.status }}
              </span>
            </td>
            <td>
              {{ ticket.client?.name || 'User name' }}
            </td>
            <td>{{ ticket.ticket_type }}</td>
            <td>{{ formatDate(ticket.updated_at) }}</td>
            <td>
              <span class="btn btn-sm btn-success-subtle rounded-pill px-3">
                {{ getLastReplyUser(ticket) }}
              </span>
            </td>
            <td>
              <div class="dropdown">
                <button 
                  class="btn btn-link text-muted p-0" 
                  type="button"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                  title="More options"
                >
                  <i class="bi bi-three-dots-vertical fs-5"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li>
                    <a 
                      class="dropdown-item" 
                      href="#" 
                      @click.prevent="goToDetails(ticket.id)"
                    >
                      <i class="bi bi-eye me-2" style="color: #0d6efd;"></i>
                      View Details
                    </a>
                  </li>
                  <li>
  <a 
    class="dropdown-item text-danger fw-semibold d-flex align-items-center gap-2" 
    href="#" 
    @click.prevent="deleteTicket(ticket.id)"
    title="Delete your own ticket"
  >
    <i class="bi bi-trash-fill"></i>
    Delete Ticket
  </a>
</li>

                </ul>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
import { useRouter } from 'vue-router'
import { ref } from 'vue'

export default {
  props: {
    tickets: Array,
    userType: {
      type: String,
      default: 'client'
    }
  },
  setup(props) {
    console.log('TicketTable userType:', props.userType) // Debug log
    console.log('Tickets data:', props.tickets) // Debug tickets data
    
    // Debug each ticket
    props.tickets.forEach((ticket, index) => {
      console.log(`Ticket ${index + 1}:`, {
        id: ticket.id,
        title: ticket.title,
        status: ticket.status,
        userType: props.userType,
        canDelete: (props.userType === 'client' || props.userType === 'Client') && ticket.status !== 'closed',
        repliesCount: ticket.replies?.length || 0
      })
    })
    
    const router = useRouter()

    const goToDashboard = () => {
      router.push('/dashboard')
    }

    const truncate = (text, length) => {
      if (!text) return '';
      return text.length > length ? text.slice(0, length) + '...' : text
    }

    const formatDate = (dateStr) => {
      if (!dateStr) return '';
      const date = new Date(dateStr)
      return date.toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: '2-digit',
      })
    }

    const getPriorityClass = (priority) => {
      if (!priority) return 'bg-secondary-subtle text-dark';
      
      switch (priority.toLowerCase()) {
        case 'high priority':
          return 'bg-danger-subtle text-danger'
        case 'medium priority':
          return 'bg-warning-subtle text-dark'
        case 'low':
          return 'bg-primary-subtle text-dark'
        case 'non-critical priority':
          return 'bg-info-subtle text-dark'
        default:
          return 'bg-secondary-subtle text-dark'
      }
    }

    const getLastReplyUser = (ticket) => {
      if (ticket.replies && ticket.replies.length > 0) {
        const lastReply = ticket.replies[0]; // Assuming replies are ordered by latest first
        return lastReply.user?.name || 'User name';
      }
      return 'User name';
    }

    const changeStatus = async (ticketId, newStatus) => {
      try {
        const response = await fetch(`https://tickets-api-eb7o.onrender.com/api/tickets/${ticketId}/status`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`,
          },
          body: JSON.stringify({ status: newStatus }),
        })

        const data = await response.json()

        if (response.ok) {
          const ticket = props.tickets.find((t) => t.id === ticketId)
          if (ticket) {
            ticket.status = newStatus
          }
        } else {
          alert(data.message || 'Failed to update status')
        }
      } catch (error) {
        console.error('Error updating status:', error)
      }
    }

    const goToDetails = (id) => {
      router.push(`/details?id=${id}`)
    }

    const deleteTicket = async (ticketId) => {
      const ticket = props.tickets.find((t) => t.id === ticketId)
      const ticketTitle = ticket?.title || `Ticket #${ticketId}`
      
      const confirmMessage = `Are you sure you want to delete "${ticketTitle}"?\n\n⚠️ This action cannot be undone and will permanently remove the ticket and all its replies.\n\nOnly you can delete your own tickets.`
      
      if (!confirm(confirmMessage)) {
        return
      }

      try {
        const token = localStorage.getItem('auth_token')
        if (!token) {
          alert('❌ Authentication token not found. Please login again.')
          return
        }

        const response = await fetch(`https://tickets-api-eb7o.onrender.com/api/tickets/${ticketId}`, {
          method: 'DELETE',
          headers: {
            'Authorization': `Bearer ${token}`,
            'Content-Type': 'application/json',
            'Accept': 'application/json',
          },
        })

        if (response.ok) {
          // Remove ticket from the list
          const index = props.tickets.findIndex((t) => t.id === ticketId)
          if (index > -1) {
            props.tickets.splice(index, 1)
          }
          alert(`✅ Your ticket "${ticketTitle}" has been deleted successfully`)
        } else {
          let errorMessage = 'Failed to delete ticket'
          try {
            const data = await response.json()
            errorMessage = data.message || errorMessage
          } catch (parseError) {
            console.error('Error parsing response:', parseError)
          }
          alert(`❌ ${errorMessage}\n\nPlease make sure you are trying to delete your own ticket.`)
        }
      } catch (error) {
        console.error('Error deleting ticket:', error)
        alert('❌ Failed to delete ticket. Please try again.')
      }
    }

    return {
      goToDetails,
      goToDashboard,
      truncate,
      formatDate,
      getPriorityClass,
      changeStatus,
      getLastReplyUser,
      deleteTicket
    }
  }
}
</script>

<style scoped>
.ticket-table {
  background-color: #fff;
  border-radius: 16px;
}

.table-header th {
  background-color: #f8f9fa;
  font-weight: 600;
  color: #333;
}

.ticket-row {
  border-bottom: 1px solid #eee;
}

.badge {
  font-size: 0.85rem;
  padding: 6px 12px;
}

.badge.bg-danger-subtle {
  background-color: #f8d7da;
  color: #842029;
}

.badge.bg-warning-subtle {
  background-color: #fff3cd;
  color: #664d03;
}

.badge.bg-primary-subtle {
  background-color: #cfe2ff;
  color: #084298;
}

.badge.bg-secondary-subtle {
  background-color: #e2e3e5;
  color: #41464b;
}

.badge.bg-info-subtle {
  background-color: #d1ecf1;
  color: #0c5460;
}

.btn-success-subtle {
  background-color: #d1fae5;
  color: #047857;
  font-weight: 500;
  font-size: 0.875rem;
}

.dropdown-toggle {
  background: transparent;
  border: none;
  font-weight: 500;
}

.dropdown-menu a {
  cursor: pointer;
}

img {
  vertical-align: middle;
}

.btn-primary {
  background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%);
  border: none;
  font-size: 0.875rem;
  padding: 0.375rem 0.75rem;
}

.btn-primary:hover {
  background: linear-gradient(135deg, #8b7bb8 0%, #e6a8d4 100%);
}

/* Dropdown styles */
.dropdown-menu {
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  border: 1px solid #e9ecef;
  min-width: 180px;
  padding: 8px 0;
}

.dropdown-item {
  padding: 8px 16px;
  font-size: 0.875rem;
  transition: all 0.2s ease;
}

.dropdown-item:hover {
  background-color: #f8f9fa;
}

.dropdown-item.text-danger:hover {
  background-color: #f8d7da;
  color: #dc3545 !important;
}

/* Add separator before delete option */
.dropdown-item.text-danger {
  border-top: 1px solid #e9ecef;
  margin-top: 4px;
  padding-top: 12px;
  font-weight: 500;
}

/* Add warning icon for delete option */
.dropdown-item.text-danger::before {
  content: "⚠️ ";
  margin-right: 4px;
}

.btn-link {
  text-decoration: none;
  transition: all 0.2s ease;
}

.btn-link:hover {
  color: #6c757d !important;
}

/* Ensure icons are visible */
.bi {
  display: inline-block;
  vertical-align: middle;
}

.bi-three-dots-vertical {
  font-size: 1.25rem;
  line-height: 1;
}

/* Make sure the dropdown button is properly styled */
.btn-link.text-muted {
  color: #6c757d !important;
  padding: 0.25rem 0.5rem;
  border-radius: 0.375rem;
}

.btn-link.text-muted:hover {
  background-color: #f8f9fa;
  color: #495057 !important;
}
</style>
