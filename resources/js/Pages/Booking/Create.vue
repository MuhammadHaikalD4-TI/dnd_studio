<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { CalendarDaysIcon, XMarkIcon, InformationCircleIcon, ClockIcon, SparklesIcon, CheckCircleIcon, ExclamationCircleIcon } from '@heroicons/vue/24/outline';
import axios from 'axios';

const props = defineProps({
    packages: Array,
});

const page = usePage();

// State management
const selectedPackage = ref(null);
const selectedDate = ref('');
const availableHours = ref([]);
const selectedStartHour = ref(null);
const selectedEndHour = ref(null);
const loadingHours = ref(false);
const showModal = ref(false);
const modalPackage = ref(null);
const showFlashMessage = ref(true);

// Auto-hide flash message after 5 seconds
setTimeout(() => {
    showFlashMessage.value = false;
}, 5000);

// Form for final submission
const form = useForm({
    package_id: null,
    start_time: '',
    end_time: '',
    notes: '',
});

// Helper to format IDR currency
const formatCurrency = (value) => new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0
}).format(value);

// Get package image
const getPackageImage = (name) => {
    const n = name.toLowerCase();
    if (n.includes('menari')) return 'https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?auto=format&fit=crop&w=800&q=80';
    if (n.includes('fashion')) return 'https://images.unsplash.com/photo-1520024146169-3240400354ae?auto=format&fit=crop&w=800&q=80';
    if (n.includes('podcast')) return 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?auto=format&fit=crop&w=800&q=80';
    return 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=800&q=80';
};

// Show package details in modal
const showPackageDetails = (pkg) => {
    modalPackage.value = pkg;
    showModal.value = true;
};

// Close modal
const closeModal = () => {
    showModal.value = false;
    modalPackage.value = null;
};

// Select package
const selectPackage = (pkg) => {
    selectedPackage.value = pkg;
    selectedDate.value = '';
    availableHours.value = [];
    selectedStartHour.value = null;
    selectedEndHour.value = null;
    form.package_id = pkg.id;
};

// Fetch available hours when date is selected
const onDateSelected = async () => {
    if (!selectedDate.value || !selectedPackage.value) return;

    loadingHours.value = true;
    availableHours.value = [];
    selectedStartHour.value = null;
    selectedEndHour.value = null;

    try {
        const response = await axios.get(route('bookings.available-hours'), {
            params: {
                package_id: selectedPackage.value.id,
                date: selectedDate.value
            }
        });
        availableHours.value = response.data.available_hours;
    } catch (error) {
        console.error('Error fetching available hours:', error);
        alert('Gagal memuat jam tersedia. Silakan coba lagi.');
    } finally {
        loadingHours.value = false;
    }
};

// Select start hour
const selectStartHour = (hour) => {
    selectedStartHour.value = hour;
    selectedEndHour.value = null;
};

// Select end hour
const selectEndHour = (hour) => {
    selectedEndHour.value = hour;
};

// Get available end hours based on selected start hour
const availableEndHours = computed(() => {
    if (!selectedStartHour.value) return [];
    const startIndex = availableHours.value.indexOf(selectedStartHour.value);
    return availableHours.value.slice(startIndex + 1);
});

// Calculate total hours and price
const totalHours = computed(() => {
    if (!selectedStartHour.value || !selectedEndHour.value) return 0;
    const start = parseInt(selectedStartHour.value.split(':')[0]);
    const end = parseInt(selectedEndHour.value.split(':')[0]);
    return end - start;
});

const totalPrice = computed(() => {
    if (!selectedPackage.value || !totalHours.value) return 0;
    return selectedPackage.value.rental_per_hour * totalHours.value;
});

// Check if can proceed to booking
const canProceed = computed(() => {
    return selectedPackage.value && selectedDate.value && selectedStartHour.value && selectedEndHour.value;
});

// Submit booking
const submit = () => {
    if (!canProceed.value) return;

    form.start_time = `${selectedDate.value} ${selectedStartHour.value}:00`;
    form.end_time = `${selectedDate.value} ${selectedEndHour.value}:00`;

    form.post(route('bookings.store'));
};

// Get minimum date (today)
const minDate = new Date().toLocaleDateString('sv-SE', { timeZone: 'Asia/Jakarta' });
</script>

<template>

    <Head title="Buat Booking" />

    <AuthenticatedLayout>
        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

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

                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Buat Booking Studio</h1>
                    <p class="text-gray-500">Pilih paket studio, tanggal, dan jam yang Anda inginkan</p>
                </div>

                <!-- Step 1: Package Selection -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Langkah 1: Pilih Paket Studio</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div v-for="pkg in packages" :key="pkg.id" :class="[
                            'bg-white rounded-xl shadow-lg overflow-hidden border-2 transition cursor-pointer hover:shadow-xl',
                            selectedPackage?.id === pkg.id ? 'border-indigo-600' : 'border-gray-200'
                        ]" @click="selectPackage(pkg)">
                            <img :src="getPackageImage(pkg.name)" :alt="pkg.name" class="w-full h-48 object-cover" />
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ pkg.name }}</h3>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ pkg.description }}</p>
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-2 text-indigo-600">
                                        <SparklesIcon class="w-5 h-5" />
                                        <span class="text-lg font-bold">{{ formatCurrency(pkg.rental_per_hour) }}</span>
                                    </div>
                                    <span class="text-sm text-gray-500">per jam</span>
                                </div>
                                <button @click.stop="showPackageDetails(pkg)" type="button"
                                    class="w-full px-4 py-2 text-sm font-medium text-indigo-600 border border-indigo-600 rounded-lg hover:bg-indigo-50 transition flex items-center justify-center gap-2">
                                    <InformationCircleIcon class="w-5 h-5" />
                                    Informasi Lengkap
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Date Selection (shown when package is selected) -->
                <div v-if="selectedPackage" class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Langkah 2: Pilih Tanggal Booking</h2>
                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                        <label for="booking_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Booking
                        </label>
                        <input id="booking_date" type="date" v-model="selectedDate" @change="onDateSelected"
                            :min="minDate" :class="[
                                'w-full md:w-1/2 border rounded-lg shadow-sm',
                                form.errors.start_time || form.errors.end_time
                                    ? 'border-red-300 focus:border-red-500 focus:ring-red-500'
                                    : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500'
                            ]" />
                        <p v-if="form.errors.start_time" class="mt-2 text-sm text-red-600">
                            {{ form.errors.start_time }}
                        </p>
                        <p v-if="form.errors.end_time" class="mt-2 text-sm text-red-600">
                            {{ form.errors.end_time }}
                        </p>
                    </div>
                </div>

                <!-- Step 3: Hour Selection (shown when date is selected) -->
                <div v-if="selectedDate" class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Langkah 3: Pilih Jam Booking</h2>
                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                        <div v-if="loadingHours" class="text-center py-8">
                            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto"></div>
                            <p class="text-gray-500 mt-4">Memuat jam tersedia...</p>
                        </div>

                        <div v-else-if="availableHours.length === 0" class="text-center py-8">
                            <ClockIcon class="w-16 h-16 text-gray-400 mx-auto mb-4" />
                            <p class="text-gray-500">Tidak ada jam tersedia untuk tanggal ini</p>
                        </div>

                        <div v-else class="space-y-6">
                            <!-- Start Hour Selection -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-3">Jam Mulai</label>
                                <div class="grid grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-3">
                                    <button v-for="hour in availableHours" :key="`start-${hour}`" type="button"
                                        @click="selectStartHour(hour)" :class="[
                                            'px-4 py-3 rounded-lg font-medium transition',
                                            selectedStartHour === hour
                                                ? 'bg-indigo-600 text-white'
                                                : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                                        ]">
                                        {{ hour }}
                                    </button>
                                </div>
                            </div>

                            <!-- End Hour Selection -->
                            <div v-if="selectedStartHour">
                                <label class="block text-sm font-medium text-gray-700 mb-3">Jam Selesai</label>
                                <div class="grid grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-3">
                                    <button v-for="hour in availableEndHours" :key="`end-${hour}`" type="button"
                                        @click="selectEndHour(hour)" :class="[
                                            'px-4 py-3 rounded-lg font-medium transition',
                                            selectedEndHour === hour
                                                ? 'bg-indigo-600 text-white'
                                                : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                                        ]">
                                        {{ hour }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Summary and Submit -->
                <div v-if="canProceed" class="mb-8">
                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Ringkasan Booking</h3>
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Paket:</span>
                                <span class="font-semibold">{{ selectedPackage.name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tanggal:</span>
                                <span class="font-semibold">{{ selectedDate }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Jam:</span>
                                <span class="font-semibold">{{ selectedStartHour }} - {{ selectedEndHour }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Durasi:</span>
                                <span class="font-semibold">{{ totalHours }} Jam</span>
                            </div>
                            <hr class="my-2">
                            <div class="flex justify-between text-lg">
                                <span class="text-gray-900 font-semibold">Total Harga:</span>
                                <span class="font-bold text-indigo-600">{{ formatCurrency(totalPrice) }}</span>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                                Catatan (Opsional)
                            </label>
                            <textarea id="notes" v-model="form.notes" rows="3" :class="[
                                'w-full border rounded-lg shadow-sm',
                                form.errors.notes
                                    ? 'border-red-300 focus:border-red-500 focus:ring-red-500'
                                    : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500'
                            ]" placeholder="Tambahkan catatan untuk booking Anda..."></textarea>
                            <p v-if="form.errors.notes" class="mt-2 text-sm text-red-600">
                                {{ form.errors.notes }}
                            </p>
                        </div>

                        <!-- General Form Errors -->
                        <div v-if="form.errors.package_id" class="mb-4 bg-red-50 border border-red-200 rounded-lg p-3">
                            <p class="text-sm text-red-600">{{ form.errors.package_id }}</p>
                        </div>

                        <button @click="submit" :disabled="form.processing"
                            class="w-full px-6 py-3 text-base font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition disabled:opacity-75 flex items-center justify-center gap-2">
                            <CalendarDaysIcon class="w-5 h-5" />
                            {{ form.processing ? 'Memproses...' : 'Konfirmasi Booking' }}
                        </button>
                    </div>
                </div>

                <!-- Package Details Modal -->
                <div v-if="showModal" class="fixed inset-0 z-50 overflow-y-auto" @click.self="closeModal">
                    <div
                        class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" @click="closeModal">
                        </div>

                        <div
                            class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                            <div class="relative">
                                <img v-if="modalPackage" :src="getPackageImage(modalPackage.name)"
                                    :alt="modalPackage.name" class="w-full h-64 object-cover" />
                                <button @click="closeModal" type="button"
                                    class="absolute top-4 right-4 p-2 bg-white rounded-full shadow-lg hover:bg-gray-100 transition">
                                    <XMarkIcon class="w-6 h-6 text-gray-600" />
                                </button>
                            </div>

                            <div v-if="modalPackage" class="p-6">
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ modalPackage.name }}</h3>
                                <p class="text-gray-600 mb-6">{{ modalPackage.description }}</p>

                                <div class="bg-indigo-50 rounded-lg p-4 mb-6">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-medium text-indigo-700">Harga Per Jam</span>
                                        <span class="text-2xl font-bold text-indigo-900">{{
                                            formatCurrency(modalPackage.rental_per_hour) }}</span>
                                    </div>
                                </div>

                                <h4 class="text-lg font-semibold text-gray-900 mb-3">Fasilitas Termasuk:</h4>
                                <ul class="space-y-2 mb-6">
                                    <li v-for="facility in modalPackage.facilities" :key="facility"
                                        class="flex items-center gap-2 text-gray-700">
                                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                        {{ facility }}
                                    </li>
                                </ul>

                                <button @click="selectPackage(modalPackage); closeModal()" type="button"
                                    class="w-full px-6 py-3 text-base font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition">
                                    Pilih Paket Ini
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
