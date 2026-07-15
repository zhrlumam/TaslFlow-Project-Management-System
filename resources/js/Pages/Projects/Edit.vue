<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { showSuccessToast, showValidationErrors, showErrorToast } from '@/utils/notifications'

const props = defineProps({
    project: Object,
    categories: Array
})

const form = useForm({
    category_id: props.project.category_id,
    name: props.project.name,
    description: props.project.description,
    attachment: null,
    start_date: props.project.start_date ? props.project.start_date.split(' ')[0] : '',
    end_date: props.project.end_date ? props.project.end_date.split(' ')[0] : '',
    is_active: props.project.is_active,
    metadata: props.project.metadata || {}
})

const handleFileChange = (event) => {
    const file = event.target.files[0]
    if (file) {
        // Validate file type
        if (file.type !== 'application/pdf') {
            showErrorToast('Only PDF files are allowed')
            event.target.value = ''
            form.attachment = null
            return
        }
        
        // Validate file size (100KB - 500KB)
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
    })).post(route('projects.update', props.project.uuid), {
        forceFormData: true,
        onSuccess: () => {
            showSuccessToast('Project updated successfully!')
        },
        onError: (errors) => {
            showValidationErrors(errors)
        }
    })
}
</script>

<template>
    <Head title="Edit Project" />

    <AppLayout>
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Edit Project</h2>
                <p class="text-muted mb-0">Update project: {{ project.name }}</p>
            </div>
            <div class="btn-group">
                <Link 
                    :href="route('projects.show', project.uuid)" 
                    class="btn btn-info"
                >
                    <i class="bi bi-eye me-1"></i>
                    View
                </Link>
                <Link 
                    :href="route('projects.index')" 
                    class="btn btn-secondary"
                >
                    <i class="bi bi-arrow-left me-1"></i>
                    Back
                </Link>
            </div>
        </div>

        <!-- Form -->
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <form @submit.prevent="submit">
                            <!-- Category Field -->
                            <div class="mb-3">
                                <label for="category_id" class="form-label">
                                    Category <span class="text-danger">*</span>
                                </label>
                                <select
                                    id="category_id"
                                    v-model="form.category_id"
                                    class="form-select"
                                    :class="{ 'is-invalid': form.errors.category_id }"
                                    required
                                >
                                    <option value="">Select Category</option>
                                    <option 
                                        v-for="category in categories" 
                                        :key="category.id" 
                                        :value="category.id"
                                    >
                                        {{ category.name }}
                                    </option>
                                </select>
                                <div v-if="form.errors.category_id" class="invalid-feedback">
                                    {{ form.errors.category_id }}
                                </div>
                            </div>

                            <!-- Project Name Field -->
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    Project Name <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    class="form-control"
                                    :class="{ 'is-invalid': form.errors.name }"
                                    placeholder="Enter project name"
                                    required
                                >
                                <div v-if="form.errors.name" class="invalid-feedback">
                                    {{ form.errors.name }}
                                </div>
                            </div>

                            <!-- Description Field -->
                            <div class="mb-3">
                                <label for="description" class="form-label">
                                    Description
                                </label>
                                <textarea
                                    id="description"
                                    v-model="form.description"
                                    class="form-control"
                                    :class="{ 'is-invalid': form.errors.description }"
                                    rows="4"
                                    placeholder="Enter project description"
                                ></textarea>
                                <div v-if="form.errors.description" class="invalid-feedback">
                                    {{ form.errors.description }}
                                </div>
                            </div>

                            <!-- Date Fields Row -->
                            <div class="row">
                                <div class="col-md-6">
                                    <!-- Start Date Field -->
                                    <div class="mb-3">
                                        <label for="start_date" class="form-label">
                                            Start Date <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            id="start_date"
                                            v-model="form.start_date"
                                            type="date"
                                            class="form-control"
                                            :class="{ 'is-invalid': form.errors.start_date }"
                                            required
                                        >
                                        <div v-if="form.errors.start_date" class="invalid-feedback">
                                            {{ form.errors.start_date }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <!-- End Date Field -->
                                    <div class="mb-3">
                                        <label for="end_date" class="form-label">
                                            End Date <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            id="end_date"
                                            v-model="form.end_date"
                                            type="date"
                                            class="form-control"
                                            :class="{ 'is-invalid': form.errors.end_date }"
                                            :min="form.start_date"
                                            required
                                        >
                                        <div v-if="form.errors.end_date" class="invalid-feedback">
                                            {{ form.errors.end_date }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Current Attachment -->
                            <div v-if="project.attachment" class="mb-3">
                                <label class="form-label">Current Attachment</label>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-file-pdf text-danger fs-4"></i>
                                    <a :href="project.attachment_url" target="_blank" class="text-decoration-none">
                                        View Current PDF
                                    </a>
                                </div>
                            </div>

                            <!-- PDF Attachment Field -->
                            <div class="mb-3">
                                <label for="attachment" class="form-label">
                                    PDF Attachment (Optional - Upload to replace)
                                </label>
                                <input
                                    id="attachment"
                                    type="file"
                                    class="form-control"
                                    :class="{ 'is-invalid': form.errors.attachment }"
                                    accept=".pdf"
                                    @change="handleFileChange"
                                >
                                <div class="form-text">
                                    Only PDF files (100KB - 500KB)
                                </div>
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

                            <!-- Status Field -->
                            <div class="mb-3">
                                <div class="form-check">
                                    <input
                                        id="is_active"
                                        v-model="form.is_active"
                                        type="checkbox"
                                        class="form-check-input"
                                        :class="{ 'is-invalid': form.errors.is_active }"
                                    >
                                    <label for="is_active" class="form-check-label">
                                        Active Project
                                    </label>
                                    <div v-if="form.errors.is_active" class="invalid-feedback">
                                        {{ form.errors.is_active }}
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="d-flex gap-2">
                                <button 
                                    type="submit" 
                                    class="btn btn-primary"
                                    :disabled="form.processing"
                                >
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    <i v-else class="bi bi-check-circle me-1"></i>
                                    {{ form.processing ? 'Updating...' : 'Update Project' }}
                                </button>
                                
                                <Link 
                                    :href="route('projects.index')" 
                                    class="btn btn-secondary"
                                >
                                    Cancel
                                </Link>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Side Information -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="bi bi-info-circle me-2"></i>
                            Project Details
                        </h6>
                        <table class="table table-sm">
                            <tr>
                                <td class="text-muted">Created:</td>
                                <td><small>{{ new Date(project.created_at).toLocaleString() }}</small></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Updated:</td>
                                <td><small>{{ new Date(project.updated_at).toLocaleString() }}</small></td>
                            </tr>
                            <tr>
                                <td class="text-muted">UUID:</td>
                                <td><small>{{ project.uuid }}</small></td>
                            </tr>
                            <tr v-if="project.tasks_count !== undefined">
                                <td class="text-muted">Tasks:</td>
                                <td>
                                    <span class="badge bg-info">{{ project.tasks_count }}</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="bi bi-file-pdf me-2"></i>
                            PDF Upload Guide
                        </h6>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <small class="text-muted">
                                    <strong>Minimum Size:</strong> 100 KB
                                </small>
                            </li>
                            <li class="mb-2">
                                <small class="text-muted">
                                    <strong>Maximum Size:</strong> 500 KB
                                </small>
                            </li>
                            <li class="mb-2">
                                <small class="text-muted">
                                    <strong>Format:</strong> PDF only
                                </small>
                            </li>
                            <li>
                                <small class="text-muted">
                                    Leave empty to keep current attachment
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
.form-text {
    font-size: 0.875rem;
    color: #6c757d;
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

.table-sm td {
    padding: 0.5rem 0;
    border: none;
}
</style>
