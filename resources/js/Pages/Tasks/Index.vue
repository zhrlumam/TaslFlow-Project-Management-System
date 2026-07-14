<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import DataTable from '@/Components/DataTable.vue'
import UnauthorizedAlert from '@/Components/UnauthorizedAlert.vue'
import { computed } from 'vue'
import { confirmDelete, showSuccessToast, showErrorToast } from '@/utils/notifications'

const props = defineProps({
    tasks: Object,
    filters: Object,
})

const page = usePage()
const can = computed(() => page.props.can ?? {})

const columns = [
    { key: 'title', label: 'Task Name', sortable: true },
    { key: 'project', label: 'Project', sortable: false },
    { key: 'assigned', label: 'Assigned To', sortable: false },
    { key: 'deadline', label: 'Deadline', sortable: true },
    { key: 'status', label: 'Status', sortable: true },
    { key: 'actions', label: 'Actions', sortable: false },
]

const deleteTask = async (task) => {
    const confirmed = await confirmDelete(task.title, 'task')
    if (!confirmed) return

    router.delete(route('tasks.destroy', task.uuid), {
        preserveScroll: true,
        onSuccess: () => showSuccessToast('Task deleted successfully!'),
        onError: () => showErrorToast('Failed to delete task'),
    })
}

const markComplete = (task) => {
    router.post(route('tasks.complete', task.uuid), {}, {
        preserveScroll: true,
        onSuccess: () => showSuccessToast('Task marked as completed!'),
        onError: () => showErrorToast('Failed to mark task as completed'),
    })
}
</script>

<template>
    <Head title="Tasks" />

    <AppLayout>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Tasks</h2>
                <p class="text-muted mb-0">Manage project tasks and assignments</p>
            </div>
            <div class="btn-group">
                <Link v-if="can.task_delete" :href="route('tasks.trashed')" class="btn btn-secondary">
                    <i class="bi bi-trash me-1"></i> Trash
                </Link>
                <Link v-if="can.task_create" :href="route('tasks.create')" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Add Task
                </Link>
            </div>
        </div>

        <UnauthorizedAlert
            v-if="!can.task_create && !can.task_edit"
            message="Anda hanya dapat melihat dan menyelesaikan task yang ditugaskan kepada Anda."
            class="mb-4"
        />

        <DataTable :data="tasks" :columns="columns" :filters="filters">
            <template #filters>
                <div class="row g-2">
                    <div class="col-md-4">
                        <select
                            class="form-select"
                            :value="filters.completed"
                            @change="(e) => router.get(route('tasks.index'), { ...filters, completed: e.target.value })"
                        >
                            <option value="">All Status</option>
                            <option value="0">Pending</option>
                            <option value="1">Completed</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input
                            type="date"
                            class="form-control"
                            placeholder="Deadline From"
                            title="Deadline From"
                            :value="filters.deadline_from"
                            @change="(e) => router.get(route('tasks.index'), { ...filters, deadline_from: e.target.value })"
                        />
                    </div>
                    <div class="col-md-4">
                        <input
                            type="date"
                            class="form-control"
                            placeholder="Deadline To"
                            title="Deadline To"
                            :value="filters.deadline_to"
                            @change="(e) => router.get(route('tasks.index'), { ...filters, deadline_to: e.target.value })"
                        />
                    </div>
                </div>
            </template>

            <template #row="{ item }">
                <td>
                    <div>
                        <strong>{{ item.title }}</strong><br>
                        <small class="text-muted">
                            {{ item.description?.substring(0, 50) }}
                            <span v-if="item.description?.length > 50">...</span>
                        </small>
                    </div>
                </td>
                <td>
                    <span v-if="item.project" class="badge bg-info">{{ item.project.name }}</span>
                    <span v-else class="text-muted">-</span>
                </td>
                <td>
                    <span v-if="item.assigned_user">{{ item.assigned_user.name }}</span>
                    <span v-else class="text-muted">Unassigned</span>
                </td>
                <td>
                    <small class="text-muted">
                        {{ item.deadline ? new Date(item.deadline).toLocaleDateString() : '-' }}
                    </small>
                </td>
                <td>
                    <span :class="item.completed ? 'badge bg-success' : 'badge bg-warning'">
                        {{ item.completed ? 'Completed' : 'Pending' }}
                    </span>
                </td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <!-- Complete: semua role yg punya akses task -->
                        <button
                            v-if="!item.completed"
                            @click="markComplete(item)"
                            class="btn btn-success"
                            title="Mark as Complete"
                        >
                            <i class="bi bi-check-circle"></i>
                        </button>

                        <Link :href="route('tasks.show', item.uuid)" class="btn btn-info" title="View">
                            <i class="bi bi-eye"></i>
                        </Link>

                        <Link v-if="can.task_edit" :href="route('tasks.edit', item.uuid)" class="btn btn-warning" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </Link>
                        <span v-else class="btn btn-outline-secondary disabled" title="Tidak ada izin edit">
                            <i class="bi bi-lock"></i>
                        </span>

                        <button v-if="can.task_delete" @click="deleteTask(item)" class="btn btn-danger" title="Delete">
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
