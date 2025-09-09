<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';

const showingNavigationDropdown = ref(false);
</script>

<template>
  <div class="min-h-screen bg-gradient-to-b from-green-900 to-green-700 text-green-50 flex flex-col selection:bg-green-600 selection:text-white">

    <!-- Header -->
    <header class="bg-green-800/90 text-green-50 p-4 shadow-md flex justify-between items-center flex-wrap sm:flex-nowrap">
      <!-- Brand / Title -->
      <div>
        <h1 class="text-2xl font-bold">Admin Dashboard</h1>
        <p class="text-sm text-green-200 mt-1">Welcome, {{ $page.props.auth.user.name }}</p>
      </div>

      <!-- User Dropdown -->
      <Dropdown align="right" width="48">
        <template #trigger>
          <button class="inline-flex items-center px-3 py-2 rounded-md bg-green-700 hover:bg-green-600 transition">
            {{ $page.props.auth.user.name }}
            <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M19 9l-7 7-7-7" />
            </svg>
          </button>
        </template>

        <template #content>
          <DropdownLink :href="route('profile.edit')">Profile</DropdownLink>
          <DropdownLink :href="route('logout')" method="post" as="button">Log Out</DropdownLink>
        </template>
      </Dropdown>
    </header>

    <!-- Page Navigation (Optional Sidebar or Top Links) -->
    <nav class="bg-green-800/80 p-3 flex flex-wrap gap-2 shadow-inner">
      <Link href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded hover:bg-green-700 transition text-green-100">Dashboard</Link>
      <Link href="#" class="px-3 py-2 rounded hover:bg-green-700 transition text-green-100">Tasks</Link>
      <Link href="#" class="px-3 py-2 rounded hover:bg-green-700 transition text-green-100">Tickets</Link>
      <Link href="#" class="px-3 py-2 rounded hover:bg-green-700 transition text-green-100">Schedules</Link>
      <Link href="#" class="px-3 py-2 rounded hover:bg-green-700 transition text-green-100">Reports</Link>
    </nav>

    <!-- Page Content -->
    <main class="flex-1 p-6">
      <slot />
    </main>
  </div>
</template>
