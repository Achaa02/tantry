<!-- resources/js/Pages/Admin/Users/Show.vue -->
<template>
    <AuthenticatedLayout>
        <Head :title="`Detail Pengguna - ${user.full_name}`" />

        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">
                            Detail Pengguna
                        </h1>
                        <div class="flex items-center gap-3 mt-1">
                            <span class="text-sm text-gray-600">{{ user.full_name }}</span>
                            <StatusBadge :status="user.is_active ? 'active' : 'inactive'" />
                            <StatusBadge :status="user.is_verified ? 'verified' : 'unverified'" />
                        </div>
                    </div>
                    <div class="flex items-center gap-3 mt-3 sm:mt-0">
                        <Link
                            :href="route('admin.users.edit', user.id)"
                            class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit
                        </Link>
                        <Link
                            :href="route('admin.users.index')"
                            class="text-sm text-gray-600 hover:text-gray-900"
                        >
                            ← Kembali
                        </Link>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Profile Info -->
                    <div class="lg:col-span-1 space-y-6">
                        <!-- Profile Card -->
                        <div class="bg-white rounded-lg shadow p-6 text-center">
                            <img
                                :src="user.profile_photo_url || '/images/default-avatar.png'"
                                :alt="user.full_name"
                                class="w-24 h-24 rounded-full mx-auto object-cover border-4 border-gray-200"
                            />
                            <h2 class="mt-4 text-xl font-bold text-gray-900">{{ user.full_name }}</h2>
                            <p class="text-sm text-gray-500">{{ user.email }}</p>
                            <p class="text-sm text-gray-500">{{ user.phone }}</p>
                            <div class="mt-3">
                                <span
                                    class="inline-flex px-3 py-1 rounded-full text-sm font-medium"
                                    :class="{
                                        'bg-red-100 text-red-700': user.role === 'admin',
                                        'bg-purple-100 text-purple-700': user.role === 'employee',
                                        'bg-green-100 text-green-700': user.role === 'customer',
                                    }"
                                >
                                    {{ user.role_label }}
                                </span>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-sm font-semibold text-gray-900 mb-3">Aksi Cepat</h3>
                            <div class="space-y-2">
                                <button
                                    @click="toggleStatus"
                                    class="w-full px-4 py-2 text-sm rounded-lg transition-colors"
                                    :class="user.is_active ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-green-100 text-green-700 hover:bg-green-200'"
                                >
                                    {{ user.is_active ? 'Nonaktifkan Pengguna' : 'Aktifkan Pengguna' }}
                                </button>
                                <button
                                    @click="showResetPassword = true"
                                    class="w-full px-4 py-2 text-sm bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors"
                                >
                                    Reset Password
                                </button>
                                <button
                                    @click="deleteUser"
                                    class="w-full px-4 py-2 text-sm bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors"
                                >
                                    Hapus Pengguna
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Main Info -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Activity Summary -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Aktivitas</h3>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-primary-600">{{ activity.orders || 0 }}</p>
                                    <p class="text-sm text-gray-500">Total Pesanan</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-green-600">Rp {{ formatPrice(activity.total_spent) }}</p>
                                    <p class="text-sm text-gray-500">Total Belanja</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-purple-600">{{ activity.reservations || 0 }}</p>
                                    <p class="text-sm text-gray-500">Reservasi</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-yellow-600">{{ activity.reviews || 0 }}</p>
                                    <p class="text-sm text-gray-500">Ulasan</p>
                                </div>
                            </div>
                            <div class="mt-4 pt-4 border-t border-gray-200 grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-500">Bergabung</p>
                                    <p class="font-medium text-gray-900">{{ formatDate(user.created_at) }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Terakhir Login</p>
                                    <p class="font-medium text-gray-900">
                                        {{ user.last_login ? formatDateTime(user.last_login) : 'Belum pernah login' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Orders -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-gray-900">Pesanan Terbaru</h3>
                                <Link
                                    v-if="recentOrders.length > 0"
                                    :href="route('admin.orders.index', { search: user.email })"
                                    class="text-sm text-primary-600 hover:text-primary-900"
                                >
                                    Lihat Semua →
                                </Link>
                            </div>
                            <div v-if="recentOrders.length > 0" class="divide-y divide-gray-200">
                                <div
                                    v-for="order in recentOrders"
                                    :key="order.id"
                                    class="py-3 flex items-center justify-between"
                                >
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">#{{ order.order_number }}</p>
                                        <p class="text-xs text-gray-500">{{ formatDate(order.created_at) }}</p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="text-sm font-semibold text-gray-900">
                                            Rp {{ formatPrice(order.total) }}
                                        </span>
                                        <StatusBadge :status="order.status" />
                                    </div>
                                </div>
                            </div>
                            <div v-else class="text-center py-4 text-gray-500">
                                Belum ada pesanan
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reset Password Modal -->
                <Modal :show="showResetPassword" @close="showResetPassword = false">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Reset Password</h3>
                        <form @submit.prevent="resetPassword">
                            <div class="mb-4">
                                <InputLabel for="new_password" value="Password Baru" />
                                <TextInput
                                    id="new_password"
                                    v-model="passwordForm.password"
                                    type="password"
                                    class="mt-1 block w-full"
                                    required
                                />
                                <InputError :message="passwordForm.errors.password" class="mt-1" />
                                <PasswordStrength :password="passwordForm.password" />
                            </div>
                            <div class="mb-4">
                                <InputLabel for="new_password_confirmation" value="Konfirmasi Password" />
                                <TextInput
                                    id="new_password_confirmation"
                                    v-model="passwordForm.password_confirmation"
                                    type="password"
                                    class="mt-1 block w-full"
                                    required
                                />
                                <InputError :message="passwordForm.errors.password_confirmation" class="mt-1" />
                            </div>
                            <div class="flex items-center justify-end gap-3">
                                <button
                                    type="button"
                                    @click="showResetPassword = false"
                                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
                                >
                                    Batal
                                </button>
                                <PrimaryButton :disabled="passwordForm.processing">
                                    {{ passwordForm.processing ? 'Memproses...' : 'Reset Password' }}
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </Modal>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import StatusBadge from '@/Components/Common/StatusBadge.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import Modal from '@/Components/Modal.vue';
import PasswordStrength from '@/Components/Auth/PasswordStrength.vue';

const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
    activity: {
        type: Object,
        default: () => ({}),
    },
    recentOrders: {
        type: Array,
        default: () => [],
    },
});

const showResetPassword = ref(false);

const passwordForm = useForm({
    password: '',
    password_confirmation: '',
});

const toggleStatus = () => {
    if (!confirm(`Apakah Anda yakin ingin ${props.user.is_active ? 'menonaktifkan' : 'mengaktifkan'} pengguna ${props.user.full_name}?`)) {
        return;
    }
    router.post(route('admin.users.toggle-status', props.user.id), {}, {
        preserveScroll: true,
    });
};

const deleteUser = () => {
    if (!confirm(`Apakah Anda yakin ingin menghapus pengguna ${props.user.full_name}?`)) {
        return;
    }
    router.delete(route('admin.users.destroy', props.user.id), {
        preserveScroll: true,
    });
};

const resetPassword = () => {
    passwordForm.put(route('admin.users.reset-password', props.user.id), {
        preserveScroll: true,
        onSuccess: () => {
            showResetPassword.value = false;
            passwordForm.reset();
        },
    });
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID').format(price || 0);
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
};

const formatDateTime = (date) => {
    return new Date(date).toLocaleString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>