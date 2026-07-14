<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import DataTable from '@/Components/DataTable.vue'
import UnauthorizedAlert from '@/Components/UnauthorizedAlert.vue'
import { computed } from 'vue'
import { confirmDelete, showSuccessToast, showErrorToast } from '@/utils/notifications'

const props = defineProps({
    roles: Object,
    filters: Object,
})

const page = usePage()
const can  = computed(() => page.props.can ?? {})

const columns = [
    { key: 'name', label: 'Role Name', sortable: true },
    { key: 'description', label: 'Description', sortable: false },
    { key: 'users_count', label: 'Users', sortable: true },
    { key: 'permissions_count', label: 'Permissions', sortable: false },
    { key: 'actions', label: 'Actions', sortable: false },
]

const deleteRole = async (role) => {
    const confirmed = await confirmDelete(role.name, 'role')
    if (!confirmed) return

    router.delete(route('roles.destroy', role.uuid), {
        preserveScroll: true,
        onSuccess: () => showSuccessToast('Role deleted successfully!'),
        onError: (errors) => {
            if (errors.error) showErrorToast(errors.error)
            else showErrorToast('Failed to delete role')
        }
    })
}
</script>

<template>
    <Head title="Roles" />

    <AppLayout>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Roles</h2>
                <p class="text-muted mb-0">Manage user roles and permissions</p>
            </div>
            <div class="btn-group">
                <Link v-if="can.role_delete" :href="route('roles.trashed')" class="btn btn-secondary">
                    <i class="bi bi-trash me-1"></i> Trash
                </Link>
                <Link v-if="can.role_create" :href="route('roles.create')" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Add Role
                </Link>
            </div>
        </div>

        <UnauthorizedAlert
            v-if="!can.role_create"
            message="Anda hanya dapat melihat daftar role. Aksi Tambah, Edit, dan Hapus hanya tersedia untuk Administrator."
            class="mb-4"
        />

        <DataTable :data="roles" :columns="columns" :filters="filters">
            <template #filters>
                <div class="row g-2">
                    <div class="col-md-6">
                        <input
                            type="date"
                            class="form-control"
                            placeholder="From Date"
                            title="From Created Date"
                            :value="filters.date_from"
                            @change="(e) => router.get(route('roles.index'), { ...filters, date_from: e.target.value })"
                        />
                    </div>
                    <div class="col-md-6">
                        <input
                            type="date"
                            class="form-control"
                            placeholder="To Date"
                            title="To Created Date"
                            :value="filters.date_to"
                            @change="(e) => router.get(route('roles.index'), { ...filters, date_to: e.target.value })"
                        />
                    </div>
                </div>
            </template>

            <template #row="{ item }">
                <td>
                    <div>
                        <strong>{{ item.name }}</strong>
                        <br>
                        <small v-if="['Administrator', 'Manager', 'Staff'].includes(item.name)" class="badge bg-secondary">
                            System Role
                        </small>
                    </div>
                </td>
                <td>
                    <span v-if="item.description" class="text-muted">{{ item.description }}</span>
                    <span v-else class="text-muted fst-italic">No description</span>
                </td>
                <td>
                    <span class="badge bg-info">{{ item.users_count || 0 }}</span>
                </td>
                <td>
                    <span class="badge bg-success">{{ item.permissions ? item.permissions.length : 0 }}</span>
                </td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <Link :href="route('roles.show', item.uuid)" class="btn btn-info" title="View">
                            <i class="bi bi-eye"></i>
                        </Link>

                        <Link v-if="can.role_edit" :href="route('roles.edit', item.uuid)" class="btn btn-warning" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </Link>
                        <span v-else class="btn btn-outline-secondary disabled" title="Tidak ada izin edit role">
                            <i class="bi bi-lock"></i>
                        </span>

                        <button
                            v-if="can.role_delete"
                            @click="deleteRole(item)"
                            class="btn btn-danger"
                            title="Delete"
                            :disabled="['Administrator', 'Manager', 'Staff'].includes(item.name)"
                        >
                            <i class="bi bi-trash"></i>
                        </button>
                        <span v-else class="btn btn-outline-secondary disabled" title="Tidak ada izin hapus role">
                            <i class="bi bi-lock"></i>
                        </span>
                    </div>
                </td>
            </template>
        </DataTable>
    </AppLayout>
</template>

<style scoped>
.btn-group-sm .btn { padding: 4px 8px; }
.btn.disabled { pointer-events: none; opacity: 0.45; }
</style>
