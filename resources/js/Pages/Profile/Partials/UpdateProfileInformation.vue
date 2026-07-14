<script setup>
import { useForm, usePage } from '@inertiajs/vue3'
import { ref } from 'vue'

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
})

const page = usePage()
const user = page.props.auth.user

const form = useForm({
    name: user.name,
    email: user.email,
})

const verificationLinkSent = ref(false)

const submit = () => {
    form.patch(route('profile.update'), {
        preserveScroll: true,
        onSuccess: () => {
            // Success handled by parent component
        },
    })
}

const sendEmailVerification = () => {
    verificationLinkSent.value = true
}
</script>

<template>
    <form @submit.prevent="submit" class="profile-form">
        <div class="row">
            <!-- Name Field -->
            <div class="col-md-6 mb-3">
                <label for="name" class="form-label fw-semibold">
                    <i class="bi bi-person me-2 text-primary"></i>Full Name
                </label>
                <input
                    id="name"
                    type="text"
                    class="form-control form-control-lg"
                    :class="{ 'is-invalid': form.errors.name }"
                    v-model="form.name"
                    placeholder="Enter your full name"
                    required
                    autocomplete="name"
                >
                <div v-if="form.errors.name" class="invalid-feedback">
                    {{ form.errors.name }}
                </div>
            </div>

            <!-- Email Field -->
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label fw-semibold">
                    <i class="bi bi-envelope me-2 text-primary"></i>Email Address
                </label>
                <input
                    id="email"
                    type="email"
                    class="form-control form-control-lg"
                    :class="{ 'is-invalid': form.errors.email }"
                    v-model="form.email"
                    placeholder="Enter your email address"
                    required
                    autocomplete="username"
                >
                <div v-if="form.errors.email" class="invalid-feedback">
                    {{ form.errors.email }}
                </div>
            </div>
        </div>

        <!-- Email Verification Notice -->
        <div v-if="mustVerifyEmail && user.email_verified_at === null" class="alert alert-warning mb-3">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <div class="flex-grow-1">
                    <strong>Email Verification Required</strong>
                    <p class="mb-0 mt-1 small">
                        Your email address is unverified. Please check your email for a verification link.
                    </p>
                </div>
                <button
                    type="button"
                    class="btn btn-outline-warning btn-sm"
                    @click="sendEmailVerification"
                    :disabled="verificationLinkSent"
                >
                    {{ verificationLinkSent ? 'Sent!' : 'Resend' }}
                </button>
            </div>
        </div>

        <!-- Success Message -->
        <div v-if="status === 'profile-updated'" class="alert alert-success mb-3">
            <i class="bi bi-check-circle me-2"></i>
            Your profile information has been updated successfully.
        </div>

        <!-- Form Actions -->
        <div class="d-flex justify-content-between align-items-center pt-3">
            <div class="form-text text-muted">
                <i class="bi bi-info-circle me-1"></i>
                Make sure your profile information is accurate and up to date.
            </div>
            <div class="d-flex gap-2">
                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    @click="form.reset()"
                    :disabled="form.processing"
                >
                    <i class="bi bi-arrow-clockwise me-1"></i>
                    Reset
                </button>
                <button
                    type="submit"
                    class="btn btn-primary"
                    :class="{ 'opacity-50': form.processing }"
                    :disabled="form.processing"
                >
                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                    <i v-else class="bi bi-check-lg me-1"></i>
                    {{ form.processing ? 'Saving...' : 'Save Changes' }}
                </button>
            </div>
        </div>
    </form>
</template>

<style scoped>
.profile-form {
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

.btn {
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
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

.alert {
    border: none;
    border-radius: 10px;
    padding: 1rem;
    border-left: 4px solid;
}

.alert-warning {
    background-color: #fff3cd;
    border-left-color: #ffc107;
    color: #856404;
}

.alert-success {
    background-color: #d1fae5;
    border-left-color: #10b981;
    color: #065f46;
}

.btn-outline-warning {
    border-color: #ffc107;
    color: #856404;
}

.btn-outline-warning:hover {
    background-color: #ffc107;
    color: #000;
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