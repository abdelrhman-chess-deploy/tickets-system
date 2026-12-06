<template>
  <div class="min-h-screen overflow-x-hidden bg-slate-50 text-slate-900">
    <div class="mx-auto grid min-h-screen max-w-6xl items-center gap-10 px-4 py-10 lg:grid-cols-2 lg:gap-16">
      <div class="hidden lg:block">
        <NuxtLink to="/" class="inline-flex items-center gap-2">
          <span class="grid h-10 w-10 place-items-center rounded-xl bg-indigo-600 text-lg text-white"><i class="bi bi-life-preserver"></i></span>
          <span class="text-sm font-bold">نظام التذاكر</span>
        </NuxtLink>
        <h1 class="mt-8 text-4xl font-extrabold leading-snug">
          أهلاً بعودتك،<br />
          <span class="text-indigo-600">تابع تذاكرك من هنا</span>
        </h1>
        <p class="mt-4 max-w-md text-slate-600">
          سجّل الدخول لمتابعة التذاكر والردود، أو استخدم حسابًا تجريبيًا من الصندوق المجاور للتجربة فورًا.
        </p>
        <ul class="mt-8 space-y-3 text-sm text-slate-600">
          <li class="flex items-center gap-2"><i class="bi bi-check2-circle text-emerald-600"></i> كل تذاكرك وردودك في مكان واحد</li>
          <li class="flex items-center gap-2"><i class="bi bi-check2-circle text-emerald-600"></i> بيانات تجريبية جاهزة بدون تسجيل</li>
          <li class="flex items-center gap-2"><i class="bi bi-check2-circle text-emerald-600"></i> يعمل على الموبايل والكمبيوتر</li>
        </ul>
      </div>

      <div class="mx-auto w-full max-w-md">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/60 sm:p-8">
          <div class="text-center lg:text-start">
            <h2 class="text-2xl font-bold">تسجيل الدخول</h2>
            <p class="mt-1 text-sm text-slate-500">
              ليس لديك حساب؟
              <NuxtLink to="/register" class="font-semibold text-indigo-600 hover:underline">أنشئ حسابًا جديدًا</NuxtLink>
            </p>
          </div>

          <div v-if="errorMessage" class="mt-5 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700" role="alert">
            {{ errorMessage }}
          </div>

          <form class="mt-6 space-y-4" @submit.prevent="handleLogin">
            <div>
              <label for="email" class="mb-1 block text-sm font-semibold text-slate-700">البريد الإلكتروني</label>
              <input
                id="email"
                v-model="form.email"
                type="email"
                required
                placeholder="name@example.com"
                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
              />
            </div>

            <div>
              <label for="password" class="mb-1 block text-sm font-semibold text-slate-700">كلمة المرور</label>
              <div class="relative">
                <input
                  id="password"
                  v-model="form.password"
                  :type="showPassword ? 'text' : 'password'"
                  required
                  placeholder="••••••••"
                  class="w-full rounded-xl border border-slate-300 px-4 py-3 pe-20 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                />
                <button type="button" class="absolute inset-y-0 end-2 my-auto rounded-lg px-3 py-1 text-xs font-semibold text-slate-500 hover:bg-slate-100" @click="showPassword = !showPassword">
                  {{ showPassword ? 'إخفاء' : 'إظهار' }}
                </button>
              </div>
            </div>

            <button type="submit" :disabled="loading" class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 disabled:opacity-60">
              <span v-if="loading" class="h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white"></span>
              {{ loading ? 'جارٍ الدخول...' : 'دخول' }}
            </button>
          </form>

          <div class="mt-6 rounded-2xl border border-dashed border-indigo-200 bg-indigo-50/50 p-4">
            <p class="text-xs font-bold uppercase tracking-wide text-indigo-700">حسابات تجريبية</p>
            <p class="mt-1 text-xs text-slate-600">بيانات تجريبية فقط. اضغط على الحساب لتعبئة الحقول.</p>
            <div class="mt-3 space-y-2">
              <button v-for="a in demos" :key="a.email" type="button" class="flex w-full items-center gap-3 rounded-xl border border-slate-200 bg-white px-3 py-2 text-start transition hover:border-indigo-300" @click="fillDemo(a)">
                <span class="grid h-8 w-8 place-items-center rounded-lg bg-indigo-600 text-white"><i :class="a.icon"></i></span>
                <span class="min-w-0">
                  <span class="block text-xs font-bold text-slate-800">{{ a.role }}</span>
                  <span class="block truncate text-[11px] text-slate-500">{{ a.email }}</span>
                </span>
                <span class="ms-auto rounded-md bg-slate-900 px-2 py-1 font-mono text-[11px] text-white">{{ a.password }}</span>
              </button>
            </div>
          </div>

          <p class="mt-6 text-center text-xs text-slate-400">
            <NuxtLink to="/" class="hover:text-indigo-600">العودة للصفحة الرئيسية</NuxtLink>
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuth } from '~/composables/useAuth'

const router = useRouter()
const route = useRoute()
const { login, error: authError } = useAuth()

const form = ref({ email: '', password: '' })
const showPassword = ref(false)
const loading = ref(false)
const errorMessage = ref('')

const demos = [
  { role: 'حساب عميل', email: 'demo@tickets.local', password: 'demo1234', icon: 'bi bi-person' },
  { role: 'حساب دعم فني', email: 'support@tickets.local', password: 'demo1234', icon: 'bi bi-headset' }
]

const fillDemo = (a) => {
  form.value.email = a.email
  form.value.password = a.password
  errorMessage.value = ''
}

if (route.query.email) form.value.email = String(route.query.email)
if (route.query.password) form.value.password = String(route.query.password)

const handleLogin = async () => {
  loading.value = true
  errorMessage.value = ''
  try {
    const result = await login(form.value)
    if (result.success) {
      router.push('/tickets')
    } else {
      errorMessage.value = result.error || 'تعذّر تسجيل الدخول'
    }
  } catch {
    errorMessage.value = 'حدث خطأ أثناء تسجيل الدخول'
  } finally {
    loading.value = false
  }
}

watch(authError, (newError) => {
  if (newError) errorMessage.value = newError
})
</script>
