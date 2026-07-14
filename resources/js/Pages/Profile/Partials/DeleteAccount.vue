<script setup>
import { useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

const form = useForm({
    password: '',
})

const confirmingUserDeletion = ref(false)
const showPassword = ref(false)

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true
}

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => {
            if (form.errors.password) {
                form.reset('password')
            }
        },
        onFinish: () => form.reset(),
    })
}

const closeModal = () => {
    confirmingUserDeletion.value = false
    form.reset()
}

const togglePassword = () => {
    showPassword.value = !showPassword.value
}
</script>

<template>
    <div class="delete-account">
        <div class="mb-4">
            <h5 class="text-danger mb-3">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Delete Account
            </h5>
            <p class="text-muted">
                Once your account is deleted, all of its resources and data will be permanently deleted. 
                Before deleting your account, please download any data or information that you wish to retain.
            </p>
        </div>

        <!-- Warning List -->
        <div class="alert alert-danger mb-4">
            <h6 class="alert-heading">
                <i class="bi bi-exclamation-diamond me-2"></i>
                This action will permanently:
            </h6>
            <ul class="mb-0 mt-3">
                <li>Delete your user account and profile</li>
                <li>Remove all your projects and tasks</li>
                <li>Delete all associated files and data</li>
                <li>Remove you from all team collaborations</li>
                <li>Cancel any active subscriptions</li>
            </ul>
        </div>

        <!-- Delete Button -->
        <div class="text-center">
            <button
                type="button"
                class="btn btn-danger btn-lg"
                @click="confirmUserDeletion"
            >
                <i class="bi bi-trash me-2"></i>
                Delete Account
            </button>
        </div>

        <!-- Confirmation Modal -->
        <div 
            v-if="confirmingUserDeletion" 
            class="modal show d-block" 
            style="background-color: rgba(0, 0, 0, 0.5);"
            @click.self="closeModal"
        >
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header border-0 bg-danger text-white">
                        <h5 class="modal-title">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Confirm Account Deletion
                        </h5>
                        <button 
                            type="button" 
                            class="btn-close btn-close-white" 
                            @click="closeModal"
                        ></button>
                    </div>
                    
                    <div class="modal-body p-4">
                        <div class="text-center mb-4">
                            <div class="deletion-icon mb-3">
                                <i class="bi bi-exclamation-triangle-fill text-danger"></i>
                            </div>
                            <h6 class="text-danger fw-bold">This action cannot be undone!</h6>
                            <p class="text-muted">
                                Are you sure you want to delete your account? 
                                All of your data will be permanently removed from our servers forever.
                            </p>
                        </div>

                        <form @submit.prevent="deleteUser">
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">
                                    <i class="bi bi-lock me-2 text-danger"></i>
                                    Confirm with your password:
                                </label>
                                <div class="input-group">
                                    <input
                                        id="password"
                                        :type="showPassword ? 'text' : 'password'"
                                        class="form-control form-control-lg"
                                        :class="{ 'is-invalid': form.errors.password }"
                                        v-model="form.password"
                                        placeholder="Enter your password to confirm"
                                        required
                                        autocomplete="current-password"
                                    >
                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary"
                                        @click="togglePassword"
                                    >
                                        <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                                    </button>
                                </div>
                                <div v-if="form.errors.password" class="invalid-feedback d-block">
                                    {{ form.errors.password }}
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button
                                    type="button"
                                    class="btn btn-secondary me-md-2"
                                    @click="closeModal"
                                    :disabled="form.processing"
                                >
                                    <i class="bi bi-x-lg me-1"></i>
                                    Cancel
                                </button>
                                <button
                                    type="submit"
                                    class="btn btn-danger"
                                    :class="{ 'opacity-50': form.processing }"
                                    :disabled="form.processing"
                                >
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    <i v-else class="bi bi-trash me-1"></i>
                                    {{ form.processing ? 'Deleting...' : 'Yes, Delete My Account' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.delete-account {
    position: relative;
}

.alert-danger {
    border: none;
    border-radius: 10px;
    border-left: 4px solid #dc3545;
    background-color: #f8d7da;
    color: #721c24;
}

.alert-heading {
    color: #721c24;
    font-weight: 600;
}

.btn-danger {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    border: none;
    border-radius: 10px;
    padding: 0.75rem 2rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 15px rgba(220, 53, 69, 0.3);
}

.modal-content {
    border-radius: 15px;
    overflow: hidden;
}

.modal-header {
    padding: 1.5rem;
}

.modal-body {
    padding: 2rem;
}

.deletion-icon i {
    font-size: 4rem;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1);
    }
    100% {
        transform: scale(1);
    }
}

.form-control-lg {
    padding: 0.75rem 1rem;
    font-size: 1rem;
    border-radius: 10px;
    border: 2px solid #e2e8f0;
    transition: all 0.3s ease;
}

.form-control-lg:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.form-control-lg::placeholder {
    color: #a0aec0;
}

.input-group .btn {
    border-radius: 0 10px 10px 0;
    border: 2px solid #e2e8f0;
    border-left: none;
}

.btn-secondary {
    background-color: #6c757d;
    border: none;
    border-radius: 8px;
}

.btn-secondary:hover {
    background-color: #5c636a;
}

.spinner-border-sm {
    width: 1rem;
    height: 1rem;
}

.form-label {
    color: #495057;
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
}

@media (max-width: 767.98px) {
    .modal-body {
        padding: 1.5rem;
    }
    
    .deletion-icon i {
        font-size: 3rem;
    }
    
    .d-grid.gap-2.d-md-flex {
        gap: 0.5rem !important;
    }
}
</style>