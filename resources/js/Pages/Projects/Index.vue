<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import DataTable from '@/Components/DataTable.vue'
import UnauthorizedAlert from '@/Components/UnauthorizedAlert.vue'
import { computed } from 'vue'
import { confirmDelete, showSuccessToast } from '@/utils/notifications'

const props = defineProps({
    projects: Object,
    filters: Object,
})

const page = usePage()
const can = computed(() => page.props.can ?? {})

const columns = [
    { key: 'name', label: 'Project Name', sortable: true },
    { key: 'category', label: 'Category', sortable: false },
    { key: 'start_date', label: 'Start Date', sortable: true },
    { key: 'end_date', label: 'End Date', sortable: true },
    { key: 'is_active', label: 'Status', sortable: true },
    { key: 'created_at', label: 'Created At', sortable: true },
    { key: 'actions', label: 'Actions', sortable: false },
]

const deleteProject = async (project) => {
    const confirmed = await confirmDelete(project.name, 'project')
    if (!confirmed) return

    router.delete(route('projects.destroy', project.uuid), {
        preserveScroll: true,
        onSuccess: () => showSuccessToast('Project deleted successfully!'),
    })
}
</script>

<template>
    <Head title="Projects" />

    <AppLayout>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Projects</h2>
                <p class="text-muted mb-0">Manage project portfolio</p>
            </div>
            <div class="btn-group">
                <Link v-if="can.project_delete" :href="route('projects.trashed')" class="btn btn-secondary">
                    <i class="bi bi-trash me-1"></i> Trash
                </Link>
                <Link v-if="can.project_create" :href="route('projects.create')" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Add Project
                </Link>
            </div>
        </div>

        <UnauthorizedAlert
            v-if="!can.project_create"
            message="Anda hanya dapat melihat daftar project. Aksi Tambah, Edit, dan Hapus tidak tersedia untuk role Anda."
            class="mb-4"
        />

        <DataTable :data="projects" :columns="columns" :filters="filters">
            <template #filters>
                <div class="row g-2">
                    <div class="col-md-4">
                        <select
                            class="form-select"
                            :value="filters.is_active"
                            @change="(e) => router.get(route('projects.index'), { ...filters, is_active: e.target.value })"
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
                            placeholder="Start Date From"
                            title="Start Date From"
                            :value="filters.start_date_from"
                            @change="(e) => router.get(route('projects.index'), { ...filters, start_date_from: e.target.value })"
                        />
                    </div>
                    <div class="col-md-4">
                        <input
                            type="date"
                            class="form-control"
                            placeholder="Start Date To"
                            title="Start Date To"
                            :value="filters.start_date_to"
                            @change="(e) => router.get(route('projects.index'), { ...filters, start_date_to: e.target.value })"
                        />
                    </div>
                </div>
            </template>

            <template #row="{ item }">
                <td>
                    <div>
                        <strong>{{ item.name }}</strong><br>
                        <small class="text-muted">
                            {{ item.description?.substring(0, 50) }}
                            <span v-if="item.description?.length > 50">...</span>
                        </small>
                    </div>
                </td>
                <td>
                    <span v-if="item.category" class="badge bg-info">{{ item.category.name }}</span>
                    <span v-else class="text-muted">-</span>
                </td>
                <td>
                    <small class="text-muted">
                        {{ item.start_date ? new Date(item.start_date).toLocaleDateString() : '-' }}
                    </small>
                </td>
                <td>
                    <small class="text-muted">
                        {{ item.end_date ? new Date(item.end_date).toLocaleDateString() : '-' }}
                    </small>
                </td>
                <td>
                    <span :class="item.is_active ? 'badge bg-success' : 'badge bg-danger'">
                        {{ item.is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <small class="text-muted">
                        {{ new Date(item.created_at).toLocaleDateString() }}
                    </small>
                </td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <Link :href="route('projects.show', item.uuid)" class="btn btn-info" title="View">
                            <i class="bi bi-eye"></i>
                        </Link>

                        <Link v-if="can.project_edit" :href="route('projects.edit', item.uuid)" class="btn btn-warning" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </Link>
                        <span v-else class="btn btn-outline-secondary disabled" title="Tidak ada izin edit">
                            <i class="bi bi-lock"></i>
                        </span>

                        <button v-if="can.project_delete" @click="deleteProject(item)" class="btn btn-danger" title="Delete">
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
