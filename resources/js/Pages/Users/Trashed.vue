<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import DataTable from '@/Components/DataTable.vue'
import { confirmRestore, showSuccessToast, showErrorToast } from '@/utils/notifications'

const props = defineProps({
    users: Object,
    filters: Object,
})

const columns = [
    { key: 'name', label: 'Name', sortable: true },
    { key: 'email', label: 'Email', sortable: true },
    { key: 'role', label: 'Role', sortable: false },
    { key: 'deleted_at', label: 'Deleted At', sortable: true },
    { key: 'actions', label: 'Actions', sortable: false },
]

const restoreUser = async (user) => {
    const confirmed = await confirmRestore(user.name)
    if (!confirmed) return
    
    router.post(route('users.restore', user.uuid), {}, {
        preserveScroll: true,
        onSuccess: () => {
            showSuccessToast('User restored successfully!')
        },
        onError: () => {
            showErrorToast('Failed to restore user')
        }
    })
}
</script>

<template>
    <Head title="Trashed Users" />

    <AppLayout>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Trashed Users</h2>
                <p class="text-muted mb-0">Manage deleted users</p>
            </div>
            <Link :href="route('users.index')" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Back to Users
            </Link>
        </div>

        <DataTable 
            :data="users" 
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
                <td>{{ item.email }}</td>
                <td>
                    <span v-if="item.roles && item.roles.length > 0" class="badge bg-primary">
                        {{ item.roles[0].name }}
                    </span>
                    <span v-else class="text-muted">No Role</span>
                </td>
                <td>
                    <small class="text-muted">
                        {{ new Date(item.deleted_at).toLocaleString() }}
                    </small>
                </td>
                <td>
                    <button 
                        @click="restoreUser(item)"
                        class="btn btn-sm btn-success"
                        title="Restore"
                    >
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Restore
                    </button>
                </td>
            </template>
        </DataTable>

        <div v-if="!users.data || users.data.length === 0" class="text-center py-5">
            <i class="bi bi-trash fs-1 text-muted mb-3 d-block"></i>
            <h5 class="text-muted">No Trashed Users</h5>
            <p class="text-muted">All deleted users will appear here</p>
            <Link :href="route('users.index')" class="btn btn-primary">
                <i class="bi bi-arrow-left me-1"></i>
                Back to Users
            </Link>
        </div>
    </AppLayout>
</template>

<style scoped>
.btn-group-sm .btn {
    padding: 4px 8px;
}
</style>
