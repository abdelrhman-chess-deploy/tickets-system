<template>
  <div class="min-h-screen bg-gray-50 flex items-center justify-center">
    <div class="text-center">
      <h1 class="text-4xl font-bold text-blue-600 mb-4">Welcome to Ticket System</h1>
      <p class="text-xl text-gray-600 mb-8">A modern ticket management system</p>
      
      <div class="space-x-4">
        <NuxtLink to="/login" class="btn-primary inline-block">Login</NuxtLink>
        <NuxtLink to="/register" class="btn-secondary inline-block">Register</NuxtLink>
        <NuxtLink to="/test" class="btn-outline inline-block">Test Page</NuxtLink>
      </div>
    </div>
  </div>
</template>

<script setup>
// Simple homepage
</script> 