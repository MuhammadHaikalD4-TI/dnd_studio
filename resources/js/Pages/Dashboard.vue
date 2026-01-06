<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
// Import Icons
import {
    ChartBarIcon,
    CheckCircleIcon,
    BanknotesIcon,
    StarIcon,
    XMarkIcon,
    ExclamationCircleIcon
} from '@heroicons/vue/24/outline';

const props = defineProps({
    booking_stats: Object,
    packages: Array,
    latest_bookings: Array,
});

const page = usePage();
const user = page.props.auth.user;
const showFlashMessage = ref(true);

// Auto-hide flash message after 5 seconds
setTimeout(() => {
    showFlashMessage.value = false;
}, 5000);

const formatCurrency = (value) => new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0
}).format(value);

const formatDate = (dateString) => {
    const options = { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' };
    return new Date(dateString).toLocaleDateString('id-ID', options);
};

// Simple logic to give each studio a nice image based on its name
const getPackageImage = (name) => {
    const n = name.toLowerCase();
    if (n.includes('menari')) return 'https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?auto=format&fit=crop&w=150&q=80';
    if (n.includes('fashion')) return 'https://images.unsplash.com/photo-1520024146169-3240400354ae?auto=format&fit=crop&w=150&q=80';
    if (n.includes('podcast')) return 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?auto=format&fit=crop&w=150&q=80';
    if (n.includes('seminar')) return 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=150&q=80';
    return 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=150&q=80';
};
</script>

<template>

    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <div class="py-8">
            <div class="max-w-none mx-auto sm:px-6 lg:px-8">

                <!-- Flash Messages -->
                <div v-if="showFlashMessage && page.props.flash?.success"
                    class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4 flex items-start gap-3">
                    <CheckCircleIcon class="w-6 h-6 text-green-600 flex-shrink-0 mt-0.5" />
                    <div class="flex-1">
                        <h3 class="text-sm font-semibold text-green-800">Berhasil!</h3>
                        <p class="text-sm text-green-700 mt-1">{{ page.props.flash.success }}</p>
                    </div>
                    <button @click="showFlashMessage = false" class="text-green-600 hover:text-green-800">
                        <XMarkIcon class="w-5 h-5" />
                    </button>
                </div>

                <div v-if="showFlashMessage && page.props.flash?.error"
                    class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4 flex items-start gap-3">
                    <ExclamationCircleIcon class="w-6 h-6 text-red-600 flex-shrink-0 mt-0.5" />
                    <div class="flex-1">
                        <h3 class="text-sm font-semibold text-red-800">Terjadi Kesalahan!</h3>
                        <p class="text-sm text-red-700 mt-1">{{ page.props.flash.error }}</p>
                    </div>
                    <button @click="showFlashMessage = false" class="text-red-600 hover:text-red-800">
                        <XMarkIcon class="w-5 h-5" />
                    </button>
                </div>

                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900">Dashboard</h2>
                    <p class="text-gray-500">Selamat datang di DND Studio - tempat berlatih tari terbaik</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div
                        class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex flex-col justify-between h-36">
                        <div class="flex justify-between items-start">
                            <span class="text-sm font-semibold text-gray-600">Total Pemesanan</span>
                            <ChartBarIcon class="w-5 h-5 text-gray-400" />
                        </div>
                        <div class="text-3xl font-bold text-gray-900">{{ booking_stats.bookings_count }}</div>
                    </div>

                    <div
                        class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex flex-col justify-between h-36">
                        <div class="flex justify-between items-start">
                            <span class="text-sm font-semibold text-gray-600">Pemesanan Aktif</span>
                            <CheckCircleIcon class="w-5 h-5 text-gray-400" />
                        </div>
                        <div class="text-3xl font-bold text-gray-900">{{ booking_stats.active_bookings }}</div>
                    </div>

                    <div
                        class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex flex-col justify-between h-36">
                        <div class="flex justify-between items-start">
                            <span class="text-sm font-semibold text-gray-600">Total Pengeluaran</span>
                            <BanknotesIcon class="w-5 h-5 text-gray-400" />
                        </div>
                        <div class="text-2xl font-bold text-gray-900 truncate"
                            :title="formatCurrency(booking_stats.total_spent)">
                            {{ formatCurrency(booking_stats.total_spent) }}
                        </div>
                    </div>

                    <div
                        class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex flex-col justify-between h-36">
                        <div class="flex justify-between items-start">
                            <span class="text-sm font-semibold text-gray-600">Poin Anda</span>
                            <StarIcon class="w-5 h-5 text-gray-400" />
                        </div>
                        <div class="text-3xl font-bold text-gray-900">
                            {{ user.mischief_score ? 100 - user.mischief_score : 100 }}
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 min-h-[400px]">
                        <h3 class="text-sm font-medium text-gray-500 mb-6">Pemesanan Terbaru</h3>

                        <div v-if="latest_bookings.length === 0"
                            class="h-64 flex flex-col items-center justify-center text-gray-400">
                            <span>Belum ada pemesanan</span>
                        </div>

                        <ul v-else class="space-y-4">
                            <li v-for="booking in latest_bookings" :key="booking.id"
                                class="flex justify-between items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                <div>
                                    <p class="font-bold text-gray-900">{{ booking.package.name }}</p>
                                    <p class="text-xs text-gray-500 mt-1">{{ formatDate(booking.start_time) }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="px-2 py-1 text-xs rounded-full capitalize font-semibold" :class="{
                                        'bg-yellow-100 text-yellow-800': booking.status === 'pending',
                                        'bg-green-100 text-green-800': booking.status === 'confirmed',
                                        'bg-gray-100 text-gray-800': booking.status === 'completed',
                                        'bg-red-100 text-red-800': booking.status === 'cancelled',
                                    }">
                                        {{ booking.status }}
                                    </span>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                        <h3 class="text-sm font-medium text-gray-500 mb-6">Paket Aktivitas</h3>

                        <div class="space-y-6">
                            <div v-for="pkg in packages" :key="pkg.id"
                                class="flex gap-4 items-start group cursor-pointer">
                                <div class="w-16 h-16 rounded-lg bg-gray-200 overflow-hidden flex-shrink-0">
                                    <img :src="getPackageImage(pkg.name)" alt="Studio"
                                        class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                                </div>

                                <div class="flex-1 border-b border-gray-100 pb-4 group-last:border-0">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4
                                                class="font-bold text-gray-900 text-sm group-hover:text-indigo-600 transition">
                                                {{ pkg.name }}</h4>
                                            <p class="text-xs text-gray-500 mt-1 line-clamp-1">{{ pkg.description }}</p>
                                        </div>
                                        <div class="text-right">
                                            <div class="font-bold text-gray-900 text-sm">{{
                                                formatCurrency(pkg.rental_per_hour) }}</div>
                                            <div class="text-xs text-gray-400">per jam</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
