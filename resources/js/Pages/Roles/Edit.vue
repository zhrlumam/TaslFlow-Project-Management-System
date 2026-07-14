<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { showSuccessToast, showValidationErrors, showErrorToast } from '@/utils/notifications'

const props = defineProps({
    role: Object,
    permissions: Array
})

const form = useForm({
    name: props.role.name,
    description: props.role.description,
    permissions: props.role.permissions ? props.role.permissions.map(p => p.id) : []
})

const submit = () => {
    form.put(route('roles.update', props.role.uuid), {
        onSuccess: () => {
            showSuccessToast('Role updated successfully!')
        },
        onError: (errors) => {
            if (Object.keys(errors).length > 0) {
                showValidationErrors(errors)
            } else {
                showErrorToast('Failed to update role')
            }
        }
    })
}
</script>

<template>
    <Head title="Edit Role" />

    <AppLayout>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Edit Role</h2>
                <p class="text-muted mb-0">Update role: {{ role.name }}</p>
            </div>
            <div class="btn-group">
                <Link :href="route('roles.show', role.id)" class="btn btn-info">
                    <i class="bi bi-eye me-1"></i>
                    View
                </Link>
                <Link :href="route('roles.index')" class="btn btn-secondary">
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
                                <label for="name" class="form-label">
                                    Role Name <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    class="form-control"
                                    :class="{ 'is-invalid': form.errors.name }"
                                    required
                                >
                                <div v-if="form.errors.name" class="invalid-feedback">
                                    {{ form.errors.name }}
                                </div>
                            </div>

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
                                ></textarea>
                                <div v-if="form.errors.description" class="invalid-feedback">
                                    {{ form.errors.description }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Permissions
                                </label>
                                <div class="card">
                                    <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                                        <div class="row g-2">
                                            <div 
                                                v-for="permission in permissions" 
                                                :key="permission.id"
                                                class="col-md-6"
                                            >
                                                <div class="form-check">
                                                    <input
                                                        :id="`permission-${permission.id}`"
                                                        v-model="form.permissions"
                                                        type="checkbox"
                                                        class="form-check-input"
                                                        :value="permission.id"
                                                    >
                                                    <label 
                                                        :for="`permission-${permission.id}`"
                                                        class="form-check-label"
                                                    >
                                                        {{ permission.name }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <small class="text-muted">
                                    Selected: {{ form.permissions.length }} permission(s)
                                </small>
                            </div>

                            <div class="d-flex gap-2">
                                <button 
                                    type="submit" 
                                    class="btn btn-primary"
                                    :disabled="form.processing"
                                >
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    <i v-else class="bi bi-check-circle me-1"></i>
                                    {{ form.processing ? 'Updating...' : 'Update Role' }}
                                </button>
                                
                                <Link :href="route('roles.index')" class="btn btn-secondary">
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
                            Role Details
                        </h6>
                        <table class="table table-sm">
                            <tr>
                                <td class="text-muted">Created:</td>
                                <td><small>{{ new Date(role.created_at).toLocaleString() }}</small></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Updated:</td>
                                <td><small>{{ new Date(role.updated_at).toLocaleString() }}</small></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Users:</td>
                                <td>
                                    <span class="badge bg-info">{{ role.users_count || 0 }}</span>
                                </td>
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
