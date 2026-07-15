<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { computed } from 'vue'

const props = defineProps({
    logs: Array,
    auditable_type: String,
    auditable_id: String,
})

// Get event badge styling
const getEventBadgeClass = (event) => {
    const badges = {
        'created': 'bg-success',
        'updated': 'bg-primary',
        'deleted': 'bg-danger',
        'restored': 'bg-warning',
        'forceDeleted': 'bg-dark'
    }
    return badges[event] || 'bg-secondary'
}

// Get event icon
const getEventIcon = (event) => {
    const icons = {
        'created': 'bi-plus-circle-fill',
        'updated': 'bi-pencil-square',
        'deleted': 'bi-trash-fill',
        'restored': 'bi-arrow-clockwise',
        'forceDeleted': 'bi-x-octagon-fill'
    }
    return icons[event] || 'bi-circle-fill'
}

// Format date nicely
const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric'
    })
}

// Format time
const formatTime = (date) => {
    return new Date(date).toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    })
}

// Format date time
const formatDateTime = (date) => {
    return `${formatDate(date)} ${formatTime(date)}`
}

// Get user initials
const getUserInitials = (name) => {
    if (!name) return 'SY'
    const parts = name.split(' ')
    if (parts.length === 1) return parts[0].substring(0, 2).toUpperCase()
    return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase()
}

// Get browser name from user agent
const getBrowserInfo = (userAgent) => {
    if (!userAgent) return 'Unknown'
    if (userAgent.includes('Chrome')) return 'Chrome'
    if (userAgent.includes('Firefox')) return 'Firefox'
    if (userAgent.includes('Safari')) return 'Safari'
    if (userAgent.includes('Edge')) return 'Edge'
    return 'Unknown Browser'
}

// Get OS from user agent
const getOSInfo = (userAgent) => {
    if (!userAgent) return 'Unknown'
    if (userAgent.includes('Windows')) return 'Windows'
    if (userAgent.includes('Mac')) return 'macOS'
    if (userAgent.includes('Linux')) return 'Linux'
    if (userAgent.includes('Android')) return 'Android'
    if (userAgent.includes('iOS')) return 'iOS'
    return 'Unknown OS'
}

// Format value display
const formatValue = (value) => {
    if (value === null || value === undefined) return '-'
    if (value === '') return '-'
    if (value === true) return 'Active'
    if (value === false) return 'Inactive'
    if (value === 1) return 'Active'
    if (value === 0) return 'Inactive'
    if (typeof value === 'object') return '-'
    return value
}

// Get only changed fields for updated event
const getChangedFields = (oldValues, newValues) => {
    if (!oldValues || !newValues) return {}
    
    const changed = {}
    Object.keys(newValues).forEach(key => {
        // Skip technical fields
        if (['updated_at', 'deleted_at', 'created_at'].includes(key)) return
        
        // Only include if value actually changed
        if (JSON.stringify(oldValues[key]) !== JSON.stringify(newValues[key])) {
            changed[key] = {
                old: oldValues[key],
                new: newValues[key]
            }
        }
    })
    return changed
}

// Get visible fields (exclude technical fields)
const getVisibleFields = (values) => {
    if (!values || typeof values !== 'object') return {}
    
    const visible = {}
    Object.keys(values).forEach(key => {
        // Skip technical/hidden fields
        if (!['password', 'remember_token', 'email_verified_at'].includes(key)) {
            visible[key] = values[key]
        }
    })
    return visible
}

