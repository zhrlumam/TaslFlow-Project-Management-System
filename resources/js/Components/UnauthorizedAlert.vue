<script setup>
import { Link } from '@inertiajs/vue3'

const props = defineProps({
    permission: {
        type: String,
        default: null
    },
    message: {
        type: String,
        default: null
    },
    // 'alert'  = inline alert (for missing buttons/actions)
    // 'page'   = full page 403 block
    type: {
        type: String,
        default: 'alert'
    }
})
</script>

<template>
    <!-- Inline Alert Mode -->
    <div v-if="type === 'alert'" class="alert alert-warning d-flex align-items-center gap-3" role="alert">
        <i class="bi bi-shield-exclamation fs-4 flex-shrink-0"></i>
        <div>
            <strong>Akses Dibatasi</strong>
            <div class="small">
                {{ message || `Anda tidak memiliki izin untuk melakukan aksi ini.` }}
                <span v-if="permission" class="text-muted">
                    (Diperlukan: <code>{{ permission }}</code>)
                </span>
            </div>
        </div>
    </div>

    <!-- Full Page Block Mode -->
    <div v-else-if="type === 'page'" class="unauthorized-page text-center py-5">
        <div class="unauthorized-icon mb-4">
            <i class="bi bi-shield-lock-fill text-danger"></i>
        </div>
        <h2 class="fw-bold text-danger mb-2">403 — Akses Ditolak</h2>
        <p class="text-muted mb-1">
            {{ message || 'Anda tidak memiliki hak akses untuk halaman atau aksi ini.' }}
        </p>
        <p v-if="permission" class="text-muted small mb-4">
            Permission yang diperlukan: <code class="badge bg-secondary">{{ permission }}</code>
        </p>
        <Link :href="route('dashboard')" class="btn btn-primary">
            <i class="bi bi-house me-2"></i>Kembali ke Dashboard
        </Link>
    </div>
</template>

<style scoped>
.alert-warning {
    background: #fff8e1;
    border-left: 4px solid #f59e0b;
    border-radius: 10px;
    border-top: none;
    border-right: none;
    border-bottom: none;
    color: #92400e;
    padding: 1rem 1.25rem;
}

.alert-warning code {
    background: rgba(0,0,0,0.08);
    color: #92400e;
    padding: 1px 5px;
    border-radius: 4px;
}

.unauthorized-page .unauthorized-icon i {
    font-size: 5rem;
    opacity: 0.85;
}

.unauthorized-page code {
    font-size: 0.9rem;
}
</style>
