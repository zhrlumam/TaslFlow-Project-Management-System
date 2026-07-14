<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'

defineProps({
    status: {
        type: String,
    },
})

const form = useForm({
    email: '',
})

const submit = () => {
    form.post(route('password.email'))
}
</script>

<template>
    <Head title="Forgot Password - TaskFlow" />

    <div class="forgot-password-page min-vh-100 d-flex">
        <!-- Left Side - Branding -->
        <div class="forgot-password-branding col-lg-6 d-none d-lg-flex">
            <div class="branding-content">
                <div class="brand-logo mb-4">
                    <i class="bi bi-shield-lock brand-icon"></i>
                    <h2 class="brand-name">Reset Password</h2>
                </div>
                <h3 class="brand-tagline mb-4">Secure Account Recovery</h3>
                <p class="brand-description">
                    Jangan khawatir! Masukkan alamat email Anda dan kami akan mengirimkan link reset password untuk memulihkan akses ke akun TaskFlow Anda.
                </p>
                <div class="security-features mt-5">
                    <div class="security-item">
                        <i class="bi bi-shield-check"></i>
                        <span>Secure Password Reset</span>
                    </div>
                    <div class="security-item">
                        <i class="bi bi-clock-history"></i>
                        <span>Link expires in 60 minutes</span>
                    </div>
                    <div class="security-item">
                        <i class="bi bi-envelope-check"></i>
                        <span>Sent to verified email only</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Reset Form -->
        <div class="forgot-password-form-section col-lg-6 d-flex align-items-center">
            <div class="container-fluid px-4 px-lg-5">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-10 col-xl-8">
                        <!-- Mobile Brand -->
                        <div class="mobile-brand d-lg-none text-center mb-4">
                            <Link href="/" class="text-decoration-none">
                                <i class="bi bi-shield-lock text-primary" style="font-size: 3rem;"></i>
                                <h3 class="text-primary fw-bold mt-2">Reset Password</h3>
                            </Link>
                        </div>

                        <!-- Reset Card -->
                        <div class="reset-card">
                            <div class="reset-header text-center mb-4">
                                <h1 class="reset-title">Forgot Your Password?</h1>
                                <p class="reset-subtitle text-muted">
                                    No problem! Enter your email address and we'll send you a password reset link.
                                </p>
                            </div>

                            <!-- Status Message -->
                            <div v-if="status" class="alert alert-success mb-4" role="alert">
                                <i class="bi bi-check-circle me-2"></i>
                                {{ status }}
                            </div>

                            <!-- Reset Form -->
                            <form @submit.prevent="submit" class="reset-form">
                                <!-- Email Field -->
                                <div class="mb-4">
                                    <label for="email" class="form-label fw-semibold">
                                        <i class="bi bi-envelope me-2 text-primary"></i>Email Address
                                    </label>
                                    <input
                                        id="email"
                                        type="email"
                                        class="form-control form-control-lg"
                                        :class="{ 'is-invalid': form.errors.email }"
                                        v-model="form.email"
                                        placeholder="Enter your registered email address"
                                        required
                                        autofocus
                                        autocomplete="username"
                                    >
                                    <div v-if="form.errors.email" class="invalid-feedback">
                                        {{ form.errors.email }}
                                    </div>
                                    <div class="form-text">
                                        <i class="bi bi-info-circle me-1"></i>
                                        We'll send a password reset link to this email address
                                    </div>
                                </div>

                                <!-- Send Reset Link Button -->
                                <button
                                    type="submit"
                                    class="btn btn-primary btn-lg w-100 mb-4"
                                    :class="{ 'opacity-50': form.processing }"
                                    :disabled="form.processing"
                                >
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    <i v-else class="bi bi-envelope-arrow-up me-2"></i>
                                    {{ form.processing ? 'Sending Reset Link...' : 'Send Password Reset Link' }}
                                </button>

                                <!-- Back to Login -->
                                <div class="text-center">
                                    <p class="text-muted mb-0">
                                        Remember your password?
                                        <Link :href="route('login')" class="text-primary text-decoration-none fw-semibold ms-1">
                                            Back to Login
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
.forgot-password-page {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}

.forgot-password-branding {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    position: relative;
    overflow: hidden;
}

.forgot-password-branding::before {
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

.security-features {
    list-style: none;
    padding: 0;
}

.security-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1rem;
    font-size: 1.1rem;
    color: rgba(255, 255, 255, 0.9);
}

.security-item i {
    color: #4ade80;
    font-size: 1.2rem;
}

.forgot-password-form-section {
    background: white;
    position: relative;
}

.mobile-brand {
    margin-bottom: 2rem;
}

.reset-card {
    background: white;
    border-radius: 20px;
    padding: 2.5rem 2rem;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.reset-title {
    font-size: 2rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.reset-subtitle {
    font-size: 1.1rem;
    margin-bottom: 0;
    line-height: 1.5;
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

.form-text {
    color: #6c757d;
    font-size: 0.875rem;
    margin-top: 0.5rem;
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
    .reset-card {
        padding: 2rem 1.5rem;
        margin: 1rem;
        border-radius: 15px;
    }
    
    .reset-title {
        font-size: 1.75rem;
    }
}

@media (max-width: 575.98px) {
    .forgot-password-page {
        background: white;
    }
    
    .reset-card {
        box-shadow: none;
        border: none;
        padding: 1.5rem 1rem;
    }
    
    .branding-content {
        padding: 2rem;
    }
}
</style>
