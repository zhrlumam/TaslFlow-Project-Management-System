<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import DataTable from '@/Components/DataTable.vue'
import UnauthorizedAlert from '@/Components/UnauthorizedAlert.vue'
import { computed } from 'vue'

const props = defineProps({
    logs: Object,
    filters: Object,
})

const page = usePage()
const can  = computed(() => page.props.can ?? {})

const columns = [
    { key: 'event', label: 'Event', sortable: true },
    { key: 'auditable_type', label: 'Model', sortable: true },
    { key: 'auditable_id', label: 'ID', sortable: false },
    { key: 'user', label: 'User', sortable: false },
    { key: 'created_at', label: 'Date', sortable: true },
    { key: 'actions', label: 'Actions', sortable: false },
]

const getModelName = (type) => {
    if (!type) return '-'
    const parts = type.split('\\')
    return parts[parts.length - 1]
}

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
</script>

<template>
    <Head title="Audit Logs" />

    <AppLayout>
        <!-- Permission Denied Block -->
        <div v-if="!can.audit_view" class="row justify-content-center mt-4">
            <div class="col-md-7">
                <UnauthorizedAlert
                    type="page"
                    message="Anda tidak memiliki akses untuk melihat Audit Trail."
                    permission="audit-view"
                />
            </div>
        </div>

        <template v-else>
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Audit Logs</h2>
                <p class="text-muted mb-0">System activity and change history</p>
            </div>
        </div>

        <!-- Info Alert -->
        <div class="alert alert-info mb-4">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Audit Trail:</strong> This page shows all system activities including create, update, delete, and restore operations.
        </div>

        <!-- DataTable -->
        <DataTable 
            :data="logs" 
            :columns="columns"
            :filters="filters"
        >
            <!-- Filter Slot -->
            <template #filters>
                <div class="row g-2">
                    <div class="col-md-4">
                        <select 
                            class="form-select"
                            :value="filters.event"
                            @change="(e) => router.get(route('audit-logs.index'), { ...filters, event: e.target.value })"
                        >
                            <option value="">All Events</option>
                            <option value="created">Created</option>
                            <option value="updated">Updated</option>
                            <option value="deleted">Deleted</option>
                            <option value="restored">Restored</option>
                            <option value="forceDeleted">Force Deleted</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input
                            type="date"
                            class="form-control"
                            placeholder="From Date"
                            title="From Date"
                            :value="filters.date_from"
                            @change="(e) => router.get(route('audit-logs.index'), { ...filters, date_from: e.target.value })"
                        />
                    </div>
                    <div class="col-md-4">
                        <input
                            type="date"
                            class="form-control"
                            placeholder="To Date"
                            title="To Date"
                            :value="filters.date_to"
                            @change="(e) => router.get(route('audit-logs.index'), { ...filters, date_to: e.target.value })"
                        />
                    </div>
                </div>
            </template>

            <!-- Row Slot -->
            <template #row="{ item }">
                <td>
                    <span 
                        :class="`badge ${getEventBadgeClass(item.event)}`"
                    >
                        {{ item.event }}
                    </span>
                </td>
                <td>
                    <code class="text-primary">{{ getModelName(item.auditable_type) }}</code>
                </td>
                <td>
                    <small class="text-muted font-monospace">
                        {{ item.auditable_id }}
                    </small>
                </td>
                <td>
                    <div v-if="item.user">
                        <strong>{{ item.user.name }}</strong>
                        <br>
                        <small class="text-muted">{{ item.user.email }}</small>
                    </div>
                    <span v-else class="text-muted fst-italic">System</span>
                </td>
                <td>
                    <div>
                        {{ new Date(item.created_at).toLocaleDateString('id-ID', { 
                            year: 'numeric', 
                            month: 'short', 
                            day: 'numeric' 
                        }) }}
                        <br>
                        <small class="text-muted">
                            {{ new Date(item.created_at).toLocaleTimeString('id-ID') }}
                        </small>
                    </div>
                </td>
                <td>
                    <Link 
                        :href="route('audit-logs.show', { 
                            auditableType: getModelName(item.auditable_type), 
                            auditableId: item.auditable_id 
                        })" 
                        class="btn btn-sm btn-info"
                        title="View All Changes"
                    >
                        <i class="bi bi-clock-history"></i> History
                    </Link>
                </td>
            </template>
        </DataTable>
        </template><!-- end v-else -->
    </AppLayout>
</template>

<style scoped>
.btn-sm {
    padding: 4px 8px;
}

code {
    font-size: 0.875rem;
    padding: 2px 6px;
    border-radius: 4px;
    background-color: rgba(13, 110, 253, 0.1);
}

.font-monospace {
    font-family: 'Courier New', monospace;
}
</style>
