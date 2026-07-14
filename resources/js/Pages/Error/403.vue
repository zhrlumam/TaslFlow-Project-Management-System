<template>
    <div class="min-vh-100 d-flex align-items-center justify-content-center bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card border-0 shadow-lg">
                        <div class="card-body text-center p-5">
                            <!-- Icon -->
                            <div class="mb-4">
                                <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" 
                                     style="width: 100px; height: 100px;">
                                    <i class="bi bi-shield-lock fs-1 text-danger"></i>
                                </div>
                            </div>

                            <!-- Error Code -->
                            <h1 class="display-1 fw-bold text-danger mb-3">403</h1>
                            
                            <!-- Title -->
                            <h2 class="h3 mb-3">Akses Ditolak</h2>
                            
                            <!-- Message -->
                            <p class="text-muted mb-4">
                                Maaf, akun Anda tidak memiliki izin untuk mengakses halaman atau melakukan aksi ini.
                            </p>

                            <!-- Permission Details -->
                            <div v-if="requiredPermission || userRole" class="alert alert-danger text-start mb-4">
                                <h6 class="alert-heading mb-2">
                                    <i class="bi bi-info-circle me-2"></i>Detail Akses
                                </h6>
                                
                                <div v-if="userRole" class="mb-2">
                                    <strong>Role Anda:</strong>
                                    <span class="badge bg-secondary ms-2">{{ userRole }}</span>
                                </div>
                                
                                <div v-if="requiredPermission">
                                    <strong>Permission Dibutuhkan:</strong>
                                    <code class="d-block mt-1 p-2 bg-white rounded">{{ requiredPermission }}</code>
                                </div>
                            </div>

                            <!-- Contact Info -->
                            <p class="small text-muted mb-4">
                                <i class="bi bi-envelope me-2"></i>
                                Jika Anda membutuhkan akses, silakan hubungi Administrator sistem.
                            </p>

                            <!-- Actions -->
                            <div class="d-flex gap-2 justify-content-center">
                                <button
                                    @click="goBack"
                                    class="btn btn-outline-secondary"
                                >
                                    <i class="bi bi-arrow-left me-2"></i>Kembali
                                </button>
                                
                                <Link
                                    :href="route('dashboard')"
                                    class="btn btn-primary"
                                >
                                    <i class="bi bi-house me-2"></i>Dashboard
                                </Link>
                            </div>

                            <!-- Additional Help -->
                            <div class="mt-4 pt-4 border-top">
                                <p class="small text-muted mb-2">Butuh bantuan?</p>
                                <div class="d-flex gap-3 justify-content-center small">
                                    <a href="#" class="text-decoration-none">
                                        <i class="bi bi-question-circle me-1"></i>FAQ
                                    </a>
                                    <a href="#" class="text-decoration-none">
                                        <i class="bi bi-book me-1"></i>Dokumentasi
                                    </a>
                                    <a href="mailto:admin@taskflow.com" class="text-decoration-none">
                                        <i class="bi bi-envelope me-1"></i>Kontak Admin
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    requiredPermission: {
        type: String,
        default: null
    },
    message: {
        type: String,
        default: null
    }
});

const page = usePage();

const userRole = computed(() => {
    return page.props.auth?.role || 'Unknown';
});

const goBack = () => {
    window.history.back();
};
</script>

<style scoped>
.min-vh-100 {
    min-height: 100vh;
}

code {
    font-size: 0.875rem;
    color: #d63384;
}

.card {
    animation: fadeInUp 0.5s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
