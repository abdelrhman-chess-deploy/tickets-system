<template>
  <div class="row m-0 min-vh-100 bg-light">
    <!-- Sidebar Tickets -->
    <div class="col-md-4 p-4 border-end bg-white">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Recent Tickets</h5>
        <button class="btn btn-primary rounded-circle"><i class="bi bi-plus-lg"></i></button>
      </div>
      <input 
        type="text" 
        class="form-control mb-3" 
        placeholder="Search here..." 
        v-model="searchQuery"
        @input="filterTickets"
      />
      
      <div v-for="ticket in filteredTickets" :key="ticket.id" class="d-flex align-items-start p-3 rounded mb-2 ticket-item" @click="goToDetails(ticket.id)" style="cursor:pointer">
        <div class="avatar me-3">{{ ticket.client?.name?.charAt(0)?.toUpperCase() || 'U' }}</div>
        <div class="flex-grow-1">
          <div class="fw-bold">{{ ticket.client?.name || 'User name' }}</div>
          <div class="text-muted small mb-2">{{ formatDate(ticket.created_at) }}</div>
          <div class="small text-truncate ticket-description-sidebar">{{ ticket.description }}</div>
          <div class="mt-2">
            <span class="badge bg-success me-1" v-if="ticket.status === 'open'">Open</span>
            <span class="badge bg-danger me-1" v-if="ticket.priority === 'High Priority'">High Priority</span>
            <span class="badge bg-warning text-dark">{{ ticket.ticket_type }}</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Ticket Details -->
    <div class="col-md-8 p-0 d-flex flex-column" v-if="ticket" style="height: 100vh;">
      <!-- Header Section -->
      <div class="p-4 border-bottom bg-white">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <h5 class="fw-bold">{{ ticket.title }}</h5>
            <div class="mt-2">
              <span class="badge bg-success me-1" v-if="ticket.status === 'open'">Open</span>
              <span class="badge bg-danger me-1" v-if="ticket.priority === 'High Priority'">High Priority</span>
              <span class="badge bg-warning text-dark">{{ ticket.ticket_type }}</span>
            </div>
          </div>
          <div class="d-flex align-items-center">
            <div class="avatar me-2">P</div>
            <span class="text-muted">{{ ticket.client?.company_name || 'Company Name' }}</span>
          </div>
        </div>
      </div>

      <!-- Content Section with Scroll -->
      <div class="flex-grow-1 overflow-auto p-4">
        <!-- التذكرة الأساسية -->
        <div class="d-flex mb-3">
          <div class="avatar me-3">{{ ticket.client?.name?.charAt(0)?.toUpperCase() || 'U' }}</div>
          <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="fw-bold">{{ ticket.client?.name || 'User name' }}</div>
                <div class="text-muted small mb-2">{{ formatDate(ticket.created_at) }}</div>
              </div>
              <button class="btn btn-sm btn-link text-muted p-0">
                <i class="bi bi-x-lg"></i>
              </button>
            </div>
            <div class="ticket-description ticket-description-main" style="max-width: 100%; overflow: hidden; word-wrap: break-word;">{{ ticket.description }}</div>

            <!-- مرفقات -->
            <div class="mt-3" v-if="ticket.ticket_attachments && ticket.ticket_attachments !== 'null'">
              <h6 class="fw-bold mb-2">{{ getAttachmentsCount() }} Attachments</h6>
              <div class="d-flex gap-2 mt-2 flex-wrap">
                <div class="file-box" v-for="(file, index) in getAttachments()" :key="index">
                  <!-- PDF Files -->
                  <div class="file-icon pdf-icon" v-if="getFileExtension(file) === 'pdf'">
                    <span class="file-emoji">📄</span>
                  </div>
                  
                  <!-- Image Files -->
                  <img 
                    v-else-if="isImageFile(file)" 
                    :src="`https://tickets-api-eb7o.onrender.com/storage/${file}`" 
                    class="attachment-preview" 
                    :alt="getFileName(file)"
                    @error="handleImageError"
                  />
                  
                  <!-- Other Files -->
                  <div class="file-icon doc-icon" v-else>
                    <span class="file-emoji">📄</span>
                  </div>
                  
                  <div class="file-info">
                    <span class="file-name small text-truncate">{{ getFileName(file) }}</span>
                    <span class="file-size small text-truncate">{{ getFileSize(file) }}</span>
                  </div>
                  
                  <a :href="`https://tickets-api-eb7o.onrender.com/storage/${file}`" download class="download-link" :title="`Download ${getFileName(file)}`">
                    <span class="download-emoji">⬇️</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- الردود -->
        <div class="border-top pt-3">
          <div v-for="reply in replies" :key="reply.id" class="d-flex mb-3">
            <div class="avatar me-3">{{ reply.user?.name?.charAt(0)?.toUpperCase() || 'U' }}</div>
            <div class="flex-grow-1">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <div class="fw-bold">{{ reply.user?.name || 'User name' }}</div>
                  <div class="text-muted small mb-1">{{ formatDate(reply.created_at) }}</div>
                </div>
                <button class="btn btn-sm btn-link text-muted p-0">
                  <i class="bi bi-arrows-expand"></i>
                </button>
              </div>
              <div class="reply-message reply-message-main" style="max-width: 100%; overflow: hidden; word-wrap: break-word;">{{ reply.message }}</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Fixed Reply Input Section -->
      <div class="p-4 border-top bg-white">
        <div class="input-group">
          <span class="input-group-text bg-transparent border-end-0">
            <i class="bi bi-at"></i>
          </span>
          <input 
            type="text" 
            class="form-control border-start-0" 
            placeholder="Type a new message..." 
            v-model="newMessage"
            @keyup.enter="submitReply"
          />
          <button class="btn btn-primary" @click="submitReply">
            <i class="bi bi-send"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuth } from '~/composables/useAuth';

const route = useRoute();
const router = useRouter();
const { api } = useAuth();

const ticketId = ref(route.query.id);
const ticket = ref(null);
const replies = ref([]);
const newMessage = ref('');
const recentTickets = ref([]);
const searchQuery = ref('');

// Filtered tickets based on search
const filteredTickets = computed(() => {
  if (!searchQuery.value.trim()) {
    return recentTickets.value;
  }

  const query = searchQuery.value.toLowerCase();
  return recentTickets.value.filter(ticket =>
    ticket.title?.toLowerCase().includes(query) ||
    ticket.description?.toLowerCase().includes(query) ||
    ticket.client?.name?.toLowerCase().includes(query) ||
    ticket.ticket_type?.toLowerCase().includes(query)
  );
});

const filterTickets = () => {
  // This function is called on input, but the filtering is handled by computed
  // We can add additional logic here if needed
};

watch(() => route.query.id, (newId) => {
  ticketId.value = newId;
  fetchTicket();
  fetchReplies();
});

const formatDate = (dateStr) => {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  return date.toLocaleDateString('en-GB', {
    day: '2-digit',
    month: 'short',
    year: 'numeric'
  }) + ' • ' + date.toLocaleTimeString('en-GB', {
    hour: '2-digit',
    minute: '2-digit',
    hour12: true
  });
};

const getAttachments = () => {
  if (!ticket.value?.ticket_attachments) return [];
  
  // Handle different attachment formats
  try {
    // If it's already an array
    if (Array.isArray(ticket.value.ticket_attachments)) {
      return ticket.value.ticket_attachments;
    }
    
    // If it's a JSON string
    if (typeof ticket.value.ticket_attachments === 'string') {
      const parsed = JSON.parse(ticket.value.ticket_attachments);
      return Array.isArray(parsed) ? parsed : [parsed];
    }
    
    // If it's a single file path
    return [ticket.value.ticket_attachments];
  } catch (error) {
    console.error('Error parsing attachments:', error);
    // If parsing fails, treat as single file
    return ticket.value.ticket_attachments ? [ticket.value.ticket_attachments] : [];
  }
};

const getAttachmentsCount = () => {
  return getAttachments().length;
};

const getFileName = (filePath) => {
  if (!filePath) return 'file';
  // Extract filename from path
  const parts = filePath.split('/');
  const filename = parts[parts.length - 1];
  return filename || 'file';
};

const getFileSize = (filePath) => {
  // This is a placeholder - in a real app you'd get the actual file size
  // For now, we'll return a random size based on file extension
  const extension = filePath.split('.').pop()?.toLowerCase();
  if (extension === 'pdf') {
    return Math.floor(Math.random() * 100) + 50 + ' KB';
  } else if (['jpg', 'jpeg', 'png'].includes(extension)) {
    return Math.floor(Math.random() * 500) + 100 + ' KB';
  } else {
    return Math.floor(Math.random() * 50) + 10 + ' KB';
  }
};

const getFileExtension = (filePath) => {
  if (!filePath) return '';
  const parts = filePath.split('.');
  return parts.length > 1 ? parts[parts.length - 1].toLowerCase() : '';
};

const isImageFile = (filePath) => {
  const extension = getFileExtension(filePath);
  return ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(extension);
};

const handleImageError = (event) => {
  // Replace broken image with a placeholder
  event.target.style.display = 'none';
  const icon = document.createElement('i');
  icon.className = 'bi bi-image text-muted fs-4';
  event.target.parentNode.insertBefore(icon, event.target);
};

const fetchTicket = async () => {
  try {
    if (!ticketId.value) throw new Error('No ticket ID provided');
    const data = await api.get(`/tickets/${ticketId.value}`);
    ticket.value = data.data;
    console.log('Ticket data:', ticket.value); // Debug log
  } catch (error) {
    console.error('Error fetching ticket:', error);
    ticket.value = null;
  }
};

const fetchReplies = async () => {
  try {
    if (!ticketId.value) throw new Error('No ticket ID provided');
    const data = await api.get(`/tickets/${ticketId.value}/replies`);
    replies.value = data.data;
  } catch (error) {
    console.error('Error fetching replies:', error);
    replies.value = [];
  }
};

const fetchRecentTickets = async () => {
  try {
    const data = await api.get('/tickets');
    recentTickets.value = data.data;
  } catch (error) {
    console.error('Error fetching recent tickets:', error);
    recentTickets.value = [];
  }
};

const submitReply = async () => {
  if (!newMessage.value.trim()) return;
  try {
    const data = await api.post(`/tickets/${ticketId.value}/replies`, { message: newMessage.value });
    if (data.success) {
      replies.value.unshift(data.data);
      newMessage.value = '';
    } else {
      alert(data.message || 'Failed to send reply.');
    }
  } catch (error) {
    console.error('Error submitting reply:', error);
    alert('Failed to send reply.');
  }
};

const goToDetails = (id) => {
  router.push({ name: 'details', query: { id } });
};

onMounted(() => {
  if (!ticketId.value) {
    console.error('No ticket ID provided');
    return;
  }
  fetchTicket();
  fetchReplies();
  fetchRecentTickets();
});
</script>

<style scoped>
/* Main layout styles */
.row {
  height: 100vh;
  overflow: hidden;
}

.col-md-4 {
  height: 100vh;
  overflow-y: auto;
}

.col-md-8 {
  height: 100vh;
  overflow: hidden;
  word-wrap: break-word;
}

/* Ticket item styles */
.ticket-item {
  transition: background-color 0.2s ease;
  cursor: pointer;
  max-width: 100%;
  overflow: hidden;
}

.ticket-item:hover {
  background-color: #f0f2f5;
}

.ticket-item .flex-grow-1 {
  min-width: 0;
  overflow: hidden;
}

/* Avatar styles */
.avatar {
  width: 40px;
  height: 40px;
  background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%);
  color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  flex-shrink: 0;
}

/* File attachment styles */
.file-box {
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 8px 12px;
  display: flex;
  align-items: center;
  gap: 8px;
  background: #fafafa;
  font-size: 0.9rem;
  width: 200px;
  transition: all 0.2s ease;
  overflow: hidden;
}

.file-box:hover {
  background: #f0f0f0;
  border-color: #007bff;
}

.file-icon {
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 4px;
  font-size: 1.2rem;
  flex-shrink: 0;
}

.pdf-icon {
  background-color: #dc3545; /* Bootstrap danger red */
  color: #ffffff;
}

.doc-icon {
  background-color: #007bff; /* Bootstrap primary blue */
  color: #ffffff;
}

.file-emoji {
  font-size: 1.2rem;
}

.download-emoji {
  font-size: 1rem;
  color: #007bff;
}

.fallback-icon {
  font-size: 1.2rem;
}

.file-info {
  display: flex;
  flex-direction: column;
  flex-grow: 1;
  min-width: 0;
  overflow: hidden;
}

.file-name {
  font-weight: 500;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.file-size {
  color: #666;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.download-link {
  color: #007bff;
  text-decoration: none;
  padding: 4px;
  border-radius: 4px;
  transition: all 0.2s ease;
  background-color: transparent;
  flex-shrink: 0;
}

.download-link:hover {
  color: #0056b3;
  background: #e3f2fd;
}

.attachment-preview {
  width: 40px;
  height: 40px;
  object-fit: cover;
  border-radius: 4px;
  border: 1px solid #ddd;
  flex-shrink: 0;
}

/* Text content styles */
.ticket-description {
  line-height: 1.6;
  color: #333;
}

.ticket-description-main {
  max-width: 100%;
  word-wrap: break-word;
  overflow-wrap: break-word;
  hyphens: auto;
  overflow: hidden;
  white-space: pre-wrap;
  word-break: break-word;
}

.ticket-description-sidebar {
  max-width: 100%;
  max-height: 3rem;
  overflow: hidden;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  line-height: 1.4;
}

.reply-message {
  line-height: 1.6;
  color: #333;
}

.reply-message-main {
  max-width: 100%;
  word-wrap: break-word;
  overflow-wrap: break-word;
  hyphens: auto;
  overflow: hidden;
  white-space: pre-wrap;
  word-break: break-word;
}

/* Input styles */
.input-group-text {
  border-color: #dee2e6;
}

.form-control:focus {
  border-color: #007bff;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.btn-primary {
  background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%);
  border: none;
}

.btn-primary:hover {
  background: linear-gradient(135deg, #8b7bb8 0%, #e6a8d4 100%);
}

/* Flex utilities */
.flex-grow-1 {
  overflow: hidden;
  word-wrap: break-word;
}

/* Scrollbar customization */
.overflow-auto::-webkit-scrollbar {
  width: 6px;
}

.overflow-auto::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 3px;
}

.overflow-auto::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 3px;
}

.overflow-auto::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}

/* Ensure proper spacing in scrollable content */
.overflow-auto {
  scrollbar-width: thin;
  scrollbar-color: #c1c1c1 #f1f1f1;
}
</style>