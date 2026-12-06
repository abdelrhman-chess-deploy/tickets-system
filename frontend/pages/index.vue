<template>
  <div class="min-h-screen overflow-x-hidden bg-slate-50 text-slate-900">
    <header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/85 backdrop-blur">
      <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-3">
        <div class="flex items-center gap-2">
          <span class="grid h-10 w-10 place-items-center rounded-xl bg-indigo-600 text-lg text-white shadow-sm">
            <i class="bi bi-life-preserver"></i>
          </span>
          <div class="leading-tight">
            <p class="text-sm font-bold">نظام التذاكر</p>
            <p class="text-xs text-slate-500">دعم فني ومشاريع</p>
          </div>
        </div>
        <nav class="hidden items-center gap-7 text-sm font-medium text-slate-600 md:flex">
          <a href="#features" class="hover:text-indigo-600">المميزات</a>
          <a href="#how" class="hover:text-indigo-600">كيف يعمل</a>
          <a href="#demo" class="hover:text-indigo-600">حسابات تجريبية</a>
        </nav>
        <div class="flex items-center gap-2">
          <NuxtLink to="/login" class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
            تسجيل الدخول
          </NuxtLink>
          <NuxtLink to="/register" class="hidden rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-slate-400 sm:block">
            حساب جديد
          </NuxtLink>
        </div>
      </div>
    </header>

    <section class="relative overflow-hidden">
      <div class="pointer-events-none absolute -top-24 start-1/2 h-72 w-[42rem] -translate-x-1/2 rounded-full bg-indigo-200/50 blur-3xl"></div>
      <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-14 md:grid-cols-2 md:py-20">
        <div>
          <span class="inline-flex items-center gap-2 rounded-full border border-indigo-200 bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
            <i class="bi bi-stars"></i> نسخة تجريبية جاهزة للاستخدام
          </span>
          <h1 class="mt-5 text-3xl font-extrabold leading-snug md:text-5xl">
            تابع تذاكر الدعم<br class="hidden md:block" />
            <span class="text-indigo-600">من أول رسالة حتى الحل</span>
          </h1>
          <p class="mt-4 max-w-xl text-base leading-relaxed text-slate-600 md:text-lg">
            نظام واحد لاستقبال تذاكر العملاء، توزيعها على فريق الدعم، ومتابعة كل رد وتفاصيلها في لوحة واضحة.
          </p>
          <div class="mt-7 flex flex-wrap items-center gap-3">
            <NuxtLink to="/login" class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
              ابدأ الآن
            </NuxtLink>
            <a href="#demo" class="rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-400">
              جرّب حساب تجريبي
            </a>
          </div>
          <dl class="mt-8 grid max-w-md grid-cols-3 gap-4 text-center">
            <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm">
              <dt class="text-xs text-slate-500">تذاكر مفتوحة</dt>
              <dd class="text-lg font-bold text-slate-900">12</dd>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm">
              <dt class="text-xs text-slate-500">قيد المعالجة</dt>
              <dd class="text-lg font-bold text-slate-900">5</dd>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm">
              <dt class="text-xs text-slate-500">تم حلها</dt>
              <dd class="text-lg font-bold text-slate-900">38</dd>
            </div>
          </dl>
        </div>

        <div class="relative">
          <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-xl shadow-slate-200/60">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
              <p class="text-sm font-bold">أحدث التذاكر</p>
              <span class="rounded-full bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700">مباشر</span>
            </div>
            <ul class="mt-3 space-y-2">
              <li v-for="t in preview" :key="t.title" class="flex items-start gap-3 rounded-2xl border border-slate-100 bg-slate-50/70 p-3">
                <span class="mt-1 grid h-8 w-8 shrink-0 place-items-center rounded-lg text-sm text-white" :class="t.color">
                  <i :class="t.icon"></i>
                </span>
                <div class="min-w-0">
                  <p class="truncate text-sm font-semibold">{{ t.title }}</p>
                  <p class="text-xs text-slate-500">{{ t.meta }}</p>
                </div>
                <span class="ms-auto shrink-0 rounded-full px-2 py-1 text-[11px] font-semibold" :class="t.badge">{{ t.state }}</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section id="features" class="mx-auto max-w-6xl px-4 py-12">
      <h2 class="text-center text-2xl font-bold md:text-3xl">كل ما يحتاجه فريق الدعم</h2>
      <p class="mx-auto mt-2 max-w-2xl text-center text-slate-600">واجهة بسيطة للعميل، ولوحة كاملة لفريق الدعم.</p>
      <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <article v-for="f in features" :key="f.title" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
          <span class="grid h-11 w-11 place-items-center rounded-xl bg-indigo-50 text-lg text-indigo-600">
            <i :class="f.icon"></i>
          </span>
          <h3 class="mt-4 text-base font-bold">{{ f.title }}</h3>
          <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ f.text }}</p>
        </article>
      </div>
    </section>

    <section id="how" class="border-y border-slate-200 bg-white py-12">
      <div class="mx-auto max-w-6xl px-4">
        <h2 class="text-center text-2xl font-bold md:text-3xl">كيف يعمل</h2>
        <ol class="mt-8 grid gap-4 md:grid-cols-3">
          <li v-for="(s, i) in steps" :key="s.title" class="rounded-2xl bg-slate-50 p-5">
            <span class="grid h-9 w-9 place-items-center rounded-full bg-indigo-600 text-sm font-bold text-white">{{ i + 1 }}</span>
            <h3 class="mt-3 text-base font-bold">{{ s.title }}</h3>
            <p class="mt-1 text-sm text-slate-600">{{ s.text }}</p>
          </li>
        </ol>
      </div>
    </section>

    <section id="demo" class="mx-auto max-w-6xl px-4 py-14">
      <div class="rounded-3xl border border-indigo-100 bg-white p-6 shadow-sm md:p-10">
        <div class="grid gap-8 md:grid-cols-2 md:items-center">
          <div>
            <h2 class="text-2xl font-bold md:text-3xl">حسابات تجريبية جاهزة</h2>
            <p class="mt-3 text-slate-600">
              بيانات تجريبية فقط، بدون أي بيانات حقيقية. اضغط على أي حساب لتعبئة بيانات الدخول تلقائيًا.
            </p>
            <p class="mt-4 inline-flex items-center gap-2 rounded-xl bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-800">
              <i class="bi bi-info-circle"></i> الحسابات مخصصة للتجربة على هذا العرض فقط
            </p>
          </div>
          <ul class="space-y-3">
            <li v-for="a in demos" :key="a.email">
              <NuxtLink :to="{ path: '/login', query: { email: a.email, password: a.password } }"
                class="flex items-center gap-3 rounded-2xl border border-slate-200 p-4 transition hover:border-indigo-300 hover:bg-indigo-50/40">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-indigo-600 text-white"><i :class="a.icon"></i></span>
                <div class="min-w-0">
                  <p class="text-sm font-bold">{{ a.role }}</p>
                  <p class="truncate text-xs text-slate-500">{{ a.email }}</p>
                </div>
                <span class="ms-auto rounded-lg bg-slate-900 px-3 py-1 font-mono text-xs text-white">{{ a.password }}</span>
              </NuxtLink>
            </li>
          </ul>
        </div>
      </div>
    </section>

    <footer class="border-t border-slate-200 bg-white py-6">
      <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 text-sm text-slate-500 sm:flex-row">
        <p>نظام إدارة التذاكر · عرض تجريبي</p>
        <p class="flex items-center gap-3">
          <NuxtLink to="/login" class="hover:text-indigo-600">تسجيل الدخول</NuxtLink>
          <NuxtLink to="/register" class="hover:text-indigo-600">حساب جديد</NuxtLink>
        </p>
      </div>
    </footer>
  </div>
