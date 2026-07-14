<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { showSuccessToast, showValidationErrors, showErrorToast } from '@/utils/notifications'

const props = defineProps({
    user: Object,
    roles: Array
})

const form = useForm({
    role_id: props.user.role_id,
    name: props.user.name,
    email: props.user.email,
    password: '',
    password_confirmation: '',
    phone: props.user.phone,
    is_active: props.user.is_active,
    metadata: props.user.metadata || {}
})

const submit = () => {
    form.put(route('users.update', props.user.uuid), {
        onSuccess: () => {
            showSuccessToast('User updated successfully!')
        },
        onError: (errors) => {
            if (Object.keys(errors).length > 0) {
                showValidationErrors(errors)
            } else {
                showErrorToast('Failed to update user')
            }
        }
    })
}
</script>

<template>
    <Head title="Edit User" />

    <AppLayout>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Edit User</h2>
                <p class="text-muted mb-0">Update user: {{ user.name }}</p>
            </div>
            <div class="btn-group">
                <Link :href="route('users.show', user.uuid)" class="btn btn-info">
                    <i class="bi bi-eye me-1"></i>
                    View
                </Link>
                <Link :href="route('users.index')" class="btn btn-secondary">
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
                                <label for="role_id" class="form-label">
                                    Role <span class="text-danger">*</span>
                                </label>
                                <select
                                    id="role_id"
                                    v-model="form.role_id"
                                    class="form-select"
                                    :class="{ 'is-invalid': form.errors.role_id }"
                                    required
                                >
                                    <option value="">Select Role</option>
                                    <option 
                                        v-for="role in roles" 
                                        :key="role.id" 
                                        :value="role.id"
                                    >
                                        {{ role.name }}
                                    </option>
                                </select>
                                <div v-if="form.errors.role_id" class="invalid-feedback">
                                    {{ form.errors.role_id }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    Full Name <span class="text-danger">*</span>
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
                                <label for="email" class="form-label">
                                    Email <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    class="form-control"
                                    :class="{ 'is-invalid': form.errors.email }"
                                    required
                                >
                                <div v-if="form.errors.email" class="invalid-feedback">
                                    {{ form.errors.email }}
                                </div>
                            </div>

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                <small>Leave password blank to keep current password</small>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="password" class="form-label">
                                            New Password
                                        </label>
                                        <input
                                            id="password"
                                            v-model="form.password"
                                            type="password"
                                            class="form-control"
                                            :class="{ 'is-invalid': form.errors.password }"
                                            placeholder="••••••••"
                                        >
                                        <div v-if="form.errors.password" class="invalid-feedback">
                                            {{ form.errors.password }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="password_confirmation" class="form-label">
                                            Confirm Password
                                        </label>
                                        <input
                                            id="password_confirmation"
                                            v-model="form.password_confirmation"
                                            type="password"
                                            class="form-control"
                                            placeholder="••••••••"
                                        >
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input
                                    id="phone"
                                    v-model="form.phone"
                                    type="text"
                                    class="form-control"
                                    :class="{ 'is-invalid': form.errors.phone }"
                                >
                                <div v-if="form.errors.phone" class="invalid-feedback">
                                    {{ form.errors.phone }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input
                                        id="is_active"
                                        v-model="form.is_active"
                                        type="checkbox"
                                        class="form-check-input"
                                    >
                                    <label for="is_active" class="form-check-label">
                                        Active User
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
                                    {{ form.processing ? 'Updating...' : 'Update User' }}
                                </button>
                                
                                <Link :href="route('users.index')" class="btn btn-secondary">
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
                            User Details
                        </h6>
                        <table class="table table-sm">
                            <tr>
                                <td class="text-muted">Created:</td>
                                <td><small>{{ new Date(user.created_at).toLocaleString() }}</small></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Updated:</td>
                                <td><small>{{ new Date(user.updated_at).toLocaleString() }}</small></td>
                            </tr>
                            <tr>
                                <td class="text-muted">UUID:</td>
                                <td><small>{{ user.uuid }}</small></td>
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
