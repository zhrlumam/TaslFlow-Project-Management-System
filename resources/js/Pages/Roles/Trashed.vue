<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import DataTable from '@/Components/DataTable.vue'
import { confirmRestore, showSuccessToast, showErrorToast } from '@/utils/notifications'

const props = defineProps({
    roles: Object,
    filters: Object,
})

const columns = [
    { key: 'name', label: 'Role Name', sortable: true },
    { key: 'description', label: 'Description', sortable: false },
    { key: 'users_count', label: 'Users Count', sortable: false },
    { key: 'deleted_at', label: 'Deleted At', sortable: true },
    { key: 'actions', label: 'Actions', sortable: false },
]

const restoreRole = async (role) => {
    const confirmed = await confirmRestore(role.name)
    if (!confirmed) return
    
    router.post(route('roles.restore', role.uuid), {}, {
        preserveScroll: true,
        onSuccess: () => {
            showSuccessToast('Role restored successfully!')
        },
        onError: () => {
            showErrorToast('Failed to restore role')
        }
    })
}
</script>

<template>
    <Head title="Trashed Roles" />

    <AppLayout>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Trashed Roles</h2>
                <p class="text-muted mb-0">Manage deleted roles</p>
            </div>
            <Link :href="route('roles.index')" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Back to Roles
            </Link>
        </div>

        <DataTable 
            :data="roles" 
            :columns="columns"
            :filters="filters"
        >
            <template #row="{ item }">
                <td>
                    <div>
                        <strong>{{ item.name }}</strong>
                        <br>
                        <small class="text-muted">{{ item.uuid }}</small>
                    </div>
                </td>
                <td>{{ item.description || '-' }}</td>
                <td>
                    <span class="badge bg-secondary">{{ item.users_count || 0 }}</span>
                </td>
                <td>
                    <small class="text-muted">
                        {{ new Date(item.deleted_at).toLocaleString() }}
                    </small>
                </td>
                <td>
                    <button 
                        @click="restoreRole(item)"
                        class="btn btn-sm btn-success"
                        title="Restore"
                    >
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Restore
                    </button>
                </td>
            </template>
        </DataTable>

        <div v-if="!roles.data || roles.data.length === 0" class="text-center py-5">
            <i class="bi bi-trash fs-1 text-muted mb-3 d-block"></i>
            <h5 class="text-muted">No Trashed Roles</h5>
            <p class="text-muted">All deleted roles will appear here</p>
            <Link :href="route('roles.index')" class="btn btn-primary">
                <i class="bi bi-arrow-left me-1"></i>
                Back to Roles
            </Link>
        </div>
    </AppLayout>
</template>

<style scoped>
.btn-group-sm .btn {
    padding: 4px 8px;
}
</style>
