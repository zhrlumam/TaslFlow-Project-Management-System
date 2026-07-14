<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { showSuccessToast, showErrorToast, showValidationErrors } from '@/utils/notifications'

const props = defineProps({
    projects: Array,
    users: Array
})

const form = useForm({
    project_id: '',
    assigned_to: '',
    title: '',
    description: '',
    attachment: null,
    deadline: '',
    completed: false,
    metadata: {}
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
    form.post(route('tasks.store'), {
        onSuccess: () => {
            showSuccessToast('Task created successfully!')
        },
        onError: (errors) => {
            if (Object.keys(errors).length > 0) {
                showValidationErrors(errors)
            } else {
                showErrorToast('Failed to create task')
            }
        }
    })
}
</script>

<template>
    <Head title="Create Task" />

    <AppLayout>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Create Task</h2>
                <p class="text-muted mb-0">Add new task assignment</p>
            </div>
            <Link :href="route('tasks.index')" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Back to Tasks
            </Link>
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
                                    placeholder="Enter task name"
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
                                    :class="{ 'is-invalid': form.errors.description }"
                                    rows="4"
                                    placeholder="Enter task description"
                                ></textarea>
                                <div v-if="form.errors.description" class="invalid-feedback">
                                    {{ form.errors.description }}
                                </div>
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
                                    :min="new Date().toISOString().split('T')[0]"
                                    required
                                >
                                <div v-if="form.errors.deadline" class="invalid-feedback">
                                    {{ form.errors.deadline }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="attachment" class="form-label">PDF Attachment</label>
                                <input
                                    id="attachment"
                                    type="file"
                                    class="form-control"
                                    :class="{ 'is-invalid': form.errors.attachment }"
                                    accept=".pdf"
                                    @change="handleFileChange"
                                >
                                <div class="form-text">Only PDF files (100KB - 500KB)</div>
                                <div v-if="form.errors.attachment" class="invalid-feedback">
                                    {{ form.errors.attachment }}
                                </div>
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
                                    {{ form.processing ? 'Creating...' : 'Create Task' }}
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
                            Information
                        </h6>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <small class="text-muted">
                                    • Select an active project
                                </small>
                            </li>
                            <li class="mb-2">
                                <small class="text-muted">
                                    • Assign task to a user
                                </small>
                            </li>
                            <li class="mb-2">
                                <small class="text-muted">
                                    • Deadline must be today or future
                                </small>
                            </li>
                            <li class="mb-2">
                                <small class="text-muted">
                                    • PDF attachment: 100KB - 500KB
                                </small>
                            </li>
                            <li>
                                <small class="text-muted">
                                    • Historical snapshot preserved
                                </small>
                            </li>
                        </ul>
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
</style>
