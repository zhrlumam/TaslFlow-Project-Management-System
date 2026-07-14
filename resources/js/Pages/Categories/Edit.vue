<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { showSuccessToast, showValidationErrors } from '@/utils/notifications'

const props = defineProps({
    category: Object
})

const form = useForm({
    name: props.category.name,
    description: props.category.description,
    is_active: props.category.is_active,
    metadata: props.category.metadata || {}
})

const submit = () => {
    form.put(route('categories.update', props.category.uuid), {
        onSuccess: () => {
            showSuccessToast('Category updated successfully!')
        },
        onError: (errors) => {
            showValidationErrors(errors)
        }
    })
}
</script>

<template>
    <Head title="Edit Category" />

    <AppLayout>
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Edit Category</h2>
                <p class="text-muted mb-0">Update category: {{ category.name }}</p>
            </div>
            <div class="btn-group">
                <Link 
                    :href="route('categories.show', category.uuid)" 
                    class="btn btn-info"
                >
                    <i class="bi bi-eye me-1"></i>
                    View
                </Link>
                <Link 
                    :href="route('categories.index')" 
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
                                    {{ form.processing ? 'Updating...' : 'Update Category' }}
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
                            Category Details
                        </h6>
                        <table class="table table-sm">
                            <tr>
                                <td class="text-muted">Created:</td>
                                <td>{{ new Date(category.created_at).toLocaleString() }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Updated:</td>
                                <td>{{ new Date(category.updated_at).toLocaleString() }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">UUID:</td>
                                <td><small>{{ category.uuid }}</small></td>
                            </tr>
                            <tr v-if="category.projects_count !== undefined">
                                <td class="text-muted">Projects:</td>
                                <td>
                                    <span class="badge bg-info">{{ category.projects_count }}</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>