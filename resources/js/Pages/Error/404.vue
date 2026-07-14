<template>
    <div class="min-vh-100 d-flex align-items-center justify-content-center bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card border-0 shadow-lg">
                        <div class="card-body text-center p-5">
                            <!-- Icon -->
                            <div class="mb-4">
                                <div class="bg-secondary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center"
                                     style="width: 100px; height: 100px;">
                                    <i class="bi bi-search fs-1 text-secondary"></i>
                                </div>
                            </div>

                            <!-- Error Code -->
                            <h1 class="display-1 fw-bold text-secondary mb-3">404</h1>

                            <!-- Title -->
                            <h2 class="h3 mb-3">Halaman Tidak Ditemukan</h2>

                            <!-- Message -->
                            <p class="text-muted mb-4">
                                Maaf, halaman yang Anda cari tidak dapat ditemukan atau telah dipindahkan.
                            </p>

                            <!-- Actions -->
                            <div class="d-flex gap-2 justify-content-center">
                                <button @click="goBack" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Kembali
                                </button>
                                <Link :href="route('dashboard')" class="btn btn-primary">
                                    <i class="bi bi-house me-2"></i>Dashboard
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

const goBack = () => { window.history.back(); };
</script>

<style scoped>
.card { animation: fadeInUp 0.5s ease-out; }
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>
