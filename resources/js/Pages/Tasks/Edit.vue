<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { showSuccessToast, showErrorToast, showValidationErrors } from '@/utils/notifications'

const props = defineProps({
    task: Object,
    projects: Array,
    users: Array
})

const form = useForm({
    project_id: props.task.project_id,
    assigned_to: props.task.assigned_to,
    title: props.task.title,
    description: props.task.description,
    attachment: null,
    deadline: props.task.deadline ? props.task.deadline.split(' ')[0] : '',
    completed: props.task.completed,
    metadata: props.task.metadata || {}
})

const handleFileChange = (event) => {
    const file = event.target.files[0]
    if (file) {
        if (file.type !== 'application/pdf') {
            showErrorToast('Only PDF files are allowed')
            event.target.value = ''
            form.attachment = null
            return
        }
        
        const fileSizeKB = file.size / 1024
        if (fileSizeKB < 100 || fileSizeKB > 500) {
            showErrorToast('File size must be between 100KB and 500KB')
            event.target.value = ''
            form.attachment = null
            return
        }
        
        form.attachment = file
    }
}

const submit = () => {
    form.transform((data) => ({
        ...data,
        _method: 'PUT'
    })).post(route('tasks.update', props.task.uuid), {
        forceFormData: true,
        onSuccess: () => {
            showSuccessToast('Task updated successfully!')
        },
        onError: (errors) => {
            if (Object.keys(errors).length > 0) {
                showValidationErrors(errors)
            } else {
                showErrorToast('Failed to update task')
            }
        }
    })
}
</script>

<template>
    <Head title="Edit Task" />

    <AppLayout>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Edit Task</h2>
                <p class="text-muted mb-0">Update task: {{ task.title }}</p>
            </div>
            <div class="btn-group">
                <Link :href="route('tasks.show', task.uuid)" class="btn btn-info">
                    <i class="bi bi-eye me-1"></i>
                    View
                </Link>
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
                        <form @submit.prevent="submit">
                            <div class="mb-3">
                                <label for="project_id" class="form-label">
                                    Project <span class="text-danger">*</span>
                                </label>
                                <select
                                    id="project_id"
                                    v-model="form.project_id"
                                    class="form-select"
                                    :class="{ 'is-invalid': form.errors.project_id }"
                                    required
                                >
                                    <option value="">Select Project</option>
                                    <option 
                                        v-for="project in projects" 
                                        :key="project.id" 
                                        :value="project.id"
                                    >
                                        {{ project.name }}
                                    </option>
                                </select>
                                <div v-if="form.errors.project_id" class="invalid-feedback">
                                    {{ form.errors.project_id }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="assigned_to" class="form-label">
                                    Assign To <span class="text-danger">*</span>
                                </label>
                                <select
                                    id="assigned_to"
                                    v-model="form.assigned_to"
                                    class="form-select"
                                    :class="{ 'is-invalid': form.errors.assigned_to }"
                                    required
                                >
                                    <option value="">Select User</option>
                                    <option 
                                        v-for="user in users" 
                                        :key="user.id" 
                                        :value="user.id"
                                    >
                                        {{ user.name }} ({{ user.email }})
                                    </option>
                                </select>
                                <div v-if="form.errors.assigned_to" class="invalid-feedback">
                                    {{ form.errors.assigned_to }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="title" class="form-label">
                                    Task Name <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="title"
                                    v-model="form.title"
                                    type="text"
                                    class="form-control"
                                    :class="{ 'is-invalid': form.errors.title }"
                                    required
                                >
                                <div v-if="form.errors.title" class="invalid-feedback">
                                    {{ form.errors.title }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea
                                    id="description"
                                    v-model="form.description"
                                    class="form-control"
                                    rows="4"
                                ></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="deadline" class="form-label">
                                    Deadline <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="deadline"
                                    v-model="form.deadline"
                                    type="date"
                                    class="form-control"
                                    :class="{ 'is-invalid': form.errors.deadline }"
                                    required
                                >
                                <div v-if="form.errors.deadline" class="invalid-feedback">
                                    {{ form.errors.deadline }}
                                </div>
                            </div>

                            <div v-if="task.attachment" class="mb-3">
                                <label class="form-label">Current Attachment</label>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-file-pdf text-danger fs-4"></i>
                                    <a :href="task.attachment_url" target="_blank">View Current PDF</a>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="attachment" class="form-label">PDF Attachment (Optional)</label>
                                <input
                                    id="attachment"
                                    type="file"
                                    class="form-control"
                                    accept=".pdf"
                                    @change="handleFileChange"
                                >
                                <div class="form-text">Only PDF files (100KB - 500KB)</div>
                                <div v-if="form.attachment" class="mt-2">
                                    <small class="text-success">
                                        <i class="bi bi-file-pdf me-1"></i>
                                        {{ form.attachment.name }} 
                                        ({{ (form.attachment.size / 1024).toFixed(2) }} KB)
                                    </small>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input
                                        id="completed"
                                        v-model="form.completed"
                                        type="checkbox"
                                        class="form-check-input"
                                    >
                                    <label for="completed" class="form-check-label">
                                        Mark as Completed
                                    </label>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button 
                                    type="submit" 
                                    class="btn btn-primary"
                                    :disabled="form.processing"
                                >
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    <i v-else class="bi bi-check-circle me-1"></i>
                                    {{ form.processing ? 'Updating...' : 'Update Task' }}
                                </button>
                                
                                <Link :href="route('tasks.index')" class="btn btn-secondary">
                                    Cancel
                                </Link>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="bi bi-info-circle me-2"></i>
                            Task Details
                        </h6>
                        <table class="table table-sm">
                            <tr>
                                <td class="text-muted">Created:</td>
                                <td><small>{{ new Date(task.created_at).toLocaleString() }}</small></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Updated:</td>
                                <td><small>{{ new Date(task.updated_at).toLocaleString() }}</small></td>
                            </tr>
                            <tr>
                                <td class="text-muted">UUID:</td>
                                <td><small>{{ task.uuid }}</small></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}
.table-sm td {
    padding: 0.5rem 0;
    border: none;
}
</style>
