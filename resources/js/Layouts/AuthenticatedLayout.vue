<script setup>
import { ref } from 'vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';

const showingNavigationDropdown = ref(false);

defineProps({
  dashboardRoute: {
    type: String,
    default: 'dashboard',
  },
});
</script>

<template>
  <div class="min-h-screen bg-gradient-to-b from-green-900 to-green-700 text-green-50 selection:bg-green-600 selection:text-white">

    <!-- Navigation -->
    <nav class="bg-green-800/90 border-b border-green-700">
      <div class="flex items-center h-16">
        <!-- Logo -->
        <div class="flex-shrink-0 pl-4">
          <Link :href="route(dashboardRoute)">
            <ApplicationLogo class="h-12 w-auto block" />
          </Link>
        </div>

        <!-- Centered content (links + user menu) -->
        <div class="flex-1">
          <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
              <!-- Left nav links -->
              <div class="flex items-center">
                <div class="hidden space-x-8 sm:flex">
                  <!-- Always visible -->
                  <NavLink :href="route(dashboardRoute)" :active="$page.url === route(dashboardRoute)">
                    Dashboard
                  </NavLink>

                  <!-- Admin-only links -->
                  <template v-if="$page.props.auth?.user?.role === 'admin'">
                    <NavLink :href="route('clients.index')" :active="$page.url.startsWith('/clients')">
                      Clients / Appointments
                    </NavLink>
                    <NavLink :href="route('users.index')" :active="$page.url.startsWith('/users')">
                      Manage Users
                    </NavLink>
                    <NavLink :href="route('reports.index')" :active="$page.url.startsWith('/reports')">
                      Reports
                    </NavLink>
                    <NavLink :href="route('stock.index')" :active="$page.url.startsWith('/stock')">
                      Stock Control
                    </NavLink>
                    <NavLink :href="route('gantt.index')" :active="$page.url.startsWith('/gantt')">
                      Projects Gantt
                    </NavLink>
                    <NavLink :href="route('settings.index')" :active="$page.url.startsWith('/settings')">
                      Settings
                    </NavLink>
                  </template>

                  <!-- Client-only links -->
                  <template v-if="$page.props.auth?.user?.role === 'client'">
                    <NavLink :href="route('client.tasks')" :active="$page.url.startsWith('/tasks')">
                      My Tasks
                    </NavLink>
                    <NavLink :href="route('client.tickets')" :active="$page.url.startsWith('/tickets')">
                      Support Tickets
                    </NavLink>
                    <NavLink :href="route('client.schedule')" :active="$page.url.startsWith('/schedule')">
                      Scheduling
                    </NavLink>
                  </template>
                </div>
              </div>

              <!-- Right: user dropdown -->
              <div class="hidden sm:flex sm:items-center sm:ms-6">
                <Dropdown align="right" width="48">
                  <template #trigger>
                    <span class="inline-flex rounded-md">
                      <button
                        class="inline-flex items-center rounded-md bg-green-700 px-3 py-2 text-sm font-medium hover:bg-green-600 transition"
                      >
                        {{ $page.props.auth?.user?.name ?? 'Guest' }}
                        <svg
                          class="ml-2 h-4 w-4"
                          xmlns="http://www.w3.org/2000/svg"
                          viewBox="0 0 20 20"
                          fill="currentColor"
                        >
                          <path
                            fill-rule="evenodd"
                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                            clip-rule="evenodd"
                          />
                        </svg>
                      </button>
                    </span>
                  </template>

                  <template #content>
                    <DropdownLink :href="route('profile.edit')">Profile</DropdownLink>
                    <DropdownLink :href="route('logout')" method="post" as="button">Log Out</DropdownLink>
                  </template>
                </Dropdown>
              </div>

              <!-- Hamburger (mobile) -->
              <div class="-me-2 flex items-center sm:hidden">
                <button
                  @click="showingNavigationDropdown = !showingNavigationDropdown"
                  class="inline-flex items-center justify-center p-2 rounded-md text-green-200 hover:bg-green-700 hover:text-white transition focus:outline-none"
                >
                  <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path
                      :class="{ hidden: showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M4 6h16M4 12h16M4 18h16"
                    />
                    <path
                      :class="{ hidden: !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M6 18L18 6M6 6l12 12"
                    />
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Responsive Nav -->
      <div :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }" class="sm:hidden bg-green-800/90">
        <div class="px-4 py-3 border-b border-green-700 flex items-center">
          <Link :href="route(dashboardRoute)">
            <ApplicationLogo class="h-10 w-auto block" />
          </Link>
          <div class="ms-3 text-base font-medium text-green-100">{{ $page.props.auth?.user?.name ?? 'Guest' }}</div>
        </div>

        <div class="space-y-1 pb-3 pt-2">
          <!-- Always visible -->
          <ResponsiveNavLink :href="route(dashboardRoute)" :active="$page.url === route(dashboardRoute)">
            Dashboard
          </ResponsiveNavLink>

          <!-- Admin-only links -->
          <template v-if="$page.props.auth?.user?.role === 'admin'">
            <ResponsiveNavLink :href="route('clients.index')" :active="$page.url.startsWith('/clients')">
              Clients / Appointments
            </ResponsiveNavLink>
            <ResponsiveNavLink :href="route('users.index')" :active="$page.url.startsWith('/users')">
              Manage Users
            </ResponsiveNavLink>
            <ResponsiveNavLink :href="route('reports.index')" :active="$page.url.startsWith('/reports')">
              Reports
            </ResponsiveNavLink>
            <ResponsiveNavLink :href="route('stock.index')" :active="$page.url.startsWith('/stock')">
              Stock Control
            </ResponsiveNavLink>
            <ResponsiveNavLink :href="route('gantt.index')" :active="$page.url.startsWith('/gantt')">
              Projects Gantt
            </ResponsiveNavLink>
            <ResponsiveNavLink :href="route('settings.index')" :active="$page.url.startsWith('/settings')">
              Settings
            </ResponsiveNavLink>
          </template>

          <!-- Client-only links -->
          <template v-if="$page.props.auth?.user?.role === 'client'">
            <ResponsiveNavLink :href="route('client.tasks')" :active="$page.url.startsWith('/tasks')">
              My Tasks
            </ResponsiveNavLink>
            <ResponsiveNavLink :href="route('client.tickets')" :active="$page.url.startsWith('/tickets')">
              Support Tickets
            </ResponsiveNavLink>
            <ResponsiveNavLink :href="route('client.schedule')" :active="$page.url.startsWith('/schedule')">
              Scheduling
            </ResponsiveNavLink>
          </template>
        </div>

        <div class="border-t border-green-700 pb-1 pt-4 px-4">
          <div class="text-base font-medium">{{ $page.props.auth?.user?.name ?? 'Guest' }}</div>
          <div class="text-sm font-medium text-green-200">{{ $page.props.auth?.user?.email ?? '' }}</div>
          <div class="mt-3 space-y-1">
            <ResponsiveNavLink :href="route('profile.edit')">Profile</ResponsiveNavLink>
            <ResponsiveNavLink :href="route('logout')" method="post" as="button">Log Out</ResponsiveNavLink>
          </div>
        </div>
      </div>
    </nav>

    <!-- Page Header -->
    <header class="shadow bg-green-800/90" v-if="$slots.header">
      <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <slot name="header" />
      </div>
    </header>

    <!-- Page Content -->
    <main class="p-6"><slot /></main>
  </div>
</template>
