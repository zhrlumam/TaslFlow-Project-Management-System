<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
})

const showPassword = ref(false)
const showPasswordConfirmation = ref(false)

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    })
}

const togglePasswordVisibility = () => {
    showPassword.value = !showPassword.value
}

const togglePasswordConfirmationVisibility = () => {
    showPasswordConfirmation.value = !showPasswordConfirmation.value
}</script>

<template>
    <Head title="Register - TaskFlow" />

    <div class="register-page min-vh-100 d-flex">
        <!-- Left Side - Branding -->
        <div class="register-branding col-lg-5 d-none d-lg-flex">
            <div class="branding-content">
                <div class="brand-logo mb-4">
                    <i class="bi bi-check2-circle brand-icon"></i>
                    <h2 class="brand-name">TaskFlow</h2>
                </div>
                <h3 class="brand-tagline mb-4">Join TaskFlow Today</h3>
                <p class="brand-description">
                    Bergabunglah dengan ribuan tim yang sudah merasakan kemudahan mengelola proyek dengan TaskFlow.
                </p>
                <div class="stats-grid mt-5">
                    <div class="stat-item">
                        <div class="stat-number">10K+</div>
                        <div class="stat-label">Active Users</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">50K+</div>
                        <div class="stat-label">Projects Managed</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">99.9%</div>
                        <div class="stat-label">Uptime</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Support</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Register Form -->
        <div class="register-form-section col-lg-7 d-flex align-items-center">
            <div class="container-fluid px-4 px-lg-5">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-9 col-xl-7">
                        <!-- Mobile Brand -->
                        <div class="mobile-brand d-lg-none text-center mb-4">
                            <Link href="/" class="text-decoration-none">
                                <i class="bi bi-check2-circle text-primary" style="font-size: 3rem;"></i>
                                <h3 class="text-primary fw-bold mt-2">TaskFlow</h3>
                            </Link>
                        </div>

                        <!-- Register Card -->
                        <div class="register-card">
                            <div class="register-header text-center mb-4">
                                <h1 class="register-title">Create Account</h1>
                                <p class="register-subtitle text-muted">Start managing your projects efficiently today</p>
                            </div>

                            <!-- Register Form -->
                            <form @submit.prevent="submit" class="register-form">
                                <!-- Name Field -->
                                <div class="mb-3">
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
                                        autofocus
                                        autocomplete="name"
                                    >
                                    <div v-if="form.errors.name" class="invalid-feedback">
                                        {{ form.errors.name }}
                                    </div>
                                </div>

                                <!-- Email Field -->
                                <div class="mb-3">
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

                                <!-- Password Field -->
                                <div class="mb-3">
                                    <label for="password" class="form-label fw-semibold">
                                        <i class="bi bi-lock me-2 text-primary"></i>Password
                                    </label>
                                    <div class="input-group">
                                        <input
                                            id="password"
                                            :type="showPassword ? 'text' : 'password'"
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
                                            @click="togglePasswordVisibility"
                                        >
                                            <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                                        </button>
                                    </div>
                                    <div v-if="form.errors.password" class="invalid-feedback d-block">
                                        {{ form.errors.password }}
                                    </div>
                                </div>

                                <!-- Password Confirmation Field -->
                                <div class="mb-4">
                                    <label for="password_confirmation" class="form-label fw-semibold">
                                        <i class="bi bi-shield-check me-2 text-primary"></i>Confirm Password
                                    </label>
                                    <div class="input-group">
                                        <input
                                            id="password_confirmation"
                                            :type="showPasswordConfirmation ? 'text' : 'password'"
                                            class="form-control form-control-lg"
                                            :class="{ 'is-invalid': form.errors.password_confirmation }"
                                            v-model="form.password_confirmation"
                                            placeholder="Confirm your password"
                                            required
                                            autocomplete="new-password"
                                        >
                                        <button
                                            type="button"
                                            class="btn btn-outline-secondary"
                                            @click="togglePasswordConfirmationVisibility"
                                        >
                                            <i :class="showPasswordConfirmation ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                                        </button>
                                    </div>
                                    <div v-if="form.errors.password_confirmation" class="invalid-feedback d-block">
                                        {{ form.errors.password_confirmation }}
                                    </div>
                                </div>

                                <!-- Terms & Conditions -->
                                <div class="mb-4">
                                    <div class="form-check">
                                        <input type="checkbox" id="terms" class="form-check-input" required>
                                        <label class="form-check-label text-muted" for="terms">
                                            I agree to the <a href="#" class="text-primary text-decoration-none">Terms of Service</a> 
                                            and <a href="#" class="text-primary text-decoration-none">Privacy Policy</a>
                                        </label>
                                    </div>
                                </div>

                                <!-- Register Button -->
                                <button
                                    type="submit"
                                    class="btn btn-primary btn-lg w-100 mb-4"
                                    :class="{ 'opacity-50': form.processing }"
                                    :disabled="form.processing"
                                >
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    <i v-else class="bi bi-person-plus me-2"></i>
                                    {{ form.processing ? 'Creating Account...' : 'Create Account' }}
                                </button>

                                <!-- Login Link -->
                                <div class="text-center">
                                    <p class="text-muted mb-0">
                                        Already have an account?
                                        <Link :href="route('login')" class="text-primary text-decoration-none fw-semibold ms-1">
                                            Sign In
                                        </Link>
                                    </p>
                                </div>
                            </form>
                        </div>

                        <!-- Back to Home -->
                        <div class="text-center mt-4">
                            <Link href="/" class="text-muted text-decoration-none small">
                                <i class="bi bi-arrow-left me-2"></i>Back to Home
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<style scoped>
.register-page {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}

.register-branding {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    position: relative;
    overflow: hidden;
}

.register-branding::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    animation: floatReverse 8s ease-in-out infinite;
}

@keyframes floatReverse {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
    }
    50% {
        transform: translateY(20px) rotate(-10deg);
    }
}

.branding-content {
    padding: 3rem;
    color: white;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    z-index: 2;
    position: relative;
}

.brand-logo {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.brand-icon {
    font-size: 3rem;
    color: rgba(255, 255, 255, 0.9);
}

.brand-name {
    font-size: 2.5rem;
    font-weight: 700;
    margin: 0;
    background: linear-gradient(45deg, #fff, rgba(255, 255, 255, 0.8));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.brand-tagline {
    font-size: 1.5rem;
    font-weight: 300;
    color: rgba(255, 255, 255, 0.9);
    margin: 0;
}

.brand-description {
    font-size: 1.1rem;
    color: rgba(255, 255, 255, 0.8);
    line-height: 1.6;
}

.stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: #4ade80;
    margin-bottom: 0.5rem;
}

.stat-label {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.7);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.register-form-section {
    background: white;
    position: relative;
}

.mobile-brand {
    margin-bottom: 2rem;
}

.register-card {
    background: white;
    border-radius: 20px;
    padding: 2.5rem 2rem;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.register-title {
    font-size: 2rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.register-subtitle {
    font-size: 1.1rem;
    margin-bottom: 0;
}

.form-label {
    color: #2c3e50;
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
    transform: translateY(-2px);
}

.form-control-lg::placeholder {
    color: #a0aec0;
}

.input-group .btn {
    border-radius: 0 10px 10px 0;
    border: 2px solid #e2e8f0;
    border-left: none;
}

.form-check-input:checked {
    background-color: #667eea;
    border-color: #667eea;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 10px;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-primary::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.btn-primary:hover::before {
    left: 100%;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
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

.text-primary {
    color: #667eea !important;
}

.spinner-border-sm {
    width: 1rem;
    height: 1rem;
}

@media (max-width: 991.98px) {
    .register-card {
        padding: 2rem 1.5rem;
        margin: 1rem;
        border-radius: 15px;
    }
    
    .register-title {
        font-size: 1.75rem;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
}

@media (max-width: 575.98px) {
    .register-page {
        background: white;
    }
    
    .register-card {
        box-shadow: none;
        border: none;
        padding: 1.5rem 1rem;
    }
    
    .branding-content {
        padding: 2rem;
    }
}
</style>