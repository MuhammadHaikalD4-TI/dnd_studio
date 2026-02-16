<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

// 1. Import icons from the package
import {
    HomeIcon,
    CalendarIcon,
    ClipboardDocumentListIcon,
    CreditCardIcon,
    ClockIcon,
    UserIcon,
    ArrowRightOnRectangleIcon,
    SparklesIcon,
    Bars3Icon,
    XMarkIcon
} from '@heroicons/vue/24/outline';

// Import Solid star for the points
import { StarIcon } from '@heroicons/vue/24/solid';

const showingNavigationDropdown = ref(false);
const user = usePage().props.auth.user;
</script>

<template>
    <div class="min-h-screen bg-gray-50">
        <nav class="bg-white border-b border-gray-200">
            <div class="px-4 mx-auto w-full sm:px-6 lg:px-8">
                <div class="flex justify-between h-20">

                    <div class="flex items-center gap-6">
                        <Link :href="route('dashboard')" class="flex items-center gap-2">
                            <SparklesIcon class="w-8 h-8 text-gray-900" />
                            <span class="text-xl font-bold text-gray-900 font-sans">DND Studio</span>
                        </Link>

                        <Link :href="route('dashboard')"
                            class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-white transition bg-gray-900 rounded-lg hover:bg-gray-800">
                            <HomeIcon class="w-5 h-5" />
                            Dashboard
                        </Link>
                    </div>

                    <div class="hidden space-x-8 sm:-my-px sm:flex sm:items-center">
                        <Link :href="route('bookings.index')"
                            class="flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-gray-900">
                            <ClipboardDocumentListIcon class="w-5 h-5 text-gray-400" />
                            Booking
                        </Link>

                        <Link :href="route('bookings.history')"
                            class="flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-gray-900">
                            <ClockIcon class="w-5 h-5 text-gray-400" />
                            Riwayat
                        </Link>

                        <div class="hidden sm:flex sm:items-center sm:gap-6">
                            <Link :href="route('profile.edit')"
                                class="flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-gray-900">
                                <UserIcon class="w-5 h-5" />
                                Akun
                            </Link>

                            <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                                Pengguna Baik
                            </span>

                            <div class="flex items-center gap-1 text-sm font-bold text-gray-900">
                                <StarIcon class="w-5 h-5 text-yellow-400" />
                                {{ user.point }}
                            </div>

                            <div class="flex items-center gap-4 pl-6 border-l border-gray-200">
                                <div class="text-sm text-right">
                                    <p class="text-gray-500 text-xs">Halo,</p>
                                    <p class="font-semibold text-gray-900">{{ user.name }}</p>
                                </div>

                                <Link :href="route('logout')" method="post" as="button"
                                    class="text-gray-400 hover:text-red-500 transition">
                                    <ArrowRightOnRectangleIcon class="w-6 h-6" />
                                </Link>
                            </div>
                        </div>

                        <div class="flex items-center -me-2 sm:hidden">
                            <button @click="showingNavigationDropdown = !showingNavigationDropdown"
                                class="inline-flex items-center justify-center p-2 text-gray-400 transition duration-150 ease-in-out rounded-md hover:text-gray-500 hover:bg-gray-100 focus:outline-none">
                                <Bars3Icon v-if="!showingNavigationDropdown" class="w-6 h-6" />
                                <XMarkIcon v-else class="w-6 h-6" />
                            </button>
                        </div>
                    </div>
                </div>

                <div :class="{ 'block': showingNavigationDropdown, 'hidden': !showingNavigationDropdown }"
                    class="sm:hidden">
                    <div class="pt-2 pb-3 space-y-1">
                        <Link :href="route('dashboard')"
                            class="block w-full pl-3 pr-4 py-2 border-l-4 border-indigo-400 text-base font-medium text-indigo-700 bg-indigo-50">
                            Dashboard
                        </Link>
                        <Link :href="route('bookings.index')"
                            class="block w-full pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-600 hover:bg-gray-50">
                            Booking
                        </Link>
                        <Link :href="route('bookings.history')"
                            class="block w-full pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-600 hover:bg-gray-50">
                            Riwayat
                        </Link>
                    </div>
                    <div class="pt-4 pb-1 border-t border-gray-200">
                        <div class="px-4">
                            <div class="text-base font-medium text-gray-800">{{ user.name }}</div>
                            <div class="text-sm font-medium text-gray-500">{{ user.email }}</div>
                        </div>
                        <div class="mt-3 space-y-1">
                            <Link :href="route('profile.edit')"
                                class="block w-full pl-3 pr-4 py-2 text-left text-base font-medium text-gray-600 hover:bg-gray-50">
                                Profil
                            </Link>
                            <Link :href="route('logout')" method="post" as="button"
                                class="block w-full pl-3 pr-4 py-2 text-left text-base font-medium text-gray-600 hover:bg-gray-50">
                                Log Out
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <main>
            <slot />
        </main>
    </div>
</template>
