<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import DataTable from '@/Components/DataTable.vue'
import UnauthorizedAlert from '@/Components/UnauthorizedAlert.vue'
import { computed } from 'vue'
import { confirmDelete, showSuccessToast, showErrorToast } from '@/utils/notifications'

const props = defineProps({
    users: Object,
    filters: Object,
})

const page = usePage()
const can = computed(() => page.props.can ?? {})

const columns = [
    { key: 'name', label: 'Name', sortable: true },
    { key: 'email', label: 'Email', sortable: true },
    { key: 'role', label: 'Role', sortable: false },
    { key: 'phone', label: 'Phone', sortable: false },
    { key: 'status', label: 'Status', sortable: true },
    { key: 'actions', label: 'Actions', sortable: false },
]

const deleteUser = async (user) => {
    const confirmed = await confirmDelete(user.name, 'user')
    if (!confirmed) return

    router.delete(route('users.destroy', user.uuid), {
        preserveScroll: true,
        onSuccess: () => showSuccessToast('User deleted successfully!'),
        onError: () => showErrorToast('Failed to delete user'),
    })
}
</script>

<template>
    <Head title="Users" />

    <AppLayout>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Users</h2>
                <p class="text-muted mb-0">Manage system users and access</p>
            </div>
            <div class="btn-group">
                <Link v-if="can.user_delete" :href="route('users.trashed')" class="btn btn-secondary">
                    <i class="bi bi-trash me-1"></i> Trash
                </Link>
                <Link v-if="can.user_create" :href="route('users.create')" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Add User
                </Link>
            </div>
        </div>

        <UnauthorizedAlert
            v-if="!can.user_create"
            message="Anda hanya dapat melihat daftar user. Aksi Tambah, Edit, dan Hapus tidak tersedia untuk role Anda."
            class="mb-4"
        />

        <DataTable :data="users" :columns="columns" :filters="filters">
            <template #filters>
                <div class="row g-2">
                    <div class="col-md-4">
                        <select
                            class="form-select"
                            :value="filters.is_active"
                            @change="(e) => router.get(route('users.index'), { ...filters, is_active: e.target.value })"
                        >
                            <option value="">All Status</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input
                            type="date"
                            class="form-control"
                            placeholder="From Reg Date"
                            title="From Registered Date"
                            :value="filters.date_from"
                            @change="(e) => router.get(route('users.index'), { ...filters, date_from: e.target.value })"
                        />
                    </div>
                    <div class="col-md-4">
                        <input
                            type="date"
                            class="form-control"
                            placeholder="To Reg Date"
                            title="To Registered Date"
                            :value="filters.date_to"
                            @change="(e) => router.get(route('users.index'), { ...filters, date_to: e.target.value })"
                        />
                    </div>
                </div>
            </template>

            <template #row="{ item }">
                <td>
                    <div>
                        <strong>{{ item.name }}</strong><br>
                        <small class="text-muted">{{ item.uuid }}</small>
                    </div>
                </td>
                <td>{{ item.email }}</td>
                <td>
                    <span v-if="item.roles?.length" class="badge bg-primary">{{ item.roles[0].name }}</span>
                    <span v-else class="text-muted">No Role</span>
                </td>
                <td>
                    <span v-if="item.phone">{{ item.phone }}</span>
                    <span v-else class="text-muted">-</span>
                </td>
                <td>
                    <span :class="item.is_active ? 'badge bg-success' : 'badge bg-danger'">
                        {{ item.is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <Link :href="route('users.show', item.uuid)" class="btn btn-info" title="View">
                            <i class="bi bi-eye"></i>
                        </Link>

                        <Link v-if="can.user_edit" :href="route('users.edit', item.uuid)" class="btn btn-warning" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </Link>
                        <span v-else class="btn btn-outline-secondary disabled" title="Tidak ada izin edit">
                            <i class="bi bi-lock"></i>
                        </span>

                        <button v-if="can.user_delete" @click="deleteUser(item)" class="btn btn-danger" title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                        <span v-else class="btn btn-outline-secondary disabled" title="Tidak ada izin hapus">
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
