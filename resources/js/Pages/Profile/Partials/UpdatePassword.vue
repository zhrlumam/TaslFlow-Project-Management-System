<script setup>
import { useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
})

const showCurrentPassword = ref(false)
const showNewPassword = ref(false)
const showConfirmPassword = ref(false)

const submit = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation')
            }
            if (form.errors.current_password) {
                form.reset('current_password')
            }
        },
    })
}

const toggleCurrentPassword = () => {
    showCurrentPassword.value = !showCurrentPassword.value
}

const toggleNewPassword = () => {
    showNewPassword.value = !showNewPassword.value
}

const toggleConfirmPassword = () => {
    showConfirmPassword.value = !showConfirmPassword.value
}
</script>

<template>
    <form @submit.prevent="submit" class="password-form">
        <div class="mb-4">
            <h6 class="text-muted mb-3">
                <i class="bi bi-info-circle me-2"></i>
                Ensure your account is using a long, random password to stay secure.
            </h6>
        </div>

        <!-- Current Password -->
        <div class="mb-3">
            <label for="current_password" class="form-label fw-semibold">
                <i class="bi bi-lock me-2 text-primary"></i>Current Password
            </label>
            <div class="input-group">
                <input
                    id="current_password"
                    :type="showCurrentPassword ? 'text' : 'password'"
                    class="form-control form-control-lg"
                    :class="{ 'is-invalid': form.errors.current_password }"
                    v-model="form.current_password"
                    placeholder="Enter your current password"
                    required
                    autocomplete="current-password"
                >
                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    @click="toggleCurrentPassword"
                >
                    <i :class="showCurrentPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                </button>
            </div>
            <div v-if="form.errors.current_password" class="invalid-feedback d-block">
                {{ form.errors.current_password }}
            </div>
        </div>

        <!-- New Password -->
        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">
                <i class="bi bi-key me-2 text-primary"></i>New Password
            </label>
            <div class="input-group">
                <input
                    id="password"
                    :type="showNewPassword ? 'text' : 'password'"
                    class="form-control form-control-lg"
                    :class="{ 'is-invalid': form.errors.password }"
                    v-model="form.password"
                    placeholder="Create a strong password"
                    required
                    autocomplete="new-password"
                >
                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    @click="toggleNewPassword"
                >
                    <i :class="showNewPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                </button>
            </div>
            <div v-if="form.errors.password" class="invalid-feedback d-block">
                {{ form.errors.password }}
            </div>
            <!-- Password Strength Indicator -->
            <div class="password-strength mt-2">
                <div class="small text-muted">Password strength:</div>
                <div class="progress mt-1" style="height: 4px;">
                    <div 
                        class="progress-bar"
                        :class="{
                            'bg-danger': form.password.length < 6,
                            'bg-warning': form.password.length >= 6 && form.password.length < 8,
                            'bg-success': form.password.length >= 8
                        }"
                        :style="{ width: Math.min((form.password.length / 8) * 100, 100) + '%' }"
                    ></div>
                </div>
                <div class="small text-muted mt-1">
                    <span v-if="form.password.length < 6">Weak</span>
                    <span v-else-if="form.password.length < 8">Fair</span>
                    <span v-else class="text-success">Strong</span>
                </div>
            </div>
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold">
                <i class="bi bi-shield-check me-2 text-primary"></i>Confirm New Password
            </label>
            <div class="input-group">
                <input
                    id="password_confirmation"
                    :type="showConfirmPassword ? 'text' : 'password'"
                    class="form-control form-control-lg"
                    :class="{ 'is-invalid': form.errors.password_confirmation }"
                    v-model="form.password_confirmation"
                    placeholder="Confirm your new password"
                    required
                    autocomplete="new-password"
                >
                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    @click="toggleConfirmPassword"
                >
                    <i :class="showConfirmPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                </button>
            </div>
            <div v-if="form.errors.password_confirmation" class="invalid-feedback d-block">
                {{ form.errors.password_confirmation }}
            </div>
        </div>

        <!-- Form Actions -->
        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
            <div class="form-text text-muted">
                <i class="bi bi-shield-lock me-1"></i>
                Your password will be encrypted and stored securely.
            </div>
            <div class="d-flex gap-2">
                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    @click="form.reset()"
                    :disabled="form.processing"
                >
                    <i class="bi bi-x-lg me-1"></i>
                    Cancel
                </button>
                <button
                    type="submit"
                    class="btn btn-success"
                    :class="{ 'opacity-50': form.processing }"
                    :disabled="form.processing"
                >
                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                    <i v-else class="bi bi-shield-check me-1"></i>
                    {{ form.processing ? 'Updating...' : 'Update Password' }}
                </button>
            </div>
        </div>
    </form>
</template>

<style scoped>
.password-form {
    position: relative;
}

.form-label {
    color: #495057;
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
}

.form-control-lg {
    padding: 0.75rem 1rem;
    font-size: 1rem;
    border-radius: 10px;
    border: 2px solid #e2e8f0;
    transition: all 0.3s ease;
}

.form-control-lg:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.form-control-lg::placeholder {
    color: #a0aec0;
}

.input-group .btn {
    border-radius: 0 10px 10px 0;
    border: 2px solid #e2e8f0;
    border-left: none;
}

.input-group .btn:focus {
    border-color: #667eea;
}

.btn {
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border: none;
}

.btn-success:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}

.btn-outline-secondary {
    border-color: #e2e8f0;
    color: #6c757d;
}

.btn-outline-secondary:hover {
    background-color: #f8f9fa;
    border-color: #e2e8f0;
    color: #495057;
}

.password-strength .progress {
    border-radius: 2px;
}

.progress-bar {
    transition: all 0.3s ease;
}

.spinner-border-sm {
    width: 1rem;
    height: 1rem;
}

@media (max-width: 767.98px) {
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 1rem;
    }
    
    .form-text {
        text-align: center;
    }
    
    .d-flex.gap-2 {
        justify-content: center;
    }
}
</style>