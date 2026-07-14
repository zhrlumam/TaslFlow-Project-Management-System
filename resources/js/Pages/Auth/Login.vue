<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
})

const form = useForm({
    email: '',
    password: '',
    remember: false,
})

const showPassword = ref(false)

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    })
}

const togglePasswordVisibility = () => {
    showPassword.value = !showPassword.value
}</script>

<template>
    <Head title="Login - TaskFlow" />

    <div class="login-page min-vh-100 d-flex">
        <!-- Left Side - Branding -->
        <div class="login-branding col-lg-6 d-none d-lg-flex">
            <div class="branding-content">
                <div class="brand-logo mb-4">
                    <i class="bi bi-check2-circle brand-icon"></i>
                    <h2 class="brand-name">TaskFlow</h2>
                </div>
                <h3 class="brand-tagline mb-4">Project Management System</h3>
                <p class="brand-description">
                    Kelola proyek, task, dan tim Anda dengan sistem manajemen yang powerful dan terintegrasi.
                </p>
                <div class="feature-list mt-5">
                    <div class="feature-item">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Project & Task Management</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Role-based Access Control</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Complete Audit Trail</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Real-time Analytics</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="login-form-section col-lg-6 d-flex align-items-center">
            <div class="container-fluid px-4 px-lg-5">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-10 col-xl-8">
                        <!-- Mobile Brand -->
                        <div class="mobile-brand d-lg-none text-center mb-4">
                            <Link href="/" class="text-decoration-none">
                                <i class="bi bi-check2-circle text-primary" style="font-size: 3rem;"></i>
                                <h3 class="text-primary fw-bold mt-2">TaskFlow</h3>
                            </Link>
                        </div>

                        <!-- Login Card -->
                        <div class="login-card">
                            <div class="login-header text-center mb-4">
                                <h1 class="login-title">Welcome Back!</h1>
                                <p class="login-subtitle text-muted">Sign in to your account to continue</p>
                            </div>

                            <!-- Status Message -->
                            <div v-if="status" class="alert alert-success mb-4" role="alert">
                                <i class="bi bi-check-circle me-2"></i>
                                {{ status }}
                            </div>

                            <!-- Login Form -->
                            <form @submit.prevent="submit" class="login-form">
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
                                        autofocus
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
                                            placeholder="Enter your password"
                                            required
                                            autocomplete="current-password"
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

                                <!-- Remember Me & Forgot Password -->
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="form-check">
                                        <input
                                            type="checkbox"
                                            id="remember"
                                            class="form-check-input"
                                            v-model="form.remember"
                                        >
                                        <label class="form-check-label text-muted" for="remember">
                                            Remember me
                                        </label>
                                    </div>
                                    <Link
                                        v-if="canResetPassword"
                                        :href="route('password.request')"
                                        class="text-decoration-none small text-primary fw-semibold"
                                    >
                                        Forgot password?
                                    </Link>
                                </div>

                                <!-- Login Button -->
                                <button
                                    type="submit"
                                    class="btn btn-primary btn-lg w-100 mb-4"
                                    :class="{ 'opacity-50': form.processing }"
                                    :disabled="form.processing"
                                >
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    <i v-else class="bi bi-box-arrow-in-right me-2"></i>
                                    {{ form.processing ? 'Signing In...' : 'Sign In' }}
                                </button>

                                <!-- Register Link -->
                                <div class="text-center">
                                    <p class="text-muted mb-0">
                                        Don't have an account?
                                        <Link :href="route('register')" class="text-primary text-decoration-none fw-semibold ms-1">
                                            Create Account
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
.login-page {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}

.login-branding {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    position: relative;
    overflow: hidden;
}

.login-branding::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
    }
    50% {
        transform: translateY(-20px) rotate(10deg);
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

.feature-list {
    list-style: none;
    padding: 0;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1rem;
    font-size: 1.1rem;
    color: rgba(255, 255, 255, 0.9);
}

.feature-item i {
    color: #4ade80;
    font-size: 1.2rem;
}

.login-form-section {
    background: white;
    position: relative;
}

.mobile-brand {
    margin-bottom: 2rem;
}

.login-card {
    background: white;
    border-radius: 20px;
    padding: 2.5rem 2rem;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.login-title {
    font-size: 2rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.login-subtitle {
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

.alert-success {
    background-color: #d1fae5;
    border-color: #a7f3d0;
    color: #065f46;
    border-radius: 10px;
    border-left: 4px solid #10b981;
}

.text-primary {
    color: #667eea !important;
}

.spinner-border-sm {
    width: 1rem;
    height: 1rem;
}

@media (max-width: 991.98px) {
    .login-card {
        padding: 2rem 1.5rem;
        margin: 1rem;
        border-radius: 15px;
    }
    
    .login-title {
        font-size: 1.75rem;
    }
}

@media (max-width: 575.98px) {
    .login-page {
        background: white;
    }
    
    .login-card {
        box-shadow: none;
        border: none;
        padding: 1.5rem 1rem;
    }
    
    .branding-content {
        padding: 2rem;
    }
}
</style>