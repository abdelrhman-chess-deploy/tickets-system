<template>
 <div class="min-vh-100 d-flex align-items-center justify-content-center bg-gray" dir="ltr">
    <form @submit.prevent="submitForm" class="ticket-form bg-white p-4 p-md-5 rounded-4 shadow w-100">
      <h2 class="text-center fw-bold text-dark mb-4">Add New Ticket</h2>

      <!-- Project Selection -->
      <div class="mb-3">
        <label class="form-label fw-semibold">Select Project</label>
        <select class="form-select custom-input" v-model="form.project_id" required>
          <option value="" disabled>Select a project</option>
          <option v-for="project in projects" :key="project.id" :value="project.id">
            {{ project.name }}
          </option>
        </select>
      </div>
      <h2 class="text-center fw-bold text-dark mb-4">
  Add New Ticket
  <span v-if="user" class="d-block fs-6 mt-2 text-muted">Welcome, {{ user.name }}</span>
</h2>


      <!-- Ticket Title -->
      <div class="mb-3">
        <label class="form-label fw-semibold">Ticket Title</label>
        <input type="text" class="form-control custom-input" v-model="form.title" placeholder="Enter Ticket Title" required />
      </div>

      <!-- Priority -->
      <div class="mb-4">
        <label class="form-label fw-semibold">Priority</label>
        <div class="d-flex flex-wrap gap-4">
          <label class="d-flex align-items-center gap-2">
            <input class="form-check-input" type="radio" v-model="form.priority" value="High Priority" required />
            <span class="text-danger fw-semibold">High Priority</span>
          </label>
          <label class="d-flex align-items-center gap-2">
            <input class="form-check-input" type="radio" v-model="form.priority" value="Medium Priority" />
            <span class="text-dark fw-semibold">Medium Priority</span>
          </label>
          <label class="d-flex align-items-center gap-2">
            <input class="form-check-input" type="radio" v-model="form.priority" value="Low Priority" />
            <span class="text-dark fw-semibold">Low Priority</span>
          </label>
          <label class="d-flex align-items-center gap-2">
            <input class="form-check-input" type="radio" v-model="form.priority" value="Non-Critical Priority" />
            <span class="text-dark fw-semibold">Non-Critical Priority</span>
          </label>
        </div>
      </div>

      <!-- Ticket Type -->
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Ticket Type</label>
          <select class="form-select custom-input" v-model="form.ticket_type_1" required>
            <option disabled value="">Select Type</option>
            <option>Bug Fix</option>
            <option>New Feature</option>
          </select>
        </div>
      </div>

      <!-- Ticket Details -->
      <div class="mb-3">
        <label class="form-label fw-semibold">Ticket Details</label>
        <textarea class="form-control custom-input" rows="4" v-model="form.description" placeholder="Write Details for your Ticket" required></textarea>
      </div>

      <!-- Ticket Attachments -->
      <div class="mb-4">
        <label class="form-label fw-semibold">Ticket Attachments</label>
        <div class="upload-box" @click="$refs.fileInput.click()">
          <input type="file" ref="fileInput" class="d-none" @change="handleFileChange" accept=".png,.jpg,.pdf,.txt" />
          <i class="bi bi-cloud-arrow-up fs-3 text-secondary mb-2"></i>
          <p class="text-muted mb-0">
            Drag Your Files or <span class="text-primary text-decoration-underline">Choose File</span>
          </p>
          <p class="text-secondary small">Support Only .png, .jpg, .pdf, .txt</p>
          <p v-if="fileName" class="text-success fw-medium mt-2">File: {{ fileName }}</p>
        </div>
      </div>

      <!-- Submit Button -->
      <button type="submit" class="btn submit-btn w-100">Add Ticket</button>
    </form>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

const form = ref({
  title: '',
  description: '',
  priority: '',
  ticket_type_1: '',
  project_id: ''
})

const file = ref(null)
const fileName = ref('')
const projects = ref([])
const user = ref(null) // ✅ تعريف متغير المستخدم

onMounted(async () => {
  const token = localStorage.getItem('token')

  // ✅ تحميل المشاريع
  try {
    const res = await fetch('https://tickets-api-eb7o.onrender.com/api/projects', {
      headers: {
        'Authorization': `Bearer ${token}`
      }
    })

    const data = await res.json()
    if (data.success) {
      projects.value = data.data
    }
  } catch (error) {
    console.error('Failed to load projects:', error)
  }

  // ✅ تحميل بيانات المستخدم
  try {
    const userRes = await fetch('https://tickets-api-eb7o.onrender.com/api/user', {
      headers: { 'Authorization': `Bearer ${token}` }
    })
    const userData = await userRes.json()
    if (userRes.ok) {
      user.value = userData
    }
  } catch (error) {
    console.error('Failed to load user:', error)
  }
})

const handleFileChange = (e) => {
  file.value = e.target.files[0]
  fileName.value = file.value?.name || ''
}

const submitForm = async () => {
  const formData = new FormData()
  formData.append('title', form.value.title)
  formData.append('description', form.value.description)
  formData.append('priority', form.value.priority)
  formData.append('ticket_type', form.value.ticket_type_1)
  formData.append('project_id', form.value.project_id)

  if (file.value) {
    formData.append('ticket_attachments', file.value)
  }

  const token = localStorage.getItem('token')

  try {
    const res = await fetch('https://tickets-api-eb7o.onrender.com/api/tickets', {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`
      },
      body: formData
    })

    const data = await res.json()
    if (res.ok) {
      alert('✅ Ticket Submitted!')
      router.push('/tickets')
    } else {
      alert('❌ Error: ' + data.message)
      console.error(data)
    }
  } catch (error) {
    console.error('Error submitting form:', error)
    alert('❌ Network Error!')
  }
}
</script>



<style scoped>
.bg-gray {
  background-color: #d3d3d3;
}
.ticket-form {
  max-width: 750px;
  border-radius: 12px;
  direction: ltr; /* يضمن أن كل شيء داخل الفورم LTR */
  text-align: left; /* لمحاذاة النصوص لليسار */
}

label,
.form-label,
.form-control,
.form-select,
textarea {
  text-align: left !important;
  direction: ltr !important;
}

.custom-input {
  border-radius: 8px;
  font-size: 14px;
}
.upload-box {
  border: 2px dashed #bbb;
  border-radius: 10px;
  padding: 30px;
  background-color: #f8f9fa;
  text-align: center;
  cursor: pointer;
}
.submit-btn {
  background-color: #4b4276;
  color: white;
  font-weight: 600;
  padding: 10px;
  border-radius: 8px;
}
.submit-btn:hover {
  background-color: #3b3560;
}
</style>
