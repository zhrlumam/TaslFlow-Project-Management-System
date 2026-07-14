<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { showSuccessToast, showValidationErrors } from '@/utils/notifications'

const form = useForm({
    name: '',
    description: '',
    is_active: true,
    metadata: {}
})

const submit = () => {
    form.post(route('categories.store'), {
        onSuccess: () => {
            showSuccessToast('Category created successfully!')
        },
        onError: (errors) => {
            showValidationErrors(errors)
        }
    })
}
</script>

<template>
    <Head title="Create Category" />

    <AppLayout>
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Create Category</h2>
                <p class="text-muted mb-0">Add new project category</p>
            </div>
            <Link 
                :href="route('categories.index')" 
                class="btn btn-secondary"
            >
                <i class="bi bi-arrow-left me-1"></i>
                Back to Categories
            </Link>
        </div>

        <!-- Form -->
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <form @submit.prevent="submit">
                            <!-- Name Field -->
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    Name <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    class="form-control"
                                    :class="{ 'is-invalid': form.errors.name }"
                                    placeholder="Enter category name"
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
                                    rows="3"
                                    placeholder="Enter category description"
                                ></textarea>
                                <div v-if="form.errors.description" class="invalid-feedback">
                                    {{ form.errors.description }}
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
                                        Active Category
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
                                    {{ form.processing ? 'Creating...' : 'Create Category' }}
                                </button>
                                
                                <Link 
                                    :href="route('categories.index')" 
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
                            Information
                        </h6>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <small class="text-muted">
                                    • Category name must be unique
                                </small>
                            </li>
                            <li class="mb-2">
                                <small class="text-muted">
                                    • Description is optional but recommended
                                </small>
                            </li>
                            <li class="mb-2">
                                <small class="text-muted">
                                    • Active categories can be assigned to projects
                                </small>
                            </li>
                            <li>
                                <small class="text-muted">
                                    • Inactive categories are hidden from selection
                                </small>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>