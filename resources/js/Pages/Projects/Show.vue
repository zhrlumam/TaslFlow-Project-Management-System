<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { confirmDelete } from '@/utils/notifications'

const props = defineProps({
    project: Object,
    tasks: Object,
})

const deleteProject = async () => {
    const confirmed = await confirmDelete(props.project.name, 'project')
    if (!confirmed) return
    
    router.delete(route('projects.destroy', props.project.uuid), {
        onSuccess: () => {
            router.visit(route('projects.index'))
        }
    })
}

const viewPdf = () => {
    // Open in new tab - browser will handle inline display
    const win = window.open(props.project.attachment_url, '_blank')
    if (win) {
        win.focus()
    } else {
        alert('Please allow popups for this website to view PDF')
    }
}
</script>

<template>
    <Head :title="`Project: ${project.name}`" />

    <AppLayout>
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">{{ project.name }}</h2>
                <p class="text-muted mb-0">Project Details</p>
            </div>
            <div class="btn-group">
                <Link 
                    :href="route('projects.edit', project.uuid)" 
                    class="btn btn-warning"
                >
                    <i class="bi bi-pencil me-1"></i>
                    Edit
                </Link>
                <button 
                    @click="deleteProject"
                    class="btn btn-danger"
                >
                    <i class="bi bi-trash me-1"></i>
                    Delete
                </button>
                <Link 
                    :href="route('projects.index')" 
                    class="btn btn-secondary"
                >
                    <i class="bi bi-arrow-left me-1"></i>
                    Back to List
                </Link>
            </div>
        </div>

        <div class="row">
            <!-- Project Information -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-info-circle me-2"></i>
                            Project Information
                        </h5>
                        
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold text-muted" style="width: 150px;">Name:</td>
                                <td>{{ project.name }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Category:</td>
                                <td>
                                    <span v-if="project.category" class="badge bg-info">
                                        {{ project.category.name }}
                                    </span>
                                    <span v-else class="text-muted">-</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Description:</td>
                                <td>
                                    <span v-if="project.description">{{ project.description }}</span>
                                    <span v-else class="text-muted fst-italic">No description available</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Start Date:</td>
                                <td>{{ project.start_date ? new Date(project.start_date).toLocaleDateString() : '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">End Date:</td>
                                <td>{{ project.end_date ? new Date(project.end_date).toLocaleDateString() : '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Status:</td>
                                <td>
                                    <span 
                                        :class="project.is_active ? 'badge bg-success' : 'badge bg-danger'"
                                    >
                                        {{ project.is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                            <tr v-if="project.attachment">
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
                                        :href="project.attachment_url" 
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
                                <td>
                                    <code class="text-muted">{{ project.uuid }}</code>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Created:</td>
                                <td>
                                    {{ new Date(project.created_at).toLocaleString() }}
                                    <small class="text-muted ms-2">
                                        ({{ new Date(project.created_at).toLocaleDateString() }})
                                    </small>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Last Updated:</td>
                                <td>
                                    {{ new Date(project.updated_at).toLocaleString() }}
                                    <small class="text-muted ms-2">
                                        ({{ new Date(project.updated_at).toLocaleDateString() }})
                                    </small>
                                </td>
                            </tr>
                            <tr v-if="project.creator">
                                <td class="fw-bold text-muted">Created By:</td>
                                <td>{{ project.creator.name }} ({{ project.creator.email }})</td>
                            </tr>
                        </table>

                        <!-- PDF Viewer Section -->
                        <div v-if="project.attachment" class="mt-4">
                            <h5 class="card-title mb-3">
                                <i class="bi bi-file-pdf-fill text-danger me-2"></i>
                                PDF Attachment
                            </h5>
                            <div class="pdf-viewer-container">
                                <div class="pdf-viewer-header">
                                    <span class="pdf-filename">
                                        <i class="bi bi-paperclip me-2"></i>
                                        {{ project.attachment.split('/').pop() || 'attachment.pdf' }}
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
                                            :href="project.attachment_url" 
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
                                        :data="project.attachment_url + '#toolbar=1&navpanes=1&scrollbar=1'" 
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
                                                        :href="project.attachment_url" 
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

                        <!-- Metadata Section -->
                        <div v-if="project.metadata && Object.keys(project.metadata).length > 0" class="mt-4">
                            <h6 class="text-muted">
                                <i class="bi bi-code-square me-2"></i>
                                Metadata (JSON)
                            </h6>
                            <div class="bg-light p-3 rounded">
                                <pre class="mb-0"><code>{{ JSON.stringify(project.metadata, null, 2) }}</code></pre>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Related Tasks -->
                <div v-if="tasks && tasks.data && tasks.data.length > 0" class="card mt-4">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-check2-square me-2"></i>
                            Related Tasks
                            <span class="badge bg-primary ms-2">{{ tasks.total }}</span>
                        </h5>

                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Task Name</th>
                                        <th>Assigned To</th>
                                        <th>Status</th>
                                        <th>Deadline</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="task in tasks.data" :key="task.uuid">
                                        <td>
                                            <strong>{{ task.name }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                {{ task.description?.substring(0, 40) }}
                                                <span v-if="task.description?.length > 40">...</span>
                                            </small>
                                        </td>
                                        <td>
                                            <span v-if="task.assigned_user">
                                                {{ task.assigned_user.name }}
                                            </span>
                                            <span v-else class="text-muted">Unassigned</span>
                                        </td>
                                        <td>
                                            <span 
                                                :class="task.completed ? 'badge bg-success' : 'badge bg-warning'"
                                            >
                                                {{ task.completed ? 'Completed' : 'Pending' }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ task.deadline ? new Date(task.deadline).toLocaleDateString() : '-' }}
                                            </small>
                                        </td>
                                        <td>
                                            <Link 
                                                :href="route('tasks.show', task.uuid)" 
                                                class="btn btn-sm btn-info"
                                                title="View Task"
                                            >
                                                <i class="bi bi-eye"></i>
                                            </Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Tasks Pagination -->
                        <div v-if="tasks.last_page > 1" class="mt-3">
                            <nav>
                                <ul class="pagination pagination-sm justify-content-center mb-0">
                                    <li class="page-item" :class="{ disabled: !tasks.prev_page_url }">
                                        <Link 
                                            :href="tasks.prev_page_url"
                                            class="page-link"
                                        >
                                            Previous
                                        </Link>
                                    </li>
                                    
                                    <li 
                                        v-for="page in tasks.links.slice(1, -1)" 
                                        :key="page.label"
                                        class="page-item"
                                        :class="{ active: page.active }"
                                    >
                                        <Link 
                                            :href="page.url"
                                            class="page-link"
                                            v-html="page.label"
                                        ></Link>
                                    </li>
                                    
                                    <li class="page-item" :class="{ disabled: !tasks.next_page_url }">
                                        <Link 
                                            :href="tasks.next_page_url"
                                            class="page-link"
                                        >
                                            Next
                                        </Link>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>

                <!-- Empty State for Tasks -->
                <div v-else class="card mt-4">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-check2-square fs-1 text-muted mb-3"></i>
                        <h6 class="text-muted">No Tasks Found</h6>
                        <p class="text-muted mb-3">This project doesn't have any tasks yet.</p>
                        <Link 
                            :href="route('tasks.create')" 
                            class="btn btn-primary btn-sm"
                        >
                            <i class="bi bi-plus-circle me-1"></i>
                            Create Task
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-md-4">
                <!-- Quick Actions -->
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="bi bi-lightning me-2"></i>
                            Quick Actions
                        </h6>
                        <div class="d-grid gap-2">
                            <Link 
                                :href="route('projects.edit', project.uuid)" 
                                class="btn btn-warning"
                            >
                                <i class="bi bi-pencil me-1"></i>
                                Edit Project
                            </Link>
                            <Link 
                                :href="route('tasks.create', { project: project.uuid })" 
                                class="btn btn-success"
                            >
                                <i class="bi bi-plus-circle me-1"></i>
                                Create Task
                            </Link>
                            <button 
                                @click="deleteProject"
                                class="btn btn-danger"
                            >
                                <i class="bi bi-trash me-1"></i>
                                Delete Project
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="bi bi-bar-chart me-2"></i>
                            Statistics
                        </h6>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="text-center">
                                    <div class="fs-4 fw-bold text-primary">
                                        {{ tasks ? tasks.total : 0 }}
                                    </div>
                                    <small class="text-muted">Total Tasks</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center">
                                    <div class="fs-4 fw-bold text-success">
                                        {{ tasks ? tasks.data.filter(t => t.completed).length : 0 }}
                                    </div>
                                    <small class="text-muted">Completed</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="bi bi-clock-history me-2"></i>
                            Recent Activity
                        </h6>
                        <div class="timeline">
                            <div class="timeline-item">
                                <small class="text-muted">
                                    <i class="bi bi-plus-circle text-success me-1"></i>
                                    Project created
                                </small>
                                <div class="text-muted small">
                                    {{ new Date(project.created_at).toLocaleDateString() }}
                                </div>
                            </div>
                            <div v-if="project.updated_at !== project.created_at" class="timeline-item mt-2">
                                <small class="text-muted">
                                    <i class="bi bi-pencil text-warning me-1"></i>
                                    Last updated
                                </small>
                                <div class="text-muted small">
                                    {{ new Date(project.updated_at).toLocaleDateString() }}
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

pre code {
    font-size: 0.85rem;
    color: #6c757d;
}

.table-borderless td {
    padding: 0.5rem 0;
    border: none;
}

.btn-group .btn {
    border-radius: 0.375rem;
    margin-left: 0.25rem;
}

.btn-group .btn:first-child {
    margin-left: 0;
}

.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.card-title {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 1rem;
    color: #2c3e50;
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