</template>

<script setup>
const preview = [
  { title: 'مشكلة في تسجيل الدخول', meta: 'عميل · قبل 5 دقائق', state: 'مفتوحة', color: 'bg-indigo-500', icon: 'bi bi-person', badge: 'bg-amber-50 text-amber-700' },
  { title: 'طلب استرجاع مبلغ', meta: 'عميل · قبل ساعة', state: 'قيد المعالجة', color: 'bg-sky-500', icon: 'bi bi-cash-coin', badge: 'bg-sky-50 text-sky-700' },
  { title: 'خطأ في تقرير المبيعات', meta: 'دعم · أمس', state: 'تم الحل', color: 'bg-emerald-500', icon: 'bi bi-check2-circle', badge: 'bg-emerald-50 text-emerald-700' }
]

const features = [
  { icon: 'bi bi-inboxes', title: 'كل التذاكر في مكان واحد', text: 'استقبال تذاكر العملاء وترتيبها حسب الحالة والأولوية بدون أي رسائل ضائعة.' },
  { icon: 'bi bi-people', title: 'أدوار للعميل والدعم', text: 'كل مستخدم يرى ما يخصه: العميل يتابع تذاكره، وفريق الدعم يدير كل التذاكر.' },
  { icon: 'bi bi-chat-dots', title: 'ردود ومتابعة', text: 'سجل كامل للردود على كل تذكرة، مع إمكانية الرد في أي وقت.' },
  { icon: 'bi bi-bar-chart', title: 'لوحة إحصائيات', text: 'أرقام سريعة عن التذاكر المفتوحة والمغلقة وحالة الفريق.' },
  { icon: 'bi bi-phone', title: 'يعمل على الموبايل', text: 'تصميم متجاوب يعمل بسلاسة على الهاتف والتابلت وسطح المكتب.' },
  { icon: 'bi bi-shield-check', title: 'دخول آمن', text: 'تسجيل دخول بالبريد وكلمة المرور مع جلسة محفوظة لكل مستخدم.' }
]

const steps = [
  { title: 'أنشئ تذكرة', text: 'اكتب المشكلة من حساب العميل وأرسلها في ثوانٍ.' },
  { title: 'يتابعها فريق الدعم', text: 'تظهر التذكرة للفريق مع الحالة والأولوية ويتم الرد عليها.' },
  { title: 'تابع حتى الحل', text: 'تحديث الحالة والردود يظهر للعميل فورًا في صفحة التذكرة.' }
]

const demos = [
  { role: 'حساب عميل', email: 'demo@tickets.local', password: 'demo1234', icon: 'bi bi-person' },
  { role: 'حساب دعم فني', email: 'support@tickets.local', password: 'demo1234', icon: 'bi bi-headset' }
]
</script>
