<template>
    <div class="d-inline-block" :class="wrapperClass">
        <!-- Button with permission check -->
        <button
            v-if="hasPermission || showWhenDenied"
            :type="type"
            :class="buttonClasses"
            :disabled="!hasPermission || disabled"
            @click="handleClick"
            :data-bs-toggle="!hasPermission && tooltipText ? 'tooltip' : undefined"
            :title="!hasPermission ? tooltipText : undefined"
        >
            <i v-if="!hasPermission" class="bi bi-lock me-2"></i>
            <i v-else-if="icon" :class="`bi bi-${icon} me-2`"></i>
            <slot></slot>
        </button>

        <!-- Tooltip for permission denied -->
        <small v-if="!hasPermission && showTooltip" class="text-muted d-block mt-1">
            <i class="bi bi-info-circle me-1"></i>{{ tooltipText }}
        </small>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { can, getPermissionMessage } from '@/helpers/permission';
import { Tooltip } from 'bootstrap';

const props = defineProps({
    permission: {
        type: String,
        required: true
    },
    type: {
        type: String,
        default: 'button'
    },
    variant: {
        type: String,
        default: 'primary' // primary, secondary, success, danger, warning, info
    },
    size: {
        type: String,
        default: 'md', // sm, md, lg
        validator: (value) => ['sm', 'md', 'lg'].includes(value)
    },
    icon: {
        type: String,
        default: null
    },
    disabled: {
        type: Boolean,
        default: false
    },
    showWhenDenied: {
        type: Boolean,
        default: true // Show disabled button when permission denied
    },
    showTooltip: {
        type: Boolean,
        default: false // Show tooltip text below button
    },
    customTooltip: {
        type: String,
        default: null
    },
    outline: {
        type: Boolean,
        default: false
    },
    block: {
        type: Boolean,
        default: false
    },
    wrapperClass: {
        type: String,
        default: ''
    },
    showAlert: {
        type: Boolean,
        default: true // Show alert when clicked without permission
    }
});

const emit = defineEmits(['click', 'permission-denied']);

const buttonRef = ref(null);

const hasPermission = computed(() => {
    return can(props.permission);
});

const tooltipText = computed(() => {
    if (props.customTooltip) {
        return props.customTooltip;
    }
    
    const action = getPermissionMessage(props.permission);
    return `Anda tidak memiliki izin untuk ${action}`;
});

const buttonClasses = computed(() => {
    const classes = ['btn'];
    
    // Variant
    const variant = props.outline ? `btn-outline-${props.variant}` : `btn-${props.variant}`;
    classes.push(variant);
    
    // Size
    if (props.size === 'sm') classes.push('btn-sm');
    if (props.size === 'lg') classes.push('btn-lg');
    
    // Block
    if (props.block) classes.push('w-100');
    
    // Disabled state
    if (!hasPermission.value) {
        classes.push('opacity-75');
    }
    
    return classes.join(' ');
});

const handleClick = (event) => {
    if (!hasPermission.value) {
        event.preventDefault();
        event.stopPropagation();
        
        emit('permission-denied', props.permission);
        
        if (props.showAlert) {
            showPermissionAlert();
        }
        
        return;
    }
    
    emit('click', event);
};

const showPermissionAlert = () => {
    // Create toast notification
    const toastContainer = document.getElementById('toast-container') || createToastContainer();
    
    const toast = document.createElement('div');
    toast.className = 'toast align-items-center text-white bg-warning border-0';
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', 'assertive');
    toast.setAttribute('aria-atomic', 'true');
    
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <strong>🔒 Akses Ditolak</strong><br>
                ${tooltipText.value}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    toastContainer.appendChild(toast);
    
    const bsToast = new window.bootstrap.Toast(toast, {
        autohide: true,
        delay: 4000
    });
    
    bsToast.show();
    
    // Remove toast after hidden
    toast.addEventListener('hidden.bs.toast', () => {
        toast.remove();
    });
};

const createToastContainer = () => {
    const container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'toast-container position-fixed top-0 end-0 p-3';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
};

onMounted(() => {
    // Initialize Bootstrap tooltip if needed
    if (!hasPermission.value && props.showWhenDenied) {
        // Tooltip will be initialized by Bootstrap automatically
    }
});
</script>

<style scoped>
.btn.opacity-75 {
    cursor: not-allowed;
}

.btn.opacity-75:hover {
    opacity: 0.75 !important;
}
</style>
