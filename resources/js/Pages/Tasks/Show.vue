<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { confirmDelete, showSuccessToast, showErrorToast } from '@/utils/notifications'

const props = defineProps({
    task: Object,
})

const deleteTask = async () => {
    const confirmed = await confirmDelete(props.task.title, 'task')
    if (!confirmed) return
    
    router.delete(route('tasks.destroy', props.task.uuid), {
        onSuccess: () => {
            showSuccessToast('Task deleted successfully!')
            router.visit(route('tasks.index'))
        },
        onError: () => {
            showErrorToast('Failed to delete task')
        }
    })
}

const markComplete = () => {
    router.post(route('tasks.complete', props.task.uuid), {}, {
        onSuccess: () => {
            showSuccessToast('Task marked as completed!')
        },
        onError: () => {
            showErrorToast('Failed to mark task as completed')
        }
    })
}
</script>

<template>
    <Head :title="`Task: ${task.title}`" />

    <AppLayout>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">{{ task.title }}</h2>
                <p class="text-muted mb-0">Task Details</p>
            </div>
            <div class="btn-group">
                <button 
                    v-if="!task.completed"
                    @click="markComplete"
                    class="btn btn-success"
                >
                    <i class="bi bi-check-circle me-1"></i>
                    Mark Complete
                </button>
                <Link :href="route('tasks.edit', task.uuid)" class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i>
                    Edit
                </Link>
                <button @click="deleteTask" class="btn btn-danger">
                    <i class="bi bi-trash me-1"></i>
                    Delete
                </button>
                <Link :href="route('tasks.index')" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Back
                </Link>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-info-circle me-2"></i>
                            Task Information
                        </h5>
                        
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold text-muted" style="width: 150px;">Title:</td>
                                <td>{{ task.title }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Project:</td>
                                <td>
                                    <span v-if="task.project" class="badge bg-info">
                                        {{ task.project.name }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Assigned To:</td>
                                <td>
                                    <span v-if="task.assigned_user">
                                        {{ task.assigned_user.name }} ({{ task.assigned_user.email }})
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Description:</td>
                                <td>
                                    <span v-if="task.description">{{ task.description }}</span>
                                    <span v-else class="text-muted fst-italic">No description</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Deadline:</td>
                                <td>{{ task.deadline ? new Date(task.deadline).toLocaleDateString() : '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Status:</td>
                                <td>
                                    <span :class="task.completed ? 'badge bg-success' : 'badge bg-warning'">
                                        {{ task.completed ? 'Completed' : 'Pending' }}
                                    </span>
                                </td>
                            </tr>
                            <tr v-if="task.attachment">
                                <td class="fw-bold text-muted">Attachment:</td>
                                <td>
                                    <a :href="task.attachment_url" target="_blank" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-file-pdf me-1"></i>
                                        View PDF
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">UUID:</td>
                                <td><code class="text-muted">{{ task.uuid }}</code></td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Created:</td>
                                <td>{{ new Date(task.created_at).toLocaleString() }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Updated:</td>
                                <td>{{ new Date(task.updated_at).toLocaleString() }}</td>
                            </tr>
                        </table>

                        <div v-if="task.project_snapshot" class="mt-4">
                            <h6 class="text-muted">
                                <i class="bi bi-archive me-2"></i>
                                Project Snapshot (Historical)
                            </h6>
                            <div class="bg-light p-3 rounded">
                                <pre class="mb-0"><code>{{ JSON.stringify(task.project_snapshot, null, 2) }}</code></pre>
                            </div>
                        </div>

                        <div v-if="task.assigned_snapshot" class="mt-4">
                            <h6 class="text-muted">
                                <i class="bi bi-person me-2"></i>
                                Assignment Snapshot (Historical)
                            </h6>
                            <div class="bg-light p-3 rounded">
                                <pre class="mb-0"><code>{{ JSON.stringify(task.assigned_snapshot, null, 2) }}</code></pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="bi bi-lightning me-2"></i>
                            Quick Actions
                        </h6>
                        <div class="d-grid gap-2">
                            <button 
                                v-if="!task.completed"
                                @click="markComplete"
                                class="btn btn-success"
                            >
                                <i class="bi bi-check-circle me-1"></i>
                                Mark as Complete
                            </button>
                            <Link :href="route('tasks.edit', task.uuid)" class="btn btn-warning">
                                <i class="bi bi-pencil me-1"></i>
                                Edit Task
                            </Link>
                            <button @click="deleteTask" class="btn btn-danger">
                                <i class="bi bi-trash me-1"></i>
                                Delete Task
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="bi bi-clock-history me-2"></i>
                            Timeline
                        </h6>
                        <div class="timeline">
                            <div class="timeline-item">
                                <small class="text-muted">
                                    <i class="bi bi-plus-circle text-success me-1"></i>
                                    Task created
                                </small>
                                <div class="text-muted small">
                                    {{ new Date(task.created_at).toLocaleDateString() }}
                                </div>
                            </div>
                            <div v-if="task.updated_at !== task.created_at" class="timeline-item mt-2">
                                <small class="text-muted">
                                    <i class="bi bi-pencil text-warning me-1"></i>
                                    Last updated
                                </small>
                                <div class="text-muted small">
                                    {{ new Date(task.updated_at).toLocaleDateString() }}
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
.timeline-item {
    padding-left: 1rem;
    position: relative;
}

.timeline-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0.5rem;
    width: 8px;
    height: 8px;
    background: #dee2e6;
    border-radius: 50%;
}

.table-borderless td {
    padding: 0.5rem 0;
    border: none;
}

.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}
</style>
