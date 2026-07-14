<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { showSuccessToast, showErrorToast, showValidationErrors } from '@/utils/notifications'

const props = defineProps({
    roles: Array
})

const form = useForm({
    role_id: '',
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    phone: '',
    is_active: true,
    metadata: {}
})

const submit = () => {
    form.post(route('users.store'), {
        onSuccess: () => {
            showSuccessToast('User created successfully!')
        },
        onError: (errors) => {
            if (Object.keys(errors).length > 0) {
                showValidationErrors(errors)
            } else {
                showErrorToast('Failed to create user')
            }
        }
    })
}
</script>

<template>
    <Head title="Create User" />

    <AppLayout>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Create User</h2>
                <p class="text-muted mb-0">Add new system user</p>
            </div>
            <Link :href="route('users.index')" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Back to Users
            </Link>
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
                                    placeholder="Enter full name"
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
                                    placeholder="user@example.com"
                                    required
                                >
                                <div v-if="form.errors.email" class="invalid-feedback">
                                    {{ form.errors.email }}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="password" class="form-label">
                                            Password <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            id="password"
                                            v-model="form.password"
                                            type="password"
                                            class="form-control"
                                            :class="{ 'is-invalid': form.errors.password }"
                                            placeholder="••••••••"
                                            required
                                        >
                                        <div v-if="form.errors.password" class="invalid-feedback">
                                            {{ form.errors.password }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="password_confirmation" class="form-label">
                                            Confirm Password <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            id="password_confirmation"
                                            v-model="form.password_confirmation"
                                            type="password"
                                            class="form-control"
                                            placeholder="••••••••"
                                            required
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
                                    placeholder="+1234567890"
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
                                    {{ form.processing ? 'Creating...' : 'Create User' }}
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
                            Information
                        </h6>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <small class="text-muted">
                                    • Select user role for permissions
                                </small>
                            </li>
                            <li class="mb-2">
                                <small class="text-muted">
                                    • Password must be at least 8 characters
                                </small>
                            </li>
                            <li class="mb-2">
                                <small class="text-muted">
                                    • Email must be unique
                                </small>
                            </li>
                            <li>
                                <small class="text-muted">
                                    • UUID will be generated automatically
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
