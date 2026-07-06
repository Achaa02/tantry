<!-- resources/js/Pages/Admin/Orders/Show.vue -->
<template>
    <AuthenticatedLayout>
        <Head :title="`Order #${order.order_number}`" />

        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">
                            Order #{{ order.order_number }}
                        </h1>
                        <div class="flex items-center gap-3 mt-1">
                            <span class="text-sm text-gray-600">
                                {{ formatDate(order.created_at) }}
                            </span>
                            <StatusBadge :status="order.status" />
                            <StatusBadge :status="order.payment_status" />
                        </div>
                    </div>
                    <div class="flex items-center gap-3 mt-3 sm:mt-0">
                        <Link
                            :href="route('admin.orders.index')"
                            class="text-sm text-gray-600 hover:text-gray-900"
                        >
                            ← Kembali
                        </Link>
                    </div>
                </div>

                <!-- Order Status Actions -->
                <div v-if="availableStatuses.length > 0" class="bg-white rounded-lg shadow p-4 mb-6">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="text-sm font-medium text-gray-700">Update Status:</span>
                        <button
                            v-for="status in availableStatuses"
                            :key="status"
                            @click="updateStatus(status)"
                            :disabled="updating"
                            class="px-4 py-2 text-sm rounded-lg transition-colors"
                            :class="{
                                'bg-primary-600 text-white hover:bg-primary-700': status !== 'cancelled',
                                'bg-red-600 text-white hover:bg-red-700': status === 'cancelled',
                            }"
                        >
                            {{ getStatusLabel(status) }}
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Order Details -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Customer Info -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pelanggan</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-500">Nama</p>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ order.customer?.user?.full_name || 'Guest' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Email</p>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ order.customer?.user?.email || '-' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Telepon</p>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ order.customer?.user?.phone || '-' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Tipe Pesanan</p>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ order.type_label }}
                                    </p>
                                </div>
                            </div>

                            <!-- Address for Delivery -->
                            <div v-if="order.type === 'delivery' && order.address" class="mt-4 pt-4 border-t">
                                <p class="text-sm text-gray-500">Alamat Pengiriman</p>
                                <p class="text-sm font-medium text-gray-900">
                                    {{ order.address.full_address }}
                                </p>
                                <p class="text-sm text-gray-600">
                                    {{ order.address.city }}, {{ order.address.district }}
                                </p>
                            </div>

                            <!-- Table for Dine-in -->
                            <div v-if="order.type === 'dine_in' && order.table" class="mt-4 pt-4 border-t">
                                <p class="text-sm text-gray-500">Meja</p>
                                <p class="text-sm font-medium text-gray-900">
                                    {{ order.table.number }} (Kapasitas: {{ order.table.capacity }})
                                </p>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Item Pesanan</h3>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Menu</th>
                                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Qty</th>
                                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Harga</th>
                                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        <tr v-for="item in order.items" :key="item.id">
                                            <td class="px-4 py-3">
                                                <p class="text-sm font-medium text-gray-900">{{ item.menu?.name || item.menu_name }}</p>
                                                <p v-if="item.variant" class="text-xs text-gray-500">Varian: {{ item.variant }}</p>
                                                <p v-if="item.notes" class="text-xs text-gray-400">Catatan: {{ item.notes }}</p>
                                            </td>
                                            <td class="px-4 py-3 text-center text-sm text-gray-600">
                                                {{ item.quantity }}
                                            </td>
                                            <td class="px-4 py-3 text-right text-sm text-gray-600">
                                                Rp {{ formatPrice(item.price) }}
                                            </td>
                                            <td class="px-4 py-3 text-right text-sm font-semibold text-gray-900">
                                                Rp {{ formatPrice(item.price * item.quantity) }}
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot class="bg-gray-50">
                                        <tr>
                                            <td colspan="3" class="px-4 py-3 text-right text-sm font-medium text-gray-600">
                                                Subtotal
                                            </td>
                                            <td class="px-4 py-3 text-right text-sm font-semibold text-gray-900">
                                                Rp {{ formatPrice(order.subtotal) }}
                                            </td>
                                        </tr>
                                        <tr v-if="order.tax > 0">
                                            <td colspan="3" class="px-4 py-3 text-right text-sm font-medium text-gray-600">
                                                Pajak (11%)
                                            </td>
                                            <td class="px-4 py-3 text-right text-sm font-semibold text-gray-900">
                                                Rp {{ formatPrice(order.tax) }}
                                            </td>
                                        </tr>
                                        <tr v-if="order.delivery_fee > 0">
                                            <td colspan="3" class="px-4 py-3 text-right text-sm font-medium text-gray-600">
                                                Biaya Pengiriman
                                            </td>
                                            <td class="px-4 py-3 text-right text-sm font-semibold text-gray-900">
                                                Rp {{ formatPrice(order.delivery_fee) }}
                                            </td>
                                        </tr>
                                        <tr v-if="order.discount > 0">
                                            <td colspan="3" class="px-4 py-3 text-right text-sm font-medium text-red-600">
                                                Diskon
                                            </td>
                                            <td class="px-4 py-3 text-right text-sm font-semibold text-red-600">
                                                -Rp {{ formatPrice(order.discount) }}
                                            </td>
                                        </tr>
                                        <tr class="border-t-2 border-gray-300">
                                            <td colspan="3" class="px-4 py-3 text-right text-sm font-bold text-gray-900">
                                                Total
                                            </td>
                                            <td class="px-4 py-3 text-right text-sm font-bold text-primary-600">
                                                Rp {{ formatPrice(order.total) }}
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="space-y-6">
                        <!-- Payment Info -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Pembayaran</h3>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-500">Status</p>
                                    <StatusBadge :status="order.payment_status" />
                                </div>
                                <div v-if="order.payment_method">
                                    <p class="text-sm text-gray-500">Metode</p>
                                    <p class="text-sm font-medium text-gray-900">{{ order.payment_method }}</p>
                                </div>
                                <div v-if="order.payments && order.payments.length > 0">
                                    <p class="text-sm text-gray-500">Riwayat Pembayaran</p>
                                    <div class="mt-1 space-y-1">
                                        <div
                                            v-for="payment in order.payments"
                                            :key="payment.id"
                                            class="text-sm"
                                        >
                                            <span class="font-medium">{{ payment.method }}</span>
                                            <span class="text-gray-500">-</span>
                                            <span>Rp {{ formatPrice(payment.amount) }}</span>
                                            <StatusBadge :status="payment.status" class="ml-1" />
                                        </div>
                                    </div>
                                </div>
                                <div v-if="order.promo_code">
                                    <p class="text-sm text-gray-500">Promo</p>
                                    <p class="text-sm font-medium text-primary-600">{{ order.promo_code }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Delivery Info -->
                        <div v-if="order.type === 'delivery' && order.delivery" class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Pengiriman</h3>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-500">Status</p>
                                    <StatusBadge :status="order.delivery.status" />
                                </div>
                                <div v-if="order.delivery.driver_name">
                                    <p class="text-sm text-gray-500">Kurir</p>
                                    <p class="text-sm font-medium text-gray-900">{{ order.delivery.driver_name }}</p>
                                    <p class="text-sm text-gray-600">{{ order.delivery.driver_phone }}</p>
                                </div>
                                <div v-if="order.delivery.estimated_arrival">
                                    <p class="text-sm text-gray-500">Estimasi Tiba</p>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ formatDate(order.delivery.estimated_arrival) }}
                                    </p>
                                </div>
                                <div v-if="order.delivery.rating">
                                    <p class="text-sm text-gray-500">Rating</p>
                                    <div class="flex items-center gap-1">
                                        <span class="text-lg">{{ '⭐'.repeat(order.delivery.rating) }}</span>
                                        <span class="text-sm text-gray-500">({{ order.delivery.rating }}/5)</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div v-if="order.notes" class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Catatan</h3>
                            <p class="text-sm text-gray-600">{{ order.notes }}</p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi</h3>
                            <div class="space-y-2">
                                <button
                                    v-if="order.status !== 'cancelled' && order.status !== 'completed'"
                                    @click="cancelOrder"
                                    :disabled="cancelling"
                                    class="w-full px-4 py-2 text-sm text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors disabled:opacity-50"
                                >
                                    {{ cancelling ? 'Memproses...' : 'Batalkan Pesanan' }}
                                </button>
                                <button
                                    v-if="order.payment_status === 'unpaid'"
                                    @click="markAsPaid"
                                    :disabled="updating"
                                    class="w-full px-4 py-2 text-sm text-white bg-green-600 rounded-lg hover:bg-green-700 transition-colors disabled:opacity-50"
                                >
                                    Tandai Lunas
                                </button>
                                <Link
                                    :href="route('admin.orders.invoice', order.id)"
                                    class="w-full inline-flex justify-center px-4 py-2 text-sm text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors"
                                >
                                    Cetak Invoice
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cancel Modal -->
        <Modal :show="showCancelModal" @close="showCancelModal = false">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Batalkan Pesanan</h3>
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
    </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import StatusBadge from '@/Components/Common/StatusBadge.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import DangerButton from '@/Components/DangerButton.vue';
import Modal from '@/Components/Modal.vue';

const props = defineProps({
    order: {
        type: Object,
        required: true,
    },
    availableStatuses: {
        type: Array,
        default: () => [],
    },
});

const updating = ref(false);
const cancelling = ref(false);
const showCancelModal = ref(false);
const cancelReason = ref('');
const formErrors = ref({});

const statusLabels = {
    pending: 'Menunggu',
    confirmed: 'Dikonfirmasi',
    preparing: 'Dimasak',
    ready: 'Siap',
    delivering: 'Diantar',
    completed: 'Selesai',
    cancelled: 'Dibatalkan',
};

const getStatusLabel = (status) => {
    return statusLabels[status] || status;
};

const updateStatus = (status) => {
    if (!confirm(`Ubah status pesanan menjadi "${getStatusLabel(status)}"?`)) return;

    updating.value = true;
    router.put(
        route('admin.orders.update-status', props.order.id),
        { status },
        {
            preserveScroll: true,
            onFinish: () => {
                updating.value = false;
            },
        }
    );
};

const cancelOrder = () => {
    showCancelModal.value = true;
};

const confirmCancel = () => {
    cancelling.value = true;
    formErrors.value = {};

    router.post(
        route('admin.orders.cancel', props.order.id),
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

const markAsPaid = () => {
    if (!confirm('Tandai pesanan ini sebagai lunas?')) return;

    updating.value = true;
    router.post(
        route('admin.orders.mark-paid', props.order.id),
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                updating.value = false;
            },
        }
    );
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID').format(price || 0);
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>