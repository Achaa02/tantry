<!-- resources/js/Components/Admin/MenuForm.vue -->
<template>
    <form @submit.prevent="submit" class="space-y-6">
        <!-- Basic Information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <InputLabel for="name" value="Nama Menu" />
                <TextInput
                    id="name"
                    v-model="form.name"
                    type="text"
                    class="mt-1 block w-full"
                    required
                />
                <InputError :message="form.errors.name" class="mt-1" />
            </div>

            <div>
                <InputLabel for="category_id" value="Kategori" />
                <select
                    id="category_id"
                    v-model="form.category_id"
                    class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm"
                    required
                >
                    <option value="">Pilih Kategori</option>
                    <option
                        v-for="category in categories"
                        :key="category.id"
                        :value="category.id"
                    >
                        {{ category.name }}
                    </option>
                </select>
                <InputError :message="form.errors.category_id" class="mt-1" />
            </div>
        </div>

        <!-- Description -->
        <div>
            <InputLabel for="description" value="Deskripsi" />
            <textarea
                id="description"
                v-model="form.description"
                rows="3"
                class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm"
                placeholder="Deskripsi menu..."
            />
            <InputError :message="form.errors.description" class="mt-1" />
        </div>

        <!-- Pricing -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <InputLabel for="price" value="Harga" />
                <div class="relative mt-1">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">Rp</span>
                    <TextInput
                        id="price"
                        v-model="form.price"
                        type="number"
                        class="pl-10 block w-full"
                        required
                        min="0"
                        step="1000"
                    />
                </div>
                <InputError :message="form.errors.price" class="mt-1" />
            </div>

            <div>
                <InputLabel for="discount_price" value="Harga Diskon" />
                <div class="relative mt-1">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">Rp</span>
                    <TextInput
                        id="discount_price"
                        v-model="form.discount_price"
                        type="number"
                        class="pl-10 block w-full"
                        min="0"
                        step="1000"
                    />
                </div>
                <InputError :message="form.errors.discount_price" class="mt-1" />
                <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak ada diskon</p>
            </div>
        </div>

        <!-- Stock & Preparation -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <InputLabel for="stock" value="Stok" />
                <TextInput
                    id="stock"
                    v-model="form.stock"
                    type="number"
                    class="mt-1 block w-full"
                    required
                    min="0"
                />
                <InputError :message="form.errors.stock" class="mt-1" />
            </div>

            <div>
                <InputLabel for="prep_time" value="Waktu Persiapan (menit)" />
                <TextInput
                    id="prep_time"
                    v-model="form.prep_time"
                    type="number"
                    class="mt-1 block w-full"
                    required
                    min="1"
                    max="120"
                />
                <InputError :message="form.errors.prep_time" class="mt-1" />
            </div>
        </div>

        <!-- Variant & Image -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <InputLabel for="variant" value="Varian" />
                <TextInput
                    id="variant"
                    v-model="form.variant"
                    type="text"
                    class="mt-1 block w-full"
                    placeholder="Regular, Large, Extra Large"
                />
                <InputError :message="form.errors.variant" class="mt-1" />
            </div>

            <div>
                <InputLabel for="image" value="Gambar" />
                <input
                    id="image"
                    ref="imageInput"
                    type="file"
                    accept="image/*"
                    class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100"
                    @change="handleImageUpload"
                />
                <InputError :message="form.errors.image" class="mt-1" />
                <div v-if="previewImage || menu?.image" class="mt-2">
                    <img
                        :src="previewImage || (menu?.image ? `/storage/${menu.image}` : null)"
                        alt="Preview"
                        class="w-32 h-32 object-cover rounded-lg border"
                    />
                </div>
            </div>
        </div>

        <!-- Status Options -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <label class="flex items-center">
                <input
                    v-model="form.is_available"
                    type="checkbox"
                    class="rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500"
                >
                <span class="ml-2 text-sm text-gray-700">Tersedia</span>
            </label>
            <label class="flex items-center">
                <input
                    v-model="form.is_featured"
                    type="checkbox"
                    class="rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500"
                >
                <span class="ml-2 text-sm text-gray-700">Unggulan</span>
            </label>
            <label class="flex items-center">
                <input
                    v-model="form.is_popular"
                    type="checkbox"
                    class="rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500"
                >
                <span class="ml-2 text-sm text-gray-700">Populer</span>
            </label>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center justify-end gap-3 pt-6 border-t">
            <button
                type="button"
                @click="$emit('cancel')"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
            >
                Batal
            </button>
            <PrimaryButton :disabled="form.processing">
                {{ menu ? 'Update Menu' : 'Simpan Menu' }}
            </PrimaryButton>
        </div>
    </form>
</template>

<script setup>
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    menu: {
        type: Object,
        default: null,
    },
    categories: {
        type: Array,
        required: true,
    },
});

const emit = defineEmits(['submit', 'cancel']);

const form = useForm({
    name: props.menu?.name || '',
    category_id: props.menu?.category_id || '',
    description: props.menu?.description || '',
    price: props.menu?.price || '',
    discount_price: props.menu?.discount_price || '',
    stock: props.menu?.stock || 0,
    prep_time: props.menu?.prep_time || 15,
    variant: props.menu?.variant || '',
    is_available: props.menu?.is_available ?? true,
    is_featured: props.menu?.is_featured ?? false,
    is_popular: props.menu?.is_popular ?? false,
    image: null,
});

const imageInput = ref(null);
const previewImage = ref(null);

const handleImageUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.image = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImage.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const submit = () => {
    const data = new FormData();
    Object.keys(form.data()).forEach(key => {
        if (form[key] !== null && form[key] !== undefined) {
            data.append(key, form[key]);
        }
    });

    if (props.menu) {
        data.append('_method', 'PUT');
        emit('submit', data);
    } else {
        emit('submit', data);
    }
};
</script>