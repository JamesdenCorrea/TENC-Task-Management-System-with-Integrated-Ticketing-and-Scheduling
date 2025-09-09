<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
  <Head title="Client Dashboard" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-green-50">
        Client Dashboard
      </h2>
    </template>

    <div class="py-12 bg-gradient-to-b from-green-900 to-green-700 min-h-screen text-green-50">
      <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <!-- Welcome Card -->
        <div class="overflow-hidden rounded-lg bg-green-800/80 p-6 shadow-md mb-8">
          <p class="text-lg font-semibold">Welcome, {{ $page.props.auth.user.name }}!</p>
          <p>Your role is: <span class="font-bold">{{ $page.props.auth.user.role }}</span>.</p>
          <p class="mt-2 text-green-200">This is your client dashboard. You can view your information, account details, and track tasks or tickets here.</p>
        </div>

        <!-- Dashboard Cards -->
        <div class="grid gap-6 lg:grid-cols-3">
          <!-- Tasks Card -->
          <div class="flex flex-col gap-4 bg-green-800/80 p-6 rounded-lg shadow-md hover:bg-green-700/90 transition">
            <div class="flex items-center gap-4">
              <div class="h-12 w-12 flex items-center justify-center rounded-full bg-green-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-6 w-6 text-green-50">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m2 4a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/>
                </svg>
              </div>
              <h2 class="text-lg font-semibold text-green-50">Your Tasks</h2>
            </div>
            <p class="text-green-200 text-sm">View and manage your assigned tasks, deadlines, and progress. Stay on top of your work efficiently.</p>
          </div>

          <!-- Tickets Card -->
          <div class="flex flex-col gap-4 bg-green-800/80 p-6 rounded-lg shadow-md hover:bg-green-700/90 transition">
            <div class="flex items-center gap-4">
              <div class="h-12 w-12 flex items-center justify-center rounded-full bg-green-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-6 w-6 text-green-50">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l2 2 4-4m2 4a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/>
                </svg>
              </div>
              <h2 class="text-lg font-semibold text-green-50">Support Tickets</h2>
            </div>
            <p class="text-green-200 text-sm">Submit and track support tickets related to your energy accounts. Receive updates in real-time.</p>
          </div>

          <!-- Scheduling Card -->
          <div class="flex flex-col gap-4 bg-green-800/80 p-6 rounded-lg shadow-md hover:bg-green-700/90 transition">
            <div class="flex items-center gap-4">
              <div class="h-12 w-12 flex items-center justify-center rounded-full bg-green-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-6 w-6 text-green-50">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7H3v12a2 2 0 002 2z"/>
                </svg>
              </div>
              <h2 class="text-lg font-semibold text-green-50">Scheduling</h2>
            </div>
            <p class="text-green-200 text-sm">View upcoming appointments, energy inspections, or meetings scheduled with Tabuko Energy Network Corp.</p>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
