<!-- pages/TicketsPage.vue -->
<template>
  <div class="container py-4">
    <div class="d-flex justify-content-between flex-wrap gap-3 mb-4">
     <TicketStatsCard count="178" label="New Ticket" type="new" />
<TicketStatsCard count="178" label="Opened Ticket" type="open" />
<TicketStatsCard count="178" label="Pending Ticket" type="pending" />
<TicketStatsCard count="178" label="Closed Ticket" type="closed" />

    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="fw-bold">All Tickets</h5>
      <button class="btn btn-primary">+ Add new Ticket</button>
    </div>

    <TicketTable :tickets="tickets" :userType="userType" />
    <!-- Debug info -->
    <div v-if="user" class="mt-2 text-muted small">
      Debug: User role is "{{ user.role }}", userType is "{{ userType }}"
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { useAuth } from '~/composables/useAuth'
import TicketStatsCard from '@/components/TicketStatsCard.vue';
import TicketTable from '@/components/TicketTable.vue';

const { user, initAuth } = useAuth()
const tickets = ref([])
const userType = ref('client') // default value
const fetchTickets = async () => {
  try {
    const response = await fetch('https://tickets-api-eb7o.onrender.com/api/tickets', {
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'Authorization': `Bearer ${localStorage.getItem('auth_token')}`,
      },
    });

    if (!response.ok) throw new Error('Network response was not ok');

    const resData = await response.json();
    tickets.value = resData.data || [];
    console.log(tickets.value);

  } catch (error) {
    console.error('Error fetching tickets:', error);
  }
};

// Watch for user changes
watch(user, (newUser) => {
  userType.value = newUser?.role || 'client'
}, { immediate: true })

onMounted(async () => {
  await initAuth()
  await fetchTickets()
})




</script>
