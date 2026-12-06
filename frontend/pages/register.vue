<template>
  <div class="min-vh-100 d-flex align-items-center justify-content-center bg-light">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8 col-sm-10">
          <!-- Header -->
          <div class="text-center mb-4">
            <h1 class="fw-bold text-dark mb-2">Create a New Account</h1>
            <p class="text-muted">
              Already have an account?
              <NuxtLink to="/login" class="text-primary fw-semibold text-decoration-none">
                Login
              </NuxtLink>
            </p>
          </div>

          <!-- Register Form -->
          <div class="card shadow-sm border-0">
            <div class="card-body p-4">
              <form @submit.prevent="handleRegister">
                <div v-if="errorMessage" class="alert alert-danger" role="alert">
                  {{ errorMessage }}
                </div>

                <!-- Name -->
                <div class="mb-3">
                  <label for="name" class="form-label">Full Name</label>
                  <input v-model="form.name" type="text" id="name" class="form-control" placeholder="Enter your full name" required />
                </div>

                <!-- Email -->
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input v-model="form.email" type="email" id="email" class="form-control" placeholder="Enter your email" required />
                </div>

                <!-- Password -->
                <div class="mb-3">
                  <label for="password" class="form-label">Password</label>
                  <input v-model="form.password" :type="showPassword ? 'text' : 'password'" id="password" class="form-control" placeholder="Minimum 6 characters" required />
                </div>

                <!-- Confirm Password -->
                <div class="mb-3">
                  <label for="password_confirmation" class="form-label">Confirm Password</label>
                  <input v-model="form.password_confirmation" :type="showConfirmPassword ? 'text' : 'password'" id="password_confirmation" class="form-control" placeholder="Re-enter your password" required />
                </div>

                <!-- Role -->
                <div class="mb-4">
                  <label for="role" class="form-label">Account Type</label>
                  <select v-model="form.role" id="role" class="form-select" required>
                    <option value="">Select Role</option>
                    <option value="client">Client</option>
                    <option value="support">Support</option>
                  </select>
                </div>

          
                <!-- Submit -->
                <div class="d-grid">
                  <button type="submit" class="btn btn-primary" :disabled="loading || !isFormValid">
                    <span v-if="loading">Creating Account...</span>
                    <span v-else>Register</span>
                  </button>
                </div>
              </form>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from '~/composables/useAuth'

const router = useRouter()
const { register, loading: authLoading, error: authError, isAuthenticated } = useAuth()

const form = ref({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
  role: ''
})

const loading = ref(false)
const errorMessage = ref('')
const showPassword = ref(false)
const showConfirmPassword = ref(false)

const isFormValid = computed(() => {
  return (
    form.value.name &&
    form.value.email &&
    form.value.password &&
    form.value.password_confirmation &&
    form.value.role &&
    form.value.password === form.value.password_confirmation &&
    form.value.password.length >= 6
  )
})

// Auto-redirect if already logged in
watch(isAuthenticated, (authenticated) => {
  if (authenticated) {
    router.push('/tickets')
  }
})

// Register Handler
const handleRegister = async () => {
  if (!isFormValid.value) return

  loading.value = true
  errorMessage.value = ''

  try {
    const result = await register(form.value)

    if (result.success) {
      if (result.user.role === 'support') {
        router.push('/dashboard')
      } else {
        router.push('/tickets')
      }
    } else {
      errorMessage.value = result.error || 'Registration failed.'
    }
  } catch (error) {
    errorMessage.value = 'Something went wrong.'
  } finally {
    loading.value = false
  }
}

// Auth error watcher
watch(authError, (newError) => {
  if (newError) {
    errorMessage.value = newError
  }
})
</script>

<style scoped>
h1 {
  font-size: 2rem;
}
</style>