// Format field name
const formatFieldName = (field) => {
    return field
        .split('_')
        .map(word => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ')
}

// Check if has metadata
const hasMetadata = (log) => {
    return log.metadata && Object.keys(log.metadata).length > 0
}
</script>

<template>
    <Head :title="`Audit History: ${auditable_type}`" />

    <AppLayout>
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">
                    <i class="bi bi-clock-history me-2 text-primary"></i>
                    Audit Trail History
                </h2>
                <p class="text-muted mb-0">
                    <i class="bi bi-box-seam me-1"></i>
                    <span class="fw-semibold">{{ auditable_type }}</span>
                    <span class="mx-2">•</span>
                    <i class="bi bi-key me-1"></i>
                    <code class="small">{{ auditable_id }}</code>
                </p>
            </div>
            <Link :href="route('audit-logs.index')" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </Link>
        </div>

        <!-- Empty State -->
        <div v-if="!logs || logs.length === 0" class="text-center py-5">
            <div class="empty-state">
                <i class="bi bi-inbox display-1 text-muted mb-3"></i>
                <h4 class="text-muted">No Audit History</h4>
                <p class="text-muted">No audit trail records found for this item.</p>
            </div>
        </div>

        <!-- Enterprise Timeline Layout -->
        <div v-else class="row">
            <!-- Main Timeline (Left Column) -->
            <div class="col-lg-8">
                <div class="timeline-wrapper">
                    <div 
                        v-for="(log, index) in logs" 
                        :key="log.id" 
                        class="timeline-item mb-4"
                    >
                        <!-- Timeline Card -->
                        <div class="card audit-card shadow-sm">
                            <!-- Card Header -->
                            <div class="card-header border-0 bg-white">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center">
                                            <div class="event-icon me-3" :class="getEventBadgeClass(log.event)">
                                                <i :class="`bi ${getEventIcon(log.event)}`"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-0">
                                                    <span class="badge" :class="getEventBadgeClass(log.event)">
                                                        {{ log.event.toUpperCase() }}
                                                    </span>
                                                </h5>
                                                <small class="text-muted">
                                                    <i class="bi bi-calendar3 me-1"></i>{{ formatDate(log.created_at) }}
                                                    <span class="mx-1">•</span>
                                                    <i class="bi bi-clock me-1"></i>{{ formatTime(log.created_at) }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <!-- User Info -->
                                        <div v-if="log.user" class="user-info text-md-end mt-3 mt-md-0">
                                            <div class="d-flex align-items-center justify-content-md-end">
                                                <div class="text-end me-2">
                                                    <div class="fw-semibold">{{ log.user.name }}</div>
                                                    <small class="text-muted">
                                                        <i class="bi bi-envelope me-1"></i>{{ log.user.email }}
                                                    </small>
                                                </div>
                                                <div class="user-avatar">
                                                    {{ getUserInitials(log.user.name) }}
                                                </div>
                                            </div>
                                        </div>
                                        <div v-else class="text-md-end mt-3 mt-md-0">
                                            <span class="badge bg-secondary">
                                                <i class="bi bi-gear me-1"></i>System
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="card-body pt-3">
                                <!-- CREATED EVENT -->
                                <div v-if="log.event === 'created' && log.new_values">
                                    <h6 class="section-title">
                                        <i class="bi bi-plus-circle text-success me-2"></i>
                                        Initial Values
                                    </h6>
                                    <div class="table-responsive">
                                        <table class="table table-hover table-sm detail-table">
                                            <thead>
                                                <tr>
                                                    <th class="text-uppercase" style="width: 35%">Field</th>
                                                    <th class="text-uppercase">Value</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(value, field) in getVisibleFields(log.new_values)" :key="field">
                                                    <td class="fw-semibold text-secondary">
                                                        <i class="bi bi-record-circle me-1"></i>
                                                        {{ formatFieldName(field) }}
                                                    </td>
                                                    <td>
                                                        <span class="value-display">{{ formatValue(value) }}</span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- UPDATED EVENT -->
                                <div v-else-if="log.event === 'updated' && (log.old_values || log.new_values)">
                                    <h6 class="section-title">
                                        <i class="bi bi-arrow-left-right text-primary me-2"></i>
                                        Changes Made
                                    </h6>
                                    <div 
                                        v-if="Object.keys(getChangedFields(log.old_values, log.new_values)).length === 0"
                                        class="alert alert-info"
                                    >
                                        <i class="bi bi-info-circle me-2"></i>
                                        No visible changes detected
                                    </div>
                                    <div v-else class="table-responsive">
                                        <table class="table table-hover table-sm detail-table">
                                            <thead>
                                                <tr>
                                                    <th class="text-uppercase" style="width: 30%">Field</th>
                                                    <th class="text-uppercase" style="width: 35%">Old Value</th>
                                                    <th class="text-uppercase" style="width: 35%">New Value</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(change, field) in getChangedFields(log.old_values, log.new_values)" :key="field">
                                                    <td class="fw-semibold text-secondary">
                                                        <i class="bi bi-record-circle me-1"></i>
                                                        {{ formatFieldName(field) }}
                                                    </td>
                                                    <td>
                                                        <div class="old-value">
                                                            <i class="bi bi-x-circle text-danger me-1"></i>
                                                            <span class="text-decoration-line-through">
                                                                {{ formatValue(change.old) }}
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="new-value">
                                                            <i class="bi bi-check-circle text-success me-1"></i>
                                                            <span class="fw-semibold">
                                                                {{ formatValue(change.new) }}
                                                            </span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- DELETED EVENT -->
                                <div v-else-if="log.event === 'deleted' && log.old_values">
                                    <h6 class="section-title">
                                        <i class="bi bi-trash text-danger me-2"></i>
                                        Deleted Values
                                    </h6>
                                    <div class="table-responsive">
                                        <table class="table table-hover table-sm detail-table">
                                            <thead>
                                                <tr>
                                                    <th class="text-uppercase" style="width: 35%">Field</th>
                                                    <th class="text-uppercase">Value</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(value, field) in getVisibleFields(log.old_values)" :key="field">
                                                    <td class="fw-semibold text-secondary">
                                                        <i class="bi bi-record-circle me-1"></i>
                                                        {{ formatFieldName(field) }}
                                                    </td>
                                                    <td>
                                                        <span class="text-muted">{{ formatValue(value) }}</span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="alert alert-danger mt-3 mb-0">
                                        <i class="bi bi-exclamation-triangle me-2"></i>
                                        <strong>Status:</strong> This record was moved to trash
                                    </div>
                                </div>

                                <!-- RESTORED EVENT -->
                                <div v-else-if="log.event === 'restored'">
                                    <div class="alert alert-success mb-0">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-arrow-clockwise display-6 me-3"></i>
                                            <div>
                                                <h6 class="alert-heading mb-1">Record Restored</h6>
                                                <p class="mb-0">This item was successfully restored from trash.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Footer - Technical Info -->
                            <div class="card-footer bg-light border-top">
                                <div class="row g-3 small text-muted">
                                    <div class="col-md-4">
                                        <i class="bi bi-globe me-1"></i>
                                        <strong>IP:</strong> {{ log.ip_address || 'N/A' }}
                                    </div>
                                    <div class="col-md-4">
                                        <i class="bi bi-pc-display me-1"></i>
                                        <strong>Browser:</strong> {{ getBrowserInfo(log.user_agent) }}
                                    </div>
                                    <div class="col-md-4">
                                        <i class="bi bi-laptop me-1"></i>
                                        <strong>OS:</strong> {{ getOSInfo(log.user_agent) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar (Right Column) -->
            <div class="col-lg-4">
                <div class="sticky-sidebar">
                    <!-- Resource Info Card -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0">
                                <i class="bi bi-info-circle me-2"></i>Resource Information
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="bi bi-box-seam me-2 text-primary"></i>Type
                                </div>
                                <div class="info-value">{{ auditable_type }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="bi bi-key me-2 text-warning"></i>ID
                                </div>
                                <div class="info-value">
                                    <code class="small">{{ auditable_id }}</code>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="bi bi-clock-history me-2 text-info"></i>Total Events
                                </div>
                                <div class="info-value">
                                    <span class="badge bg-info">{{ logs.length }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Timeline Summary Card -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-secondary text-white">
                            <h6 class="mb-0">
                                <i class="bi bi-list-check me-2"></i>Event Timeline
                            </h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="timeline-summary">
                                <div 
                                    v-for="(log, index) in logs" 
                                    :key="log.id"
                                    class="timeline-summary-item"
                                    :class="{ 'active': index === 0 }"
                                >
                                    <div class="d-flex align-items-center">
                                        <div class="timeline-dot" :class="getEventBadgeClass(log.event)"></div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-semibold small">{{ log.event }}</span>
                                                <span class="badge badge-sm" :class="getEventBadgeClass(log.event)">
                                                    <i :class="`bi ${getEventIcon(log.event)}`"></i>
                                                </span>
                                            </div>
                                            <div class="text-muted" style="font-size: 0.75rem">
                                                {{ formatDateTime(log.created_at) }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
/* ===== ENTERPRISE AUDIT TRAIL STYLES ===== */

/* Empty State */
.empty-state {
    padding: 3rem 1rem;
}

/* Timeline Wrapper */
.timeline-wrapper {
    position: relative;
}

/* Audit Card */
.audit-card {
    border: none;
    border-radius: 12px;
    transition: all 0.3s ease;
    overflow: hidden;
}

.audit-card:hover {
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12) !important;
    transform: translateY(-2px);
}

.audit-card .card-header {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid #e9ecef;
}

.audit-card .card-body {
    padding: 1.5rem;
}

.audit-card .card-footer {
    padding: 1rem 1.5rem;
}

/* Event Icon */
.event-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
}

/* User Avatar */
.user-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1rem;
    flex-shrink: 0;
}

/* Section Title */
.section-title {
    font-size: 1rem;
    font-weight: 600;
    color: #495057;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #e9ecef;
}

/* Detail Table */
.detail-table {
    font-size: 0.9rem;
    margin-bottom: 0;
}

.detail-table thead th {
    background-color: #f8f9fa;
    color: #6c757d;
    font-weight: 600;
    font-size: 0.75rem;
    padding: 0.75rem;
    border-bottom: 2px solid #dee2e6;
}

.detail-table tbody td {
    padding: 0.875rem 0.75rem;
    vertical-align: middle;
    border-bottom: 1px solid #e9ecef;
}

.detail-table tbody tr:last-child td {
    border-bottom: none;
}

.detail-table tbody tr:hover {
    background-color: #f8f9fa;
}

/* Value Display */
.value-display {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    color: #212529;
}

.old-value {
    color: #dc3545;
}

.new-value {
    color: #198754;
}

/* Badge */
.badge {
    font-weight: 600;
    padding: 0.375rem 0.75rem;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.7rem;
}

/* Sticky Sidebar */
.sticky-sidebar {
    position: sticky;
    top: 20px;
}

/* Info Card */
.info-item {
    padding: 0.875rem 0;
    border-bottom: 1px solid #e9ecef;
}

.info-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.info-label {
    font-size: 0.8rem;
    color: #6c757d;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.25rem;
}

.info-value {
    font-size: 0.95rem;
    color: #212529;
    font-weight: 500;
}

/* Timeline Summary */
.timeline-summary {
    max-height: 500px;
    overflow-y: auto;
}

.timeline-summary-item {
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #e9ecef;
    transition: all 0.2s ease;
    cursor: pointer;
}

.timeline-summary-item:hover {
    background-color: #f8f9fa;
}

.timeline-summary-item.active {
    background-color: #e7f3ff;
    border-left: 3px solid #0d6efd;
}

.timeline-summary-item:last-child {
    border-bottom: none;
}

.timeline-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin-right: 0.75rem;
    flex-shrink: 0;
}

/* Code */
code {
    background-color: #f8f9fa;
    padding: 0.2rem 0.5rem;
    border-radius: 4px;
    font-size: 0.875rem;
    color: #e83e8c;
    border: 1px solid #e9ecef;
}

/* Alert Styling */
.alert {
    border-radius: 8px;
    border: none;
}

.alert-success {
    background-color: #d1e7dd;
    color: #0f5132;
}

.alert-danger {
    background-color: #f8d7da;
    color: #842029;
}

.alert-info {
    background-color: #cff4fc;
    color: #055160;
}

/* Card Header Colors */
.card-header.bg-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

.card-header.bg-secondary {
    background: linear-gradient(135deg, #868e96 0%, #495057 100%) !important;
}

/* Scrollbar */
.timeline-summary::-webkit-scrollbar {
    width: 6px;
}

.timeline-summary::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.timeline-summary::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 3px;
}

.timeline-summary::-webkit-scrollbar-thumb:hover {
    background: #555;
}

/* Responsive */
@media (max-width: 991.98px) {
    .sticky-sidebar {
        position: static;
        margin-top: 2rem;
    }
    
    .audit-card .card-header,
    .audit-card .card-body,
    .audit-card .card-footer {
        padding: 1rem;
    }
    
    .event-icon,
    .user-avatar {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
    
    .user-info {
        margin-top: 1rem;
    }
}

@media (max-width: 767.98px) {
    .detail-table {
        font-size: 0.85rem;
    }
    
    .detail-table thead th,
    .detail-table tbody td {
        padding: 0.5rem;
    }
    
    .section-title {
        font-size: 0.9rem;
    }
    
    .badge {
        font-size: 0.7rem;
        padding: 0.25rem 0.5rem;
    }
}

/* Animation */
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

.audit-card {
    animation: fadeInUp 0.4s ease-out;
}
</style>
