<script setup>
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
  email: '',
  password: '',
  remember: false
});
function submit() {
  form.post(route('login'));
}
</script>

<template>
  <Head title="Login" />

  <div class="min-h-screen flex items-center justify-center bg-gradient-to-b from-green-900 to-green-700 text-green-50 selection:bg-green-600 selection:text-white">
    <div class="w-full max-w-md bg-green-100/20 shadow-md rounded-lg p-6 flex flex-col items-center">
      
      <!-- Logo -->
      <img src="/TENC-Logo.png" alt="Tabuko Energy Network Corp Logo" class="h-16 w-auto mb-4" />

      <!-- Heading -->
      <h1 class="text-2xl font-bold mb-6 text-green-100 text-center">Login</h1>

      <!-- Login Form -->
      <form @submit.prevent="submit" class="w-full space-y-4">
        <div>
          <label class="block text-sm font-medium text-green-100">Email</label>
          <input
            type="email"
            v-model="form.email"
            required
            placeholder="Enter your email"
            class="mt-1 block w-full border-green-300 rounded-md shadow-sm bg-green-50/10 text-green-50 placeholder-green-200 focus:ring-green-400 focus:border-green-400"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-green-100">Password</label>
          <input
            type="password"
            v-model="form.password"
            required
            placeholder="Enter your password"
            class="mt-1 block w-full border-green-300 rounded-md shadow-sm bg-green-50/10 text-green-50 placeholder-green-200 focus:ring-green-400 focus:border-green-400"
          />
        </div>

        <div class="flex items-center">
          <input type="checkbox" v-model="form.remember" id="remember" class="mr-2 accent-green-400" />
          <label for="remember" class="text-sm text-green-100">Remember me</label>
        </div>

        <button
          type="submit"
          class="w-full bg-green-400 text-green-900 py-2 px-4 rounded hover:bg-green-300 hover:text-green-900 transition"
        >
          Login
        </button>
      </form>
    </div>
  </div>
</template>
