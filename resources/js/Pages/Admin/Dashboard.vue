<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

const tasks = ref([
  { id: 1, title: 'Check Energy Reports', status: 'Pending' },
  { id: 2, title: 'Review Client Tickets', status: 'In Progress' },
  { id: 3, title: 'Schedule Maintenance', status: 'Completed' },
]);

const tickets = ref([
  { id: 101, subject: 'Billing Issue', priority: 'High', status: 'Open' },
  { id: 102, subject: 'System Access Request', priority: 'Medium', status: 'In Progress' },
]);

const schedules = ref([
  { id: 201, event: 'Team Meeting', date: '2025-09-10', time: '10:00 AM' },
  { id: 202, event: 'Server Maintenance', date: '2025-09-12', time: '2:00 PM' },
]);
</script>

<template>
  <Head title="Admin Dashboard" />

  <AuthenticatedLayout dashboardRoute="admin.dashboard">
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-green-100">
        Admin Dashboard
      </h2>
    </template>

    <div class="py-6 px-4 sm:px-6 lg:px-8 bg-gradient-to-b from-green-900 to-green-700 min-h-screen text-green-50 selection:bg-green-600 selection:text-white">
      <div class="max-w-7xl mx-auto space-y-6">

        <!-- Welcome Card -->
        <div class="bg-green-800/70 p-6 rounded-lg shadow-md flex flex-col sm:flex-row items-center justify-between gap-4">
          <div>
            <h3 class="text-2xl font-bold">Welcome, System Admin!</h3>
            <p class="mt-2 text-green-200">Manage users, view reports, and configure the system efficiently.</p>
          </div>
          <div class="text-green-200 text-4xl">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-12 h-12 sm:w-16 sm:h-16">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
          </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          <!-- Tasks Card -->
          <div class="bg-green-800/60 p-6 rounded-lg shadow-md hover:bg-green-800 transition">
            <div class="flex items-center justify-between mb-4">
              <h4 class="text-lg font-semibold">Tasks</h4>
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4" />
              </svg>
            </div>
            <ul class="space-y-2 text-green-100 text-sm">
              <li v-for="task in tasks" :key="task.id" class="flex justify-between">
                <span>{{ task.title }}</span>
                <span class="px-2 py-0.5 rounded text-xs font-medium" :class="{
                  'bg-yellow-500 text-black': task.status === 'Pending',
                  'bg-blue-500 text-white': task.status === 'In Progress',
                  'bg-green-500 text-white': task.status === 'Completed'
                }">{{ task.status }}</span>
              </li>
            </ul>
          </div>

          <!-- Tickets Card -->
          <div class="bg-green-800/60 p-6 rounded-lg shadow-md hover:bg-green-800 transition">
            <div class="flex items-center justify-between mb-4">
              <h4 class="text-lg font-semibold">Tickets</h4>
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18" />
              </svg>
            </div>
            <ul class="space-y-2 text-green-100 text-sm">
              <li v-for="ticket in tickets" :key="ticket.id" class="flex justify-between">
                <span>{{ ticket.subject }}</span>
                <span class="px-2 py-0.5 rounded text-xs font-medium" :class="{
                  'bg-red-500 text-white': ticket.priority === 'High',
                  'bg-yellow-500 text-black': ticket.priority === 'Medium',
                  'bg-green-500 text-white': ticket.priority === 'Low'
                }">{{ ticket.status }}</span>
              </li>
            </ul>
          </div>

          <!-- Schedule Card -->
          <div class="bg-green-800/60 p-6 rounded-lg shadow-md hover:bg-green-800 transition">
            <div class="flex items-center justify-between mb-4">
              <h4 class="text-lg font-semibold">Schedules</h4>
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
            <ul class="space-y-2 text-green-100 text-sm">
              <li v-for="schedule in schedules" :key="schedule.id" class="flex justify-between">
                <span>{{ schedule.event }}</span>
                <span>{{ schedule.date }} {{ schedule.time }}</span>
              </li>
            </ul>
          </div>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>
