<template>
  <div class="min-vh-100 d-flex align-items-center justify-content-center bg-light">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7 col-sm-9">
          <!-- Header -->
          <div class="text-center mb-4">
            <h1 class="h3 fw-bold text-dark mb-2">Welcome</h1>
            <h2 class="h5 text-muted mb-3">Log in to your account</h2>
            <p class="text-muted">
              Don't have an account?
              <NuxtLink to="/register" class="text-primary fw-semibold">
                Register now
              </NuxtLink>
            </p>
          </div>

          <!-- Login Form -->
          <div class="card border">
            <div class="card-body p-4">
              <form @submit.prevent="handleLogin">
        
                <div v-if="errorMessage" class="alert alert-danger" role="alert">
                  {{ errorMessage }}
                </div>

           
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input
                    id="email"
                    v-model="form.email"
                    type="email"
                    class="form-control"
                    placeholder="Enter your email"
                    required
                  />
                </div>

                <!-- Password Field -->
                <div class="mb-4">
                  <label for="password" class="form-label">Password</label>
                  <input
                    id="password"
                    v-model="form.password"
                    :type="showPassword ? 'text' : 'password'"
                    class="form-control"
                    placeholder="Enter your password"
                    required
                  />
                  <div class="form-check mt-2">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="showPassword"
                      v-model="showPassword"
                    />
                    <label class="form-check-label" for="showPassword">
                      Show password
                    </label>
                  </div>
                </div>

                <!-- Submit Button -->
                <div class="d-grid">
                  <button type="submit" :disabled="loading" class="btn btn-primary">
                    <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
                    <span>{{ loading ? 'Logging in...' : 'Login' }}</span>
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
import { ref, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from '~/composables/useAuth'

const router = useRouter()
const { login, loading: authLoading, error: authError } = useAuth()

const form = ref({
  email: '',
  password: ''
})

const showPassword = ref(false)
const loading = ref(false)
const errorMessage = ref('')

const handleLogin = async () => {
  loading.value = true
  errorMessage.value = ''

  try {
    const result = await login(form.value)

    if (result.success) {
      if (result.user.role === 'support') {
        router.push('/tickets')
      } else {
        router.push('/tickets')
      }
    } else {
      errorMessage.value = result.error || 'Login failed'
    }
  } catch {
    errorMessage.value = 'An error occurred during login'
  } finally {
    loading.value = false
  }
}

watch(authError, (newError) => {
  if (newError) {
    errorMessage.value = newError
  }
})
</script>

<style scoped>
.card {
  border-radius: 0.5rem;
}
</style>




