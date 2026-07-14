<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    logs: Array,
    auditable_type: String,
    auditable_id: String,
})

const getEventBadgeClass = (event) => {
    const badges = {
        'created': 'bg-success',
        'updated': 'bg-primary',
        'deleted': 'bg-danger',
        'restored': 'bg-info',
        'forceDeleted': 'bg-dark'
    }
    return badges[event] || 'bg-secondary'
}

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    })
}

const parseChanges = (oldValue, newValue) => {
    try {
        // If already object, use directly
        if (typeof oldValue === 'object') return oldValue
        if (typeof newValue === 'object') return newValue
        
        // Try parse if string
        return oldValue ? JSON.parse(oldValue) : newValue ? JSON.parse(newValue) : {}
    } catch {
        return oldValue || newValue || {}
    }
}
</script>

<template>
    <Head :title="`History: ${auditable_type} #${auditable_id}`" />

    <AppLayout>
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">
                    <i class="bi bi-clock-history me-2 text-primary"></i>
                    Audit History
                </h2>
                <p class="text-muted mb-0">
                    Model: <code class="text-primary">{{ auditable_type }}</code> | 
                    ID: <small class="font-monospace">{{ auditable_id }}</small>
                </p>
            </div>
            <Link :href="route('audit-logs.index')" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to All Logs
            </Link>
        </div>

        <!-- No Logs Message -->
        <div v-if="!logs || logs.length === 0" class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            No audit history found for this item.
        </div>

        <!-- Timeline -->
        <div v-else class="timeline">
            <div 
                v-for="(log, index) in logs" 
                :key="log.id" 
                class="timeline-item"
            >
                <div class="timeline-marker" :class="getEventBadgeClass(log.event)"></div>
                <div class="timeline-content card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <span 
                                    class="badge me-2" 
                                    :class="getEventBadgeClass(log.event)"
                                >
                                    <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>
                                    {{ log.event.toUpperCase() }}
                                </span>
                                <span class="text-muted small">
                                    {{ formatDate(log.created_at) }}
                                </span>
                            </div>
                            <div v-if="log.user" class="text-end">
                                <small class="text-muted">By:</small><br>
                                <strong>{{ log.user.name }}</strong><br>
                                <small class="text-muted">{{ log.user.email }}</small>
                            </div>
                            <div v-else class="text-end">
                                <small class="text-muted fst-italic">System</small>
                            </div>
                        </div>

                        <!-- Changes Detail -->
                        <div v-if="log.event === 'updated' && (log.old_values || log.new_values)" class="mt-3">
                            <h6 class="text-muted mb-2">
                                <i class="bi bi-arrow-left-right me-2"></i>Changes:
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 30%">Field</th>
                                            <th style="width: 35%">Old Value</th>
                                            <th style="width: 35%">New Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr 
                                            v-for="(newVal, field) in parseChanges(log.old_values, log.new_values)" 
                                            :key="field"
                                        >
                                            <td class="fw-semibold">{{ field }}</td>
                                            <td>
                                                <span class="text-danger text-decoration-line-through">
                                                    {{ parseChanges(log.old_values, {})[field] || '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-success">
                                                    {{ newVal || '-' }}
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Created Event Detail -->
                        <div v-else-if="log.event === 'created' && log.new_values" class="mt-3">
                            <h6 class="text-muted mb-2">
                                <i class="bi bi-plus-circle me-2"></i>Initial Values:
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 30%">Field</th>
                                            <th>Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(value, field) in parseChanges(null, log.new_values)" :key="field">
                                            <td class="fw-semibold">{{ field }}</td>
                                            <td>{{ value || '-' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Deleted Event Detail -->
                        <div v-else-if="log.event === 'deleted' && log.old_values" class="mt-3">
                            <h6 class="text-muted mb-2">
                                <i class="bi bi-trash me-2"></i>Deleted Values:
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 30%">Field</th>
                                            <th>Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(value, field) in parseChanges(log.old_values, null)" :key="field">
                                            <td class="fw-semibold">{{ field }}</td>
                                            <td class="text-muted">{{ value || '-' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Restored Event -->
                        <div v-else-if="log.event === 'restored'" class="mt-3">
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-arrow-clockwise me-2"></i>
                                Item was restored from trash.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.timeline {
    position: relative;
    padding: 0 0 40px 40px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 10px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: linear-gradient(to bottom, #3498db, #9b59b6);
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
}

.timeline-marker {
    position: absolute;
    left: -34px;
    top: 8px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 3px solid white;
    z-index: 1;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.timeline-marker.bg-success {
    background-color: #2ecc71;
}

.timeline-marker.bg-primary {
    background-color: #3498db;
}

.timeline-marker.bg-danger {
    background-color: #e74c3c;
}

.timeline-marker.bg-info {
    background-color: #1abc9c;
}

.timeline-marker.bg-dark {
    background-color: #34495e;
}

.timeline-content {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.timeline-content:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

.card-body {
    padding: 1.25rem;
}

code {
    font-size: 0.875rem;
    padding: 2px 6px;
    border-radius: 4px;
    background-color: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
}

.font-monospace {
    font-family: 'Courier New', monospace;
    font-size: 0.85rem;
}

.table {
    margin-bottom: 0;
    font-size: 0.9rem;
}

.table th {
    font-weight: 600;
    color: #495057;
}

.table td {
    vertical-align: middle;
}

.badge {
    font-size: 0.75rem;
    padding: 4px 10px;
    font-weight: 600;
}

@media (max-width: 767.98px) {
    .timeline {
        padding-left: 30px;
    }

    .timeline::before {
        left: 8px;
    }

    .timeline-marker {
        left: -26px;
        width: 16px;
        height: 16px;
        border-width: 2px;
    }

    .card-body {
        padding: 1rem;
    }

    .table {
        font-size: 0.85rem;
    }
}
</style>
