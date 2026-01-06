<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ClockIcon, SparklesIcon, CalendarDaysIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    package: Object,
});

// Helper to format IDR currency
const formatCurrency = (value) => new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0
}).format(value);

// Simple logic for a dynamic image (reusing the helper from Dashboard)
const getPackageImage = (name) => {
    const n = name.toLowerCase();
    if (n.includes('menari')) return 'https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?auto=format&fit=crop&w=800&q=80';
    if (n.includes('fashion')) return 'https://images.unsplash.com/photo-1520024146169-3240400354ae?auto=format&fit=crop&w=800&q=80';
    if (n.includes('podcast')) return 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?auto=format&fit=crop&w=800&q=80';
    return 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=800&q=80';
};
</script>

<template>

    <Head :title="package.name" />

    <AuthenticatedLayout>
        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-3">

                        <div class="lg:col-span-1">
                            <img :src="getPackageImage(package.name)" :alt="package.name"
                                class="w-full h-80 object-cover" />
                        </div>

                        <div class="p-8 lg:col-span-2">
                            <h1 class="text-4xl font-extrabold text-gray-900 mb-2">{{ package.name }}</h1>
                            <p class="text-lg text-gray-500 mb-6">{{ package.description }}</p>

                            <hr class="my-6">

                            <div class="grid grid-cols-2 gap-6 mb-8">

                                <div class="p-4 bg-indigo-50 rounded-lg flex items-center gap-4">
                                    <SparklesIcon class="w-8 h-8 text-indigo-600" />
                                    <div>
                                        <p class="text-sm font-medium text-indigo-700">Harga Per Jam</p>
                                        <p class="text-2xl font-bold text-indigo-900">{{
                                            formatCurrency(package.rental_per_hour) }}</p>
                                    </div>
                                </div>

                                <div class="p-4 bg-yellow-50 rounded-lg flex items-center gap-4">
                                    <ClockIcon class="w-8 h-8 text-yellow-600" />
                                    <div>
                                        <p class="text-sm font-medium text-yellow-700">Waktu Minimal Sewa</p>
                                        <p class="text-2xl font-bold text-yellow-900">1 Jam</p>
                                    </div>
                                </div>
                            </div>

                            <h3 class="text-xl font-semibold text-gray-800 mb-3">Fasilitas Termasuk:</h3>

                            <ul class="space-y-2 text-gray-700 list-inside">
                                <li v-for="facility in package.facilities" :key="facility"
                                    class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    {{ facility }}
                                </li>
                            </ul>

                            <div class="mt-8">
                                <Link :href="route('bookings.create')"
                                    class="inline-flex items-center gap-2 px-6 py-3 text-base font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition">
                                <CalendarDaysIcon class="w-5 h-5" />
                                Pesan Sekarang
                                </Link>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
