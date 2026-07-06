<!-- resources/js/Pages/Admin/Users/Index.vue -->
<template>
    <AuthenticatedLayout>
        <Head title="Manajemen Pengguna" />

        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Manajemen Pengguna</h1>
                        <p class="text-sm text-gray-600">Kelola semua pengguna aplikasi</p>
                    </div>
                    <Link
                        :href="route('admin.users.create')"
                        class="mt-3 sm:mt-0 inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Tambah Pengguna
                    </Link>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
                    <StatsCard
                        title="Total Pengguna"
                        :value="roleCounts.total || 0"
                        icon="users"
                        color="blue"
                    />
                    <StatsCard
                        title="Admin"
                        :value="roleCounts.admin || 0"
                        icon="user"
                        color="red"
                    />
                    <StatsCard
                        title="Karyawan"
                        :value="roleCounts.employee || 0"
                        icon="user"
                        color="purple"
                    />
                    <StatsCard
                        title="Pelanggan"
                        :value="roleCounts.customer || 0"
                        icon="user"
                        color="green"
                    />
                    <StatsCard
                        title="Aktif"
                        :value="roleCounts.active || 0"
                        icon="check"
                        color="teal"
                    />
                </div>

                <!-- Filters -->
                <div class="bg-white rounded-lg shadow p-4 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Search -->
                        <div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <input
                                    v-model="filters.search"
                                    type="text"
                                    class="pl-10 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                    placeholder="Cari nama, email, atau telepon..."
                                    @input="applyFilters"
                                />
                            </div>
                        </div>

                        <!-- Role Filter -->
                        <div>
                            <select
                                v-model="filters.role"
                                class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                @change="applyFilters"
                            >
                                <option value="">Semua Role</option>
                                <option value="admin">Admin</option>
                                <option value="employee">Karyawan</option>
                                <option value="customer">Pelanggan</option>
                            </select>
                        </div>

                        <!-- Status Filter -->
                        <div>
                            <select
                                v-model="filters.status"
                                class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                @change="applyFilters"
                            >
                                <option value="">Semua Status</option>
                                <option value="1">Aktif</option>
                                <option value="0">Tidak Aktif</option>
                            </select>
                        </div>

                        <!-- Verified Filter -->
                        <div>
                            <select
                                v-model="filters.verified"
                                class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                @change="applyFilters"
                            >
                                <option value="">Semua Verifikasi</option>
                                <option value="1">Terverifikasi</option>
                                <option value="0">Belum Verifikasi</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-3 flex justify-end">
                        <button
                            @click="resetFilters"
                            class="text-sm text-gray-500 hover:text-gray-700"
                        >
                            Reset Filter
                        </button>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <input
                                            type="checkbox"
                                            :checked="isAllSelected"
                                            @change="toggleSelectAll"
                                            class="rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500"
                                        />
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Pengguna
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Role
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Verifikasi
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Bergabung
                                    </th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr v-if="loading">
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <LoadingSpinner text="Memuat pengguna..." />
                                    </td>
                                </tr>
                                <tr v-else-if="users.data?.length === 0">
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                            </svg>
                                            <p class="text-gray-500 font-medium">Belum ada pengguna</p>
                                            <p class="text-sm text-gray-400 mt-1">Tambahkan pengguna baru untuk mulai mengelola</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr
                                    v-for="user in users.data"
                                    :key="user.id"
                                    class="hover:bg-gray-50 transition-colors"
                                    :class="{ 'bg-primary-50': selectedItems.includes(user.id) }"
                                >
                                    <td class="px-6 py-4">
                                        <input
                                            type="checkbox"
                                            :checked="selectedItems.includes(user.id)"
                                            @change="toggleSelect(user.id)"
                                            class="rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500"
                                        />
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <img
                                                :src="user.profile_photo_url || '/images/default-avatar.png'"
                                                :alt="user.full_name"
                                                class="w-10 h-10 rounded-full object-cover"
                                            />
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ user.full_name }}</p>
                                                <p class="text-xs text-gray-500">{{ user.email }}</p>
                                                <p class="text-xs text-gray-400">{{ user.phone }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium"
                                            :class="{
                                                'bg-red-100 text-red-700': user.role === 'admin',
                                                'bg-purple-100 text-purple-700': user.role === 'employee',
                                                'bg-green-100 text-green-700': user.role === 'customer',
                                            }"
                                        >
                                            {{ user.role_label }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <StatusBadge :status="user.is_active ? 'active' : 'inactive'" />
                                    </td>
                                    <td class="px-6 py-4">
                                        <StatusBadge :status="user.is_verified ? 'verified' : 'unverified'" />
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-gray-600">{{ formatDate(user.created_at) }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-1">
                                            <Link
                                                :href="route('admin.users.show', user.id)"
                                                class="p-1.5 rounded hover:bg-gray-100 transition-colors"
                                                title="Detail"
                                            >
                                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </Link>
                                            <Link
                                                :href="route('admin.users.edit', user.id)"
                                                class="p-1.5 rounded hover:bg-gray-100 transition-colors"
                                                title="Edit"
                                            >
                                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </Link>
                                            <button
                                                @click="toggleStatus(user)"
                                                class="p-1.5 rounded hover:bg-gray-100 transition-colors"
                                                :title="user.is_active ? 'Nonaktifkan' : 'Aktifkan'"
                                            >
                                                <svg
                                                    v-if="user.is_active"
                                                    class="w-5 h-5 text-green-500"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                <svg
                                                    v-else
                                                    class="w-5 h-5 text-red-500"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                            <button
                                                @click="deleteUser(user)"
                                                class="p-1.5 rounded hover:bg-gray-100 transition-colors"
                                                title="Hapus"
                                            >
                                                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Bulk Actions -->
                    <div v-if="selectedItems.length > 0" class="px-6 py-3 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
                        <span class="text-sm text-gray-600">
                            {{ selectedItems.length }} pengguna dipilih
                        </span>
                        <div class="flex items-center gap-2">
                            <button
                                @click="bulkAction('activate')"
                                class="px-3 py-1 text-sm bg-green-100 text-green-700 rounded hover:bg-green-200 transition-colors"
                            >
                                Aktifkan
                            </button>
                            <button
                                @click="bulkAction('deactivate')"
                                class="px-3 py-1 text-sm bg-red-100 text-red-700 rounded hover:bg-red-200 transition-colors"
                            >
                                Nonaktifkan
                            </button>
                            <button
                                @click="bulkAction('delete')"
                                class="px-3 py-1 text-sm bg-gray-100 text-gray-700 rounded hover:bg-gray-200 transition-colors"
                            >
                                Hapus
                            </button>
                            <button
                                @click="clearSelection"
                                class="px-3 py-1 text-sm text-gray-500 hover:text-gray-700 transition-colors"
                            >
                                Batal
                            </button>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-gray-200">
                        <Pagination :links="users.links" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import StatsCard from '@/Components/Admin/StatsCard.vue';
import StatusBadge from '@/Components/Common/StatusBadge.vue';
import LoadingSpinner from '@/Components/Common/LoadingSpinner.vue';
import Pagination from '@/Components/Common/Pagination.vue';

const props = defineProps({
    users: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
    roleCounts: {
        type: Object,
        default: () => ({}),
    },
});

const loading = ref(false);
const selectedItems = ref([]);

const localFilters = ref({
    search: props.filters.search || '',
    role: props.filters.role || '',
    status: props.filters.status || '',
    verified: props.filters.verified || '',
});

const isAllSelected = computed(() => {
    if (!props.users.data?.length) return false;
    return props.users.data.every(user => selectedItems.value.includes(user.id));
});

const toggleSelect = (id) => {
    const index = selectedItems.value.indexOf(id);
    if (index > -1) {
        selectedItems.value.splice(index, 1);
    } else {
        selectedItems.value.push(id);
    }
};

const toggleSelectAll = () => {
    if (isAllSelected.value) {
        selectedItems.value = [];
    } else {
        selectedItems.value = props.users.data.map(user => user.id);
    }
};

const clearSelection = () => {
    selectedItems.value = [];
};

const applyFilters = () => {
    loading.value = true;
    router.get(
        route('admin.users.index'),
        localFilters.value,
        {
            preserveState: true,
            preserveScroll: true,
            onFinish: () => {
                loading.value = false;
            },
        }
    );
};

const resetFilters = () => {
    localFilters.value = {
        search: '',
        role: '',
        status: '',
        verified: '',
    };
    applyFilters();
};

const toggleStatus = (user) => {
    if (!confirm(`Apakah Anda yakin ingin ${user.is_active ? 'menonaktifkan' : 'mengaktifkan'} pengguna ${user.full_name}?`)) {
        return;
    }
    router.post(route('admin.users.toggle-status', user.id), {}, {
        preserveScroll: true,
    });
};

const deleteUser = (user) => {
    if (!confirm(`Apakah Anda yakin ingin menghapus pengguna ${user.full_name}?`)) {
        return;
    }
    router.delete(route('admin.users.destroy', user.id), {
        preserveScroll: true,
    });
};

const bulkAction = (action) => {
    if (selectedItems.value.length === 0) return;

    const confirmMessages = {
        activate: 'Aktifkan semua pengguna yang dipilih?',
        deactivate: 'Nonaktifkan semua pengguna yang dipilih?',
        delete: 'Hapus semua pengguna yang dipilih? Tindakan ini tidak dapat dibatalkan!',
    };

    if (!confirm(confirmMessages[action])) return;

    router.post(route('admin.users.bulk-action'), {
        action,
        user_ids: selectedItems.value,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            clearSelection();
        },
    });
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
};

// Watch for external filter changes
watch(() => props.filters, (newFilters) => {
    localFilters.value = {
        search: newFilters.search || '',
        role: newFilters.role || '',
        status: newFilters.status || '',
        verified: newFilters.verified || '',
    };
}, { deep: true });
</script>