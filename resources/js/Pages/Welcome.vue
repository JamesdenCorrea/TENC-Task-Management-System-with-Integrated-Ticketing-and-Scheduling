<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';

defineProps({
    canLogin: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});

function handleImageError() {
    document.getElementById('screenshot-container')?.classList.add('!hidden');
    document.getElementById('docs-card')?.classList.add('!row-span-1');
    document.getElementById('docs-card-content')?.classList.add('!flex-row');
    document.getElementById('background')?.classList.add('!hidden');
}

// 🔹 Track scroll visibility
const isAboutVisible = ref(false);

function handleScroll() {
  const aboutSection = document.getElementById('about-us');
  if (!aboutSection) return;

  const rect = aboutSection.getBoundingClientRect();
  isAboutVisible.value = rect.top <= window.innerHeight / 2;
}

onMounted(() => {
  window.addEventListener('scroll', handleScroll);
});
onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll);
});
</script>

<template>
    <Head title="Welcome" />
    <div class="bg-gradient-to-b from-green-900 to-green-700 text-green-50 selection:bg-green-600 selection:text-white">
        <div class="relative flex min-h-screen flex-col items-center justify-center">
            <div class="relative w-full max-w-2xl px-6 lg:max-w-7xl">
                
                <!-- Header -->
                <header class="grid grid-cols-2 items-center gap-2 py-10 lg:grid-cols-3">
                    <div class="flex lg:col-start-2 lg:justify-center">
                        <h1 class="text-3xl font-bold text-green-200">
                            Tabuko Energy Network Corp
                        </h1>
                    </div>

                    <nav v-if="canLogin" class="flex flex-1 justify-end space-x-4">
                        <a
                            href="#about-us"
                            class="rounded-md px-3 py-2 text-green-200 ring-1 ring-transparent transition hover:text-green-100 focus:outline-none focus-visible:ring-green-200"
                        >
                            About Us
                        </a>

                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('dashboard')"
                            class="rounded-md px-3 py-2 text-green-200 ring-1 ring-transparent transition hover:text-green-100 focus:outline-none focus-visible:ring-green-200"
                        >
                            Dashboard
                        </Link>

                        <template v-else>
                            <Link
                                :href="route('login')"
                                class="rounded-md px-3 py-2 text-green-200 ring-1 ring-transparent transition hover:text-green-100 focus:outline-none focus-visible:ring-green-200"
                            >
                                Log in
                            </Link>
                        </template>
                    </nav>
                </header>

                <!-- Main content -->
                <main class="mt-6">
                    <div class="grid gap-6 lg:grid-cols-2 lg:gap-8">
                        <!-- Company Info Card -->
                        <div class="flex flex-col items-start gap-6 overflow-hidden rounded-lg bg-green-100/20 p-6 shadow-md ring-1 ring-green-200 transition duration-300 hover:ring-green-300">
                            <div class="flex items-center gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-green-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-6 w-6 text-green-900">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m2 4a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/>
                                    </svg>
                                </div>
                                <h2 class="text-xl font-semibold text-green-100">
                                    About Tabuko Energy Network Corp
                                </h2>
                            </div>
                            <p class="mt-2 text-sm/relaxed text-green-50">
                                Welcome to Tabuko Energy Network Corp! Our portal allows clients and admins to access dashboards, manage accounts, and view energy resources in real-time. Secure, fast, and reliable.
                            </p>
                        </div>

                        <!-- Resources Card -->
                        <a
                            href="#"
                            class="flex items-start gap-4 rounded-lg bg-green-100/20 p-6 shadow-md ring-1 ring-green-200 transition duration-300 hover:ring-green-300"
                        >
                            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-green-200">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-6 w-6 text-green-900">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17l4 4 4-4m0-10l-4-4-4 4"/>
                                </svg>
                            </div>
                            <div class="pt-1">
                                <h2 class="text-xl font-semibold text-green-100">
                                    Client Resources
                                </h2>
                                <p class="mt-2 text-sm/relaxed text-green-50">
                                    Access documentation, reports, and tools tailored for our clients to manage their energy accounts and view analytics.
                                </p>
                            </div>
                        </a>
                    </div>
                </main>

                <!-- About Us Section -->
                <section id="about-us"
                    class="relative py-20 transition-colors duration-700"
                    :class="isAboutVisible ? 'bg-cover bg-center' : 'bg-green-800'"
                    :style="isAboutVisible ? 'background-image: url(/TabukoEnergy.jpg)' : ''"
                >
                    <div class="absolute inset-0 bg-green-900/70"></div>
                    <div class="relative z-10 max-w-6xl mx-auto px-6 text-center text-green-50">
                        <h2 class="text-3xl font-bold mb-6">About Us</h2>
                        <p class="mb-10 text-lg">
                            We provide reliable energy solutions with 7 specialized services:
                        </p>
                        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                            <div v-for="(service, index) in [
                                'Power Distribution',
                                'Energy Auditing',
                                'Renewable Integration',
                                'Smart Metering',
                                'Maintenance & Support',
                                'Energy Analytics',
                                'Consulting Services'
                            ]" :key="index"
                                class="rounded-xl bg-green-100/20 p-6 shadow-md ring-1 ring-green-200 hover:bg-green-200/30 transition"
                            >
                                <h3 class="text-xl font-semibold text-green-100 mb-2">{{ service }}</h3>
                                <p class="text-sm text-green-50">
                                    Professional service in {{ service.toLowerCase() }} to support sustainable energy solutions.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Footer -->
                <footer class="py-16 text-center text-sm text-green-200">
                    Tabuko Energy Network Corp
                </footer>
            </div>
        </div>
    </div>
</template>
