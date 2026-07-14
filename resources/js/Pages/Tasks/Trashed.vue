<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import DataTable from '@/Components/DataTable.vue'
import { confirmRestore, showSuccessToast, showErrorToast } from '@/utils/notifications'

const props = defineProps({
    tasks: Object,
    filters: Object,
})

const columns = [
    { key: 'title', label: 'Task Name', sortable: true },
    { key: 'project', label: 'Project', sortable: false },
    { key: 'assigned', label: 'Assigned To', sortable: false },
    { key: 'deleted_at', label: 'Deleted At', sortable: true },
    { key: 'actions', label: 'Actions', sortable: false },
]

const restoreTask = async (task) => {
    const confirmed = await confirmRestore(task.title)
    if (!confirmed) return
    
    router.post(route('tasks.restore', task.uuid), {}, {
        preserveScroll: true,
        onSuccess: () => {
            showSuccessToast('Task restored successfully!')
        },
        onError: () => {
            showErrorToast('Failed to restore task')
        }
    })
}
</script>

<template>
    <Head title="Trashed Tasks" />

    <AppLayout>
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Trashed Tasks</h2>
                <p class="text-muted mb-0">Manage deleted tasks</p>
            </div>
            <Link 
                :href="route('tasks.index')" 
                class="btn btn-secondary"
            >
                <i class="bi bi-arrow-left me-1"></i>
                Back to Tasks
            </Link>
        </div>

        <!-- DataTable -->
        <DataTable 
            :data="tasks" 
            :columns="columns"
            :filters="filters"
        >
            <!-- Row Slot -->
            <template #row="{ item }">
                <td>
                    <div>
                        <strong>{{ item.title }}</strong>
                        <br>
                        <small class="text-muted">
                            {{ item.description?.substring(0, 50) }}
                            <span v-if="item.description?.length > 50">...</span>
                        </small>
                    </div>
                </td>
                <td>
                    <span v-if="item.project" class="badge bg-info">
                        {{ item.project.name }}
                    </span>
                    <span v-else class="text-muted">-</span>
                </td>
                <td>
                    <span v-if="item.assigned_user">
                        {{ item.assigned_user.name }}
                    </span>
                    <span v-else class="text-muted">Unassigned</span>
                </td>
                <td>
                    <small class="text-muted">
                        {{ new Date(item.deleted_at).toLocaleString() }}
                    </small>
                </td>
                <td>
                    <button 
                        @click="restoreTask(item)"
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
        <div v-if="!tasks.data || tasks.data.length === 0" class="text-center py-5">
            <i class="bi bi-trash fs-1 text-muted mb-3 d-block"></i>
            <h5 class="text-muted">No Trashed Tasks</h5>
            <p class="text-muted">All deleted tasks will appear here</p>
            <Link 
                :href="route('tasks.index')" 
                class="btn btn-primary"
            >
                <i class="bi bi-arrow-left me-1"></i>
                Back to Tasks
            </Link>
        </div>
    </AppLayout>
</template>

<style scoped>
.btn-group-sm .btn {
    padding: 4px 8px;
}
</style>
