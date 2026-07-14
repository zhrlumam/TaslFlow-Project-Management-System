<template>
    <div v-if="show" :class="alertClasses" role="alert">
        <!-- Icon -->
        <div class="flex-shrink-0">
            <span v-if="type === 'warning'" class="fs-4">⚠️</span>
            <span v-else-if="type === 'danger'" class="fs-4">🔒</span>
            <span v-else class="fs-4">ℹ️</span>
        </div>

        <!-- Content -->
        <div class="ms-3 flex-grow-1">
            <h5 v-if="title" class="alert-heading mb-1">{{ title }}</h5>
            <p class="mb-0">{{ message }}</p>
            
            <p v-if="permission" class="mb-0 mt-2 small">
                <strong>Missing Permission:</strong> <code>{{ permission }}</code>
            </p>

            <p v-if="contactAdmin" class="mb-0 mt-2 small text-muted">
                Hubungi Administrator jika membutuhkan akses.
            </p>

            <!-- Actions -->
            <div v-if="showAction" class="mt-3">
                <button
                    v-if="actionType === 'back'"
                    @click="goBack"
                    class="btn btn-sm"
                    :class="actionButtonClass"
                >
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </button>
                
                <button
                    v-else-if="actionType === 'dashboard'"
                    @click="goToDashboard"
                    class="btn btn-sm"
                    :class="actionButtonClass"
                >
                    <i class="bi bi-house me-1"></i> Dashboard
                </button>
                
                <button
                    v-else-if="actionType === 'close'"
                    @click="close"
                    class="btn btn-sm"
                    :class="actionButtonClass"
                >
                    Tutup
                </button>
            </div>
        </div>

        <!-- Close button -->
        <button
            v-if="dismissible"
            type="button"
            class="btn-close"
            @click="close"
            aria-label="Close"
        ></button>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    type: {
        type: String,
        default: 'warning', // warning, danger, info
        validator: (value) => ['warning', 'danger', 'info'].includes(value)
    },
    title: {
        type: String,
        default: null
    },
    message: {
        type: String,
        required: true
    },
    permission: {
        type: String,
        default: null
    },
    contactAdmin: {
        type: Boolean,
        default: true
    },
    dismissible: {
        type: Boolean,
        default: false
    },
    showAction: {
        type: Boolean,
        default: false
    },
    actionType: {
        type: String,
        default: 'back', // back, dashboard, close
        validator: (value) => ['back', 'dashboard', 'close'].includes(value)
    },
    fullPage: {
        type: Boolean,
        default: false
    }
});

const show = ref(true);

const alertClasses = computed(() => {
    const baseClasses = ['alert', 'd-flex', 'align-items-start'];
    
    if (props.dismissible) {
        baseClasses.push('alert-dismissible', 'fade', 'show');
    }

    if (props.fullPage) {
        baseClasses.push('border-0', 'shadow-lg', 'rounded-3');
    }

    // Type-specific classes
    if (props.type === 'warning') {
        baseClasses.push('alert-warning', 'border-warning');
    } else if (props.type === 'danger') {
        baseClasses.push('alert-danger', 'border-danger');
    } else {
        baseClasses.push('alert-info', 'border-info');
    }

    return baseClasses.join(' ');
});

const actionButtonClass = computed(() => {
    if (props.type === 'warning') return 'btn-warning';
    if (props.type === 'danger') return 'btn-danger';
    return 'btn-info';
});

const close = () => {
    show.value = false;
};

const goBack = () => {
    window.history.back();
};

const goToDashboard = () => {
    router.visit('/dashboard');
};
</script>

<style scoped>
.alert {
    animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

code {
    background-color: rgba(0, 0, 0, 0.05);
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 0.875rem;
}
</style>
