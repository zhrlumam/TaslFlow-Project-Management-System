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

const viewPdf = () => {
    // Open in new tab - browser will handle inline display
    const win = window.open(props.task.attachment_url, '_blank')
    if (win) {
        win.focus()
    } else {
        showErrorToast('Please allow popups for this website to view PDF')
    }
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
                                    <button 
                                        @click="viewPdf" 
                                        class="btn btn-sm btn-danger me-2"
                                    >
                                        <i class="bi bi-file-pdf me-1"></i>
                                        Open in New Tab
                                    </button>
                                    <a 
                                        :href="task.attachment_url" 
                                        download 
                                        class="btn btn-sm btn-outline-secondary"
                                    >
                                        <i class="bi bi-download me-1"></i>
                                        Download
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

                        <!-- PDF Viewer Section -->
<div v-if="task.attachment" class="mt-4">
                            <h5 class="card-title mb-3">
                                <i class="bi bi-file-pdf-fill text-danger me-2"></i>
                                PDF Attachment
                            </h5>
                            <div class="pdf-viewer-container">
                                <div class="pdf-viewer-header">
                                    <span class="pdf-filename">
                                        <i class="bi bi-paperclip me-2"></i>
                                        {{ task.attachment.split('/').pop() || 'attachment.pdf' }}
                                    </span>
                                    <div class="pdf-actions">
                                        <button 
                                            @click="viewPdf" 
                                            class="btn btn-sm btn-outline-light"
                                            title="Open in new tab"
                                        >
                                            <i class="bi bi-box-arrow-up-right me-1"></i>
                                            New Tab
                                        </button>
                                        <a 
                                            :href="task.attachment_url" 
                                            download 
                                            class="btn btn-sm btn-outline-light"
                                            title="Download PDF"
                                        >
                                            <i class="bi bi-download me-1"></i>
                                            Download
                                        </a>
                                    </div>
                                </div>
                                <div class="pdf-viewer-body">
                                    <object 
                                        :data="task.attachment_url + '#toolbar=1&navpanes=1&scrollbar=1'" 
                                        type="application/pdf"
                                        class="pdf-object"
                                    >
                                        <div class="pdf-fallback">
                                            <div class="text-center py-5">
                                                <i class="bi bi-file-pdf" style="font-size: 64px; color: #dc3545;"></i>
                                                <h5 class="mt-3">PDF Preview Not Available</h5>
                                                <p class="text-muted mb-4">Your browser doesn't support inline PDF viewing.</p>
                                                <div class="d-flex gap-2 justify-content-center">
                                                    <button 
                                                        @click="viewPdf" 
                                                        class="btn btn-danger"
                                                    >
                                                        <i class="bi bi-box-arrow-up-right me-2"></i>
                                                        Open in New Tab
                                                    </button>
                                                    <a 
                                                        :href="task.attachment_url" 
                                                        download 
                                                        class="btn btn-outline-secondary"
                                                    >
                                                        <i class="bi bi-download me-2"></i>
                                                        Download PDF
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </object>
                                </div>
                            </div>
                        </div>

                        <!-- Historical Snapshots -->
                        <div v-if="task.project_snapshot || task.assigned_snapshot" class="mt-4">
                            <h5 class="card-title mb-3">
                                <i class="bi bi-clock-history me-2"></i>
                                Historical Snapshots
                            </h5>
                            <div class="alert alert-info mb-3">
                                <i class="bi bi-info-circle me-2"></i>
                                <small>Historical snapshots preserve the original data at the time this task was created, even if the project or user is later modified or deleted.</small>
                            </div>

                            <!-- Project Snapshot -->
                            <div v-if="task.project_snapshot" class="snapshot-card mb-3">
                                <div class="snapshot-header">
                                    <i class="bi bi-folder2 me-2"></i>
                                    <strong>Project Snapshot</strong>
                                    <span class="badge bg-secondary ms-2">Original Data</span>
                                </div>
                                <div class="snapshot-body">
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <div class="snapshot-item">
                                                <label class="text-muted small">Project ID</label>
                                                <div class="fw-semibold">#{{ task.project_snapshot.id }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="snapshot-item">
                                                <label class="text-muted small">Project UUID</label>
                                                <div class="fw-semibold text-truncate">
                                                    <code class="small">{{ task.project_snapshot.uuid }}</code>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="snapshot-item">
                                                <label class="text-muted small">Project Name</label>
                                                <div class="fw-semibold">
                                                    <i class="bi bi-folder me-1 text-primary"></i>
                                                    {{ task.project_snapshot.name }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="snapshot-item">
                                                <label class="text-muted small">Category</label>
                                                <div class="fw-semibold">
                                                    <span v-if="task.project_snapshot.category_name" class="badge bg-info">
                                                        {{ task.project_snapshot.category_name }}
                                                    </span>
                                                    <span v-else class="text-muted fst-italic small">No category</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Assignment Snapshot -->
                            <div v-if="task.assigned_snapshot" class="snapshot-card">
                                <div class="snapshot-header">
                                    <i class="bi bi-person-check me-2"></i>
                                    <strong>Assignment Snapshot</strong>
                                    <span class="badge bg-secondary ms-2">Original Data</span>
                                </div>
                                <div class="snapshot-body">
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <div class="snapshot-item">
                                                <label class="text-muted small">User ID</label>
                                                <div class="fw-semibold">#{{ task.assigned_snapshot.id }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="snapshot-item">
                                                <label class="text-muted small">User UUID</label>
                                                <div class="fw-semibold text-truncate">
                                                    <code class="small">{{ task.assigned_snapshot.uuid }}</code>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="snapshot-item">
                                                <label class="text-muted small">Assigned To</label>
                                                <div class="fw-semibold">
                                                    <i class="bi bi-person-circle me-1 text-success"></i>
                                                    {{ task.assigned_snapshot.name }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="snapshot-item">
                                                <label class="text-muted small">Email Address</label>
                                                <div class="fw-semibold">
                                                    <i class="bi bi-envelope me-1 text-muted"></i>
                                                    {{ task.assigned_snapshot.email }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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

/* Historical Snapshots Styling */
.snapshot-card {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    overflow: hidden;
    background: #ffffff;
    transition: all 0.3s ease;
}

.snapshot-card:hover {
    border-color: #0d6efd;
    box-shadow: 0 4px 8px rgba(13, 110, 253, 0.1);
}

.snapshot-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 12px 16px;
    border-bottom: 2px solid #dee2e6;
    display: flex;
    align-items: center;
    font-size: 14px;
}

.snapshot-header i {
    font-size: 18px;
    color: #0d6efd;
}

.snapshot-body {
    padding: 16px;
    background: #f8f9fa;
}

.snapshot-item {
    margin-bottom: 8px;
}

.snapshot-item label {
    display: block;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
    color: #6c757d;
}

.snapshot-item .fw-semibold {
    font-size: 14px;
    color: #212529;
    display: flex;
    align-items: center;
    word-break: break-word;
}

.snapshot-item code {
    font-size: 11px;
    background: #fff;
    padding: 2px 6px;
    border-radius: 4px;
    color: #6c757d;
    border: 1px solid #dee2e6;
}

/* Alert styling */
.alert-info {
    background: #cfe2ff;
    border: 1px solid #9ec5fe;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 13px;
    color: #084298;
}

.alert-info i {
    font-size: 16px;
    vertical-align: middle;
}

/* Badge improvements */
.badge {
    font-size: 11px;
    padding: 4px 8px;
    font-weight: 600;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .snapshot-body {
        padding: 12px;
    }
    
    .snapshot-item .fw-semibold {
        font-size: 13px;
    }
    
    .snapshot-header {
        padding: 10px 12px;
        font-size: 13px;
    }
}

/* PDF Viewer Styling */
.pdf-viewer-container {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    overflow: hidden;
    background: #ffffff;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.pdf-viewer-header {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    padding: 12px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: white;
}

.pdf-filename {
    font-size: 14px;
    font-weight: 600;
    display: flex;
    align-items: center;
    flex: 1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.pdf-actions {
    display: flex;
    gap: 8px;
}

.pdf-actions .btn {
    border-color: rgba(255, 255, 255, 0.5);
    color: white;
}

.pdf-actions .btn:hover {
    background: rgba(255, 255, 255, 0.2);
    border-color: white;
}

.pdf-viewer-body {
    background: #525659;
    padding: 0;
    height: 600px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

.pdf-object {
    width: 100%;
    height: 100%;
    border: none;
    display: block;
}

.pdf-fallback {
    width: 100%;
    height: 100%;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
}

.pdf-fallback .text-center {
    max-width: 500px;
}

/* Responsive PDF viewer */
@media (max-width: 768px) {
    .pdf-viewer-body {
        height: 400px;
    }
    
    .pdf-viewer-header {
        flex-direction: column;
        gap: 10px;
        align-items: flex-start;
    }
    
    .pdf-actions {
        width: 100%;
        justify-content: flex-end;
    }
}
</style>
