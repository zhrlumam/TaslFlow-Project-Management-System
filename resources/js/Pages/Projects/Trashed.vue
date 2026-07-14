<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import DataTable from '@/Components/DataTable.vue'
import { confirmRestore, showSuccessToast } from '@/utils/notifications'

const props = defineProps({
    projects: Object,
    filters: Object,
})

const columns = [
    { key: 'name', label: 'Project Name', sortable: true },
    { key: 'category', label: 'Category', sortable: false },
    { key: 'deleted_at', label: 'Deleted At', sortable: true },
    { key: 'actions', label: 'Actions', sortable: false },
]

const restoreProject = async (project) => {
    const confirmed = await confirmRestore(project.name)
    if (!confirmed) return
    
    router.post(route('projects.restore', project.uuid), {}, {
        preserveScroll: true,
        onSuccess: () => {
            showSuccessToast('Project restored successfully!')
        }
    })
}
</script>

<template>
    <Head title="Trashed Projects" />

    <AppLayout>
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Trashed Projects</h2>
                <p class="text-muted mb-0">Manage deleted projects</p>
            </div>
            <Link 
                :href="route('projects.index')" 
                class="btn btn-secondary"
            >
                <i class="bi bi-arrow-left me-1"></i>
                Back to Projects
            </Link>
        </div>

        <!-- DataTable -->
        <DataTable 
            :data="projects" 
            :columns="columns"
            :filters="filters"
        >
            <!-- Row Slot -->
            <template #row="{ item }">
                <td>
                    <div>
                        <strong>{{ item.name }}</strong>
                        <br>
                        <small class="text-muted">
                            {{ item.description?.substring(0, 50) }}
                            <span v-if="item.description?.length > 50">...</span>
                        </small>
                    </div>
                </td>
                <td>
                    <span v-if="item.category" class="badge bg-info">
                        {{ item.category.name }}
                    </span>
                    <span v-else class="text-muted">-</span>
                </td>
                <td>
                    <small class="text-muted">
                        {{ new Date(item.deleted_at).toLocaleString() }}
                    </small>
                </td>
                <td>
                    <button 
                        @click="restoreProject(item)"
                        class="btn btn-sm btn-success"
                        title="Restore"
                    >
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Restore
                    </button>
                </td>
            </template>
        </DataTable>

        <!-- Empty State -->
        <div v-if="!projects.data || projects.data.length === 0" class="text-center py-5">
            <i class="bi bi-trash fs-1 text-muted mb-3 d-block"></i>
            <h5 class="text-muted">No Trashed Projects</h5>
            <p class="text-muted">All deleted projects will appear here</p>
            <Link 
                :href="route('projects.index')" 
                class="btn btn-primary"
            >
                <i class="bi bi-arrow-left me-1"></i>
                Back to Projects
            </Link>
        </div>
    </AppLayout>
</template>

<style scoped>
.btn-group-sm .btn {
    padding: 4px 8px;
}
</style>
