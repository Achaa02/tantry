<!-- resources/js/Pages/Admin/Reservations/Show.vue -->
<template>
    <AuthenticatedLayout>
        <Head :title="`Reservasi #${reservation.code}`" />

        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">
                            Reservasi #{{ reservation.code }}
                        </h1>
                        <div class="flex items-center gap-3 mt-1">
                            <span class="text-sm text-gray-600">
                                {{ formatDate(reservation.date) }} - {{ reservation.time }}
                            </span>
                            <StatusBadge :status="reservation.status" />
                        </div>
                    </div>
                    <div class="flex items-center gap-3 mt-3 sm:mt-0">
                        <Link
                            :href="route('admin.reservations.index')"
                            class="text-sm text-gray-600 hover:text-gray-900"
                        >
                            ← Kembali
                        </Link>
                    </div>
                </div>

                <!-- Status Actions -->
                <div class="bg-white rounded-lg shadow p-4 mb-6">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="text-sm font-medium text-gray-700">Update Status:</span>
                        <button
                            v-for="status in availableStatuses"
                            :key="status"
                            @click="updateStatus(status)"
                            :disabled="updating"
                            class="px-4 py-2 text-sm rounded-lg transition-colors"
                            :class="{
                                'bg-green-600 text-white hover:bg-green-700': status === 'confirmed' || status === 'seated',
                                'bg-blue-600 text-white hover:bg-blue-700': status === 'completed',
                                'bg-red-600 text-white hover:bg-red-700': status === 'cancelled' || status === 'no_show',
                            }"
                        >
                            {{ getStatusLabel(status) }}
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Main Info -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Customer Info -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pelanggan</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-500">Nama</p>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ reservation.customer?.user?.full_name || 'Guest' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Email</p>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ reservation.customer?.user?.email || '-' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Telepon</p>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ reservation.customer?.user?.phone || '-' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Jumlah Tamu</p>
                                    <p class="text-sm font-medium text-gray-900">{{ reservation.guests }} orang</p>
                                </div>
                            </div>
                        </div>

                        <!-- Table Info -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-gray-900">Informasi Meja</h3>
                                <button
                                    v-if="reservation.status === 'pending' || reservation.status === 'confirmed'"
                                    @click="showAssignTable = true"
                                    class="text-sm text-primary-600 hover:text-primary-900"
                                >
                                    {{ reservation.table ? 'Ganti Meja' : 'Tugaskan Meja' }}
                                </button>
                            </div>
                            <div v-if="reservation.table" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-500">Nomor Meja</p>
                                    <p class="text-sm font-medium text-gray-900">{{ reservation.table.number }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Kapasitas</p>
                                    <p class="text-sm font-medium text-gray-900">{{ reservation.table.capacity }} orang</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Lokasi</p>
                                    <p class="text-sm font-medium text-gray-900">{{ reservation.table.location || '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Status</p>
                                    <StatusBadge :status="reservation.table.is_available ? 'available' : 'unavailable'" />
                                </div>
                            </div>
                            <div v-else class="text-center py-4 text-gray-500">
                                <p>Belum ada meja yang ditugaskan</p>
                            </div>
                        </div>

                        <!-- Special Request -->
                        <div v-if="reservation.special_request" class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Permintaan Khusus</h3>
                            <p class="text-sm text-gray-600">{{ reservation.special_request }}</p>
                        </div>

                        <!-- Reservation History -->
                        <div v-if="customerHistory.length > 0" class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Riwayat Reservasi</h3>
                            <div class="space-y-2">
                                <div
                                    v-for="history in customerHistory"
                                    :key="history.id"
                                    class="flex items-center justify-between text-sm border-b border-gray-100 pb-2"
                                >
                                    <div>
                                        <span class="font-medium">{{ history.code }}</span>
                                        <span class="text-gray-500 ml-2">{{ formatDate(history.date) }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span>{{ history.guests }} tamu</span>
                                        <StatusBadge :status="history.status" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="space-y-6">
                        <!-- Reservation Details -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Detail Reservasi</h3>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-500">Kode</p>
                                    <p class="text-sm font-medium text-gray-900">{{ reservation.code }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Tanggal</p>
                                    <p class="text-sm font-medium text-gray-900">{{ formatDate(reservation.date) }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Waktu</p>
                                    <p class="text-sm font-medium text-gray-900">{{ reservation.time }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Dibuat</p>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ formatDateTime(reservation.created_at) }}
                                    </p>
                                </div>
                                <div v-if="reservation.checked_in">
                                    <p class="text-sm text-gray-500">Check-in</p>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ formatDateTime(reservation.checked_in) }}
                                    </p>
                                </div>
                                <div v-if="reservation.checked_out">
                                    <p class="text-sm text-gray-500">Check-out</p>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ formatDateTime(reservation.checked_out) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi</h3>
                            <div class="space-y-2">
                                <button
                                    v-if="reservation.status === 'pending' || reservation.status === 'confirmed'"
                                    @click="cancelReservation"
                                    :disabled="cancelling"
                                    class="w-full px-4 py-2 text-sm text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors disabled:opacity-50"
                                >
                                    {{ cancelling ? 'Memproses...' : 'Batalkan Reservasi' }}
                                </button>
                                <button
                                    v-if="reservation.status === 'pending'"
                                    @click="confirmReservation"
                                    :disabled="updating"
                                    class="w-full px-4 py-2 text-sm text-white bg-green-600 rounded-lg hover:bg-green-700 transition-colors disabled:opacity-50"
                                >
                                    Konfirmasi Reservasi
                                </button>
                                <button
                                    v-if="reservation.status === 'confirmed'"
                                    @click="checkIn"
                                    :disabled="updating"
                                    class="w-full px-4 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50"
                                >
                                    Check-in
                                </button>
                                <button
                                    v-if="reservation.status === 'seated'"
                                    @click="checkOut"
                                    :disabled="updating"
                                    class="w-full px-4 py-2 text-sm text-white bg-primary-600 rounded-lg hover:bg-primary-700 transition-colors disabled:opacity-50"
                                >
                                    Check-out
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Assign Table Modal -->
                <Modal :show="showAssignTable" @close="showAssignTable = false">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            {{ reservation.table ? 'Ganti Meja' : 'Tugaskan Meja' }}
                        </h3>
                        <form @submit.prevent="assignTable">
                            <div class="mb-4">
                                <InputLabel for="table_id" value="Pilih Meja" />
                                <select
                                    id="table_id"
                                    v-model="selectedTableId"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                    required
                                >
                                    <option value="">Pilih Meja</option>
                                    <option
                                        v-for="table in availableTables"
                                        :key="table.id"
                                        :value="table.id"
                                    >
                                        {{ table.number }} (Kapasitas: {{ table.capacity }})
                                    </option>
                                </select>
                                <InputError :message="formErrors.table_id" class="mt-1" />
                            </div>
                            <div class="flex items-center justify-end gap-3">
                                <button
                                    type="button"
                                    @click="showAssignTable = false"
                                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
                                >
                                    Batal
                                </button>
                                <PrimaryButton :disabled="assigning">
                                    {{ assigning ? 'Memproses...' : 'Simpan' }}
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </Modal>

                <!-- Cancel Modal -->
                <Modal :show="showCancelModal" @close="showCancelModal = false">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Batalkan Reservasi</h3>
                        <form @submit.prevent="confirmCancel">
                            <div class="mb-4">
                                <InputLabel for="cancel_reason" value="Alasan Pembatalan" />
                                <textarea
                                    id="cancel_reason"
                                    v-model="cancelReason"
                                    rows="3"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                    placeholder="Masukkan alasan pembatalan..."
                                    required
                                />
                                <InputError :message="formErrors.cancel_reason" class="mt-1" />
                            </div>
                            <div class="flex items-center justify-end gap-3">
                                <button
                                    type="button"
                                    @click="showCancelModal = false"
                                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
                                >
                                    Batal
                                </button>
                                <DangerButton :disabled="cancelling">
                                    {{ cancelling ? 'Memproses...' : 'Konfirmasi Pembatalan' }}
                                </DangerButton>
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
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import StatusBadge from '@/Components/Common/StatusBadge.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import Modal from '@/Components/Modal.vue';

const props = defineProps({
    reservation: {
        type: Object,
        required: true,
    },
    availableTables: {
        type: Array,
        default: () => [],
    },
    customerHistory: {
        type: Array,
        default: () => [],
    },
});

const updating = ref(false);
const cancelling = ref(false);
const assigning = ref(false);
const showAssignTable = ref(false);
const showCancelModal = ref(false);
const selectedTableId = ref('');
const cancelReason = ref('');
const formErrors = ref({});

const statusLabels = {
    pending: 'Menunggu',
    confirmed: 'Dikonfirmasi',
    seated: 'Sedang Makan',
    completed: 'Selesai',
    cancelled: 'Dibatalkan',
    no_show: 'Tidak Datang',
};

const getStatusLabel = (status) => {
    return statusLabels[status] || status;
};

const updateStatus = (status) => {
    if (!confirm(`Ubah status reservasi menjadi "${getStatusLabel(status)}"?`)) return;

    updating.value = true;
    router.put(
        route('admin.reservations.update-status', props.reservation.id),
        { status },
        {
            preserveScroll: true,
            onFinish: () => {
                updating.value = false;
            },
        }
    );
};

const confirmReservation = () => updateStatus('confirmed');
const checkIn = () => updateStatus('seated');
const checkOut = () => updateStatus('completed');

const cancelReservation = () => {
    showCancelModal.value = true;
};

const confirmCancel = () => {
    cancelling.value = true;
    formErrors.value = {};

    router.post(
        route('admin.reservations.cancel', props.reservation.id),
        { reason: cancelReason.value },
        {
            preserveScroll: true,
            onSuccess: () => {
                showCancelModal.value = false;
                cancelReason.value = '';
            },
            onError: (errors) => {
                formErrors.value = errors;
            },
            onFinish: () => {
                cancelling.value = false;
            },
        }
    );
};

const assignTable = () => {
    assigning.value = true;
    formErrors.value = {};

    router.post(
        route('admin.reservations.assign-table', props.reservation.id),
        { table_id: selectedTableId.value },
        {
            preserveScroll: true,
            onSuccess: () => {
                showAssignTable.value = false;
                selectedTableId.value = '';
            },
            onError: (errors) => {
                formErrors.value = errors;
            },
            onFinish: () => {
                assigning.value = false;
            },
        }
    );
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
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