<!-- resources/js/Pages/Admin/Categories/Index.vue -->
<template>
    <AuthenticatedLayout>
        <Head title="Manajemen Kategori" />

        <div class="py-6">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Manajemen Kategori</h1>
                        <p class="text-sm text-gray-600">Kelola kategori menu untuk memudahkan pencarian</p>
                    </div>
                    <button
                        @click="showCreateModal = true"
                        class="mt-3 sm:mt-0 inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Tambah Kategori
                    </button>
                </div>

                <!-- Search & Filter -->
                <div class="bg-white rounded-lg shadow p-4 mb-6">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <div class="flex-1">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <input
                                    v-model="searchTerm"
                                    type="text"
                                    class="pl-10 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                    placeholder="Cari kategori..."
                                    @input="handleSearch"
                                />
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <select
                                v-model="filterStatus"
                                class="block w-full sm:w-40 border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                @change="applyFilters"
                            >
                                <option value="">Semua Status</option>
                                <option value="1">Aktif</option>
                                <option value="0">Tidak Aktif</option>
                            </select>
                            <button
                                @click="resetFilters"
                                class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
                            >
                                Reset
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Categories List -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div v-if="loading" class="p-8 text-center">
                        <LoadingSpinner text="Memuat kategori..." />
                    </div>

                    <div v-else-if="filteredCategories.length === 0" class="p-12 text-center">
                        <div class="flex flex-col items-center">
                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p class="text-gray-500 font-medium">Belum ada kategori</p>
                            <p class="text-sm text-gray-400 mt-1">Tambahkan kategori baru untuk mulai mengelompokkan menu</p>
                            <button
                                @click="showCreateModal = true"
                                class="mt-4 inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                Tambah Kategori
                            </button>
                        </div>
                    </div>

                    <div v-else>
                        <!-- Category Grid -->
                        <div class="p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div
                                v-for="category in filteredCategories"
                                :key="category.id"
                                class="group relative bg-gray-50 rounded-lg p-4 hover:shadow-md transition-all cursor-move"
                                draggable="true"
                                @dragstart="dragStart($event, category)"
                                @dragend="dragEnd"
                                @dragover.prevent
                                @drop="drop($event, category)"
                            >
                                <!-- Drag Handle -->
                                <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M7 2a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM7 8a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM7 14a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM13 2a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM13 8a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM13 14a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>
                                    </svg>
                                </div>

                                <!-- Content -->
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-full bg-primary-100 flex items-center justify-center text-2xl">
                                        {{ category.icon || '📁' }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-sm font-medium text-gray-900 truncate">
                                            {{ category.name }}
                                        </h3>
                                        <p class="text-xs text-gray-500">
                                            {{ category.menus_count || 0 }} menu
                                        </p>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="mt-3 flex items-center justify-between pt-3 border-t border-gray-200">
                                    <StatusBadge :status="category.is_active ? 'active' : 'inactive'" />
                                    <div class="flex items-center gap-1">
                                        <button
                                            @click="toggleStatus(category)"
                                            class="p-1 rounded hover:bg-gray-200 transition-colors"
                                            :title="category.is_active ? 'Nonaktifkan' : 'Aktifkan'"
                                        >
                                            <svg
                                                v-if="category.is_active"
                                                class="w-4 h-4 text-green-500"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            <svg
                                                v-else
                                                class="w-4 h-4 text-red-500"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                        <button
                                            @click="editCategory(category)"
                                            class="p-1 rounded hover:bg-gray-200 transition-colors"
                                            title="Edit"
                                        >
                                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                        <button
                                            @click="deleteCategory(category)"
                                            class="p-1 rounded hover:bg-gray-200 transition-colors"
                                            title="Hapus"
                                        >
                                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Drag & Drop Info -->
                        <div class="px-4 py-2 bg-gray-50 border-t border-gray-200 text-xs text-gray-500 text-center">
                            💡 Seret dan lepas untuk mengatur urutan kategori
                        </div>
                    </div>
                </div>

                <!-- Create Modal -->
                <Modal :show="showCreateModal" @close="showCreateModal = false">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Tambah Kategori</h3>
                        <form @submit.prevent="createCategory">
                            <div class="mb-4">
                                <InputLabel for="name" value="Nama Kategori" />
                                <TextInput
                                    id="name"
                                    v-model="newCategory.name"
                                    type="text"
                                    class="mt-1 block w-full"
                                    required
                                    placeholder="Masukkan nama kategori"
                                />
                                <InputError :message="formErrors.name" class="mt-1" />
                            </div>
                            <div class="mb-4">
                                <InputLabel for="icon" value="Ikon" />
                                <TextInput
                                    id="icon"
                                    v-model="newCategory.icon"
                                    type="text"
                                    class="mt-1 block w-full"
                                    placeholder="🍕"
                                />
                                <p class="mt-1 text-xs text-gray-500">Masukkan emoji atau ikon untuk kategori</p>
                            </div>
                            <div class="flex items-center justify-end gap-3">
                                <button
                                    type="button"
                                    @click="showCreateModal = false"
                                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
                                >
                                    Batal
                                </button>
                                <PrimaryButton :disabled="creating">
                                    {{ creating ? 'Menyimpan...' : 'Simpan' }}
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </Modal>

                <!-- Edit Modal -->
                <Modal :show="showEditModal" @close="showEditModal = false">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Edit Kategori</h3>
                        <form @submit.prevent="updateCategory">
                            <div class="mb-4">
                                <InputLabel for="edit_name" value="Nama Kategori" />
                                <TextInput
                                    id="edit_name"
                                    v-model="editCategoryData.name"
                                    type="text"
                                    class="mt-1 block w-full"
                                    required
                                />
                                <InputError :message="formErrors.name" class="mt-1" />
                            </div>
                            <div class="mb-4">
                                <InputLabel for="edit_icon" value="Ikon" />
                                <TextInput
                                    id="edit_icon"
                                    v-model="editCategoryData.icon"
                                    type="text"
                                    class="mt-1 block w-full"
                                    placeholder="🍕"
                                />
                                <p class="mt-1 text-xs text-gray-500">Masukkan emoji atau ikon untuk kategori</p>
                            </div>
                            <div class="flex items-center justify-end gap-3">
                                <button
                                    type="button"
                                    @click="showEditModal = false"
                                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
                                >
                                    Batal
                                </button>
                                <PrimaryButton :disabled="updating">
                                    {{ updating ? 'Menyimpan...' : 'Update' }}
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
import { ref, computed, onMounted } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import Modal from '@/Components/Modal.vue';
import StatusBadge from '@/Components/Common/StatusBadge.vue';
import LoadingSpinner from '@/Components/Common/LoadingSpinner.vue';

const props = defineProps({
    categories: {
        type: Array,
        default: () => [],
    },
});

// State
const loading = ref(false);
const searchTerm = ref('');
const filterStatus = ref('');
const showCreateModal = ref(false);
const showEditModal = ref(false);
const creating = ref(false);
const updating = ref(false);
const formErrors = ref({});

const newCategory = ref({
    name: '',
    icon: '',
});

const editCategoryData = ref({
    id: null,
    name: '',
    icon: '',
});

const dragData = ref(null);

// Computed
const filteredCategories = computed(() => {
    let items = [...props.categories];

    // Filter by search
    if (searchTerm.value) {
        const search = searchTerm.value.toLowerCase();
        items = items.filter(cat => 
            cat.name.toLowerCase().includes(search)
        );
    }

    // Filter by status
    if (filterStatus.value !== '') {
        items = items.filter(cat => 
            cat.is_active === (filterStatus.value === '1')
        );
    }

    return items;
});

// Methods
const handleSearch = () => {
    // Search akan diupdate secara real-time melalui computed
};

const applyFilters = () => {
    // Filters akan diupdate secara real-time melalui computed
};

const resetFilters = () => {
    searchTerm.value = '';
    filterStatus.value = '';
};

const createCategory = async () => {
    creating.value = true;
    formErrors.value = {};

    try {
        await router.post(route('admin.categories.store'), newCategory.value, {
            preserveScroll: true,
            onSuccess: () => {
                showCreateModal.value = false;
                newCategory.value = { name: '', icon: '' };
            },
            onError: (errors) => {
                formErrors.value = errors;
            },
        });
    } finally {
        creating.value = false;
    }
};

const editCategory = (category) => {
    editCategoryData.value = {
        id: category.id,
        name: category.name,
        icon: category.icon || '',
    };
    showEditModal.value = true;
};

const updateCategory = async () => {
    updating.value = true;
    formErrors.value = {};

    try {
        await router.put(
            route('admin.categories.update', editCategoryData.value.id),
            {
                name: editCategoryData.value.name,
                icon: editCategoryData.value.icon,
            },
            {
                preserveScroll: true,
                onSuccess: () => {
                    showEditModal.value = false;
                },
                onError: (errors) => {
                    formErrors.value = errors;
                },
            }
        );
    } finally {
        updating.value = false;
    }
};

const deleteCategory = (category) => {
    if (!confirm(`Apakah Anda yakin ingin menghapus kategori "${category.name}"?`)) {
        return;
    }

    router.delete(route('admin.categories.destroy', category.id), {
        preserveScroll: true,
    });
};

const toggleStatus = (category) => {
    router.post(route('admin.categories.toggle-status', category.id), {}, {
        preserveScroll: true,
    });
};

// Drag & Drop
const dragStart = (event, category) => {
    dragData.value = category;
    event.dataTransfer.effectAllowed = 'move';
};

const dragEnd = () => {
    dragData.value = null;
};

const drop = (event, targetCategory) => {
    event.preventDefault();
    if (!dragData.value || dragData.value.id === targetCategory.id) return;

    const categories = [...props.categories];
    const fromIndex = categories.findIndex(c => c.id === dragData.value.id);
    const toIndex = categories.findIndex(c => c.id === targetCategory.id);

    if (fromIndex === -1 || toIndex === -1) return;

    // Reorder
    const [removed] = categories.splice(fromIndex, 1);
    categories.splice(toIndex, 0, removed);

    // Update order
    const orderedData = categories.map((cat, index) => ({
        id: cat.id,
        order: index,
    }));

    router.post(route('admin.categories.reorder'), { categories: orderedData }, {
        preserveScroll: true,
    });
};

// Mounted
onMounted(() => {
    // Initialize if needed
});
</script>