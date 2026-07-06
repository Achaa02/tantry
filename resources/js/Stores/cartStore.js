// resources/js/Stores/cartStore.js

import { defineStore } from 'pinia';
import { ref, computed } from 'vue';

export const useCartStore = defineStore('cart', () => {
    // State
    const items = ref([]);
    const type = ref('dine_in'); // dine_in, takeaway, delivery
    const addressId = ref(null);
    const promoCode = ref(null);
    const notes = ref('');
    const discountAmount = ref(0);

    // Getters
    const totalItems = computed(() => {
        return items.value.reduce((sum, item) => sum + item.quantity, 0);
    });

    const subtotal = computed(() => {
        return items.value.reduce((sum, item) => {
            const itemTotal = (item.price || 0) * item.quantity;
            return sum + itemTotal;
        }, 0);
    });

    const tax = computed(() => {
        return subtotal.value * 0.11; // 11% tax
    });

    const deliveryFee = computed(() => {
        return type.value === 'delivery' ? 15000 : 0;
    });

    const serviceCharge = computed(() => {
        return type.value === 'dine_in' ? 5000 : 0;
    });

    const total = computed(() => {
        return subtotal.value + tax.value + deliveryFee.value + serviceCharge.value - discountAmount.value;
    });

    const itemCount = computed(() => {
        return items.value.reduce((sum, item) => sum + item.quantity, 0);
    });

    const isEmpty = computed(() => {
        return items.value.length === 0;
    });

    // Actions
    function addItem(item) {
        const existing = items.value.find(i => i.menu_id === item.menu_id);
        if (existing) {
            existing.quantity += item.quantity || 1;
        } else {
            items.value.push({
                ...item,
                quantity: item.quantity || 1,
            });
        }
        // Save to localStorage
        saveToLocalStorage();
    }

    function removeItem(menuId) {
        const index = items.value.findIndex(i => i.menu_id === menuId);
        if (index !== -1) {
            items.value.splice(index, 1);
            saveToLocalStorage();
        }
    }

    function updateQuantity(menuId, quantity) {
        const item = items.value.find(i => i.menu_id === menuId);
        if (item) {
            if (quantity <= 0) {
                removeItem(menuId);
            } else {
                item.quantity = quantity;
                saveToLocalStorage();
            }
        }
    }

    function clearCart() {
        items.value = [];
        promoCode.value = null;
        discountAmount.value = 0;
        notes.value = '';
        saveToLocalStorage();
    }

    function setType(newType) {
        type.value = newType;
        saveToLocalStorage();
    }

    function setAddress(addressIdValue) {
        addressId.value = addressIdValue;
        saveToLocalStorage();
    }

    function setPromo(code) {
        promoCode.value = code;
        saveToLocalStorage();
    }

    function applyDiscount(amount) {
        discountAmount.value = amount;
        saveToLocalStorage();
    }

    function setNotes(notesText) {
        notes.value = notesText;
        saveToLocalStorage();
    }

    // Local Storage
    function saveToLocalStorage() {
        try {
            const cartData = {
                items: items.value,
                type: type.value,
                addressId: addressId.value,
                promoCode: promoCode.value,
                notes: notes.value,
                discountAmount: discountAmount.value,
            };
            localStorage.setItem('ropizzumah_cart', JSON.stringify(cartData));
        } catch (error) {
            console.error('Error saving cart to localStorage:', error);
        }
    }

    function loadFromLocalStorage() {
        try {
            const saved = localStorage.getItem('ropizzumah_cart');
            if (saved) {
                const cartData = JSON.parse(saved);
                items.value = cartData.items || [];
                type.value = cartData.type || 'dine_in';
                addressId.value = cartData.addressId || null;
                promoCode.value = cartData.promoCode || null;
                notes.value = cartData.notes || '';
                discountAmount.value = cartData.discountAmount || 0;
            }
        } catch (error) {
            console.error('Error loading cart from localStorage:', error);
        }
    }

    // Load cart data on store initialization
    loadFromLocalStorage();

    // Return all state and actions
    return {
        // State
        items,
        type,
        addressId,
        promoCode,
        notes,
        discountAmount,
        
        // Getters
        totalItems,
        subtotal,
        tax,
        deliveryFee,
        serviceCharge,
        total,
        itemCount,
        isEmpty,
        
        // Actions
        addItem,
        removeItem,
        updateQuantity,
        clearCart,
        setType,
        setAddress,
        setPromo,
        applyDiscount,
        setNotes,
        saveToLocalStorage,
        loadFromLocalStorage,
    };
});