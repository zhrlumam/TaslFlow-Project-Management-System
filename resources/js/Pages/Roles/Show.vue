<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { confirmDelete } from '@/utils/notifications'

const props = defineProps({
    role: Object,
})

const deleteRole = async () => {
    const confirmed = await confirmDelete(props.role.name, 'role')
    if (!confirmed) return
    
    router.delete(route('roles.destroy', props.role.uuid), {
        onSuccess: () => {
            router.visit(route('roles.index'))
        }
    })
}
</script>

<template>
    <Head :title="`Role: ${role.name}`" />

    <AppLayout>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">{{ role.name }}</h2>
                <p class="text-muted mb-0">Role Details</p>
            </div>
            <div class="btn-group">
                <Link :href="route('roles.edit', role.uuid)" class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i>
                    Edit
                </Link>
                <button 
                    v-if="!['Administrator', 'Manager', 'Staff'].includes(role.name)"
                    @click="deleteRole" 
                    class="btn btn-danger"
                >
                    <i class="bi bi-trash me-1"></i>
                    Delete
                </button>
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
                        <h5 class="card-title">
                            <i class="bi bi-shield-check me-2"></i>
                            Role Information
                        </h5>
                        
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold text-muted" style="width: 150px;">Name:</td>
                                <td>
                                    {{ role.name }}
                                    <span v-if="['Administrator', 'Manager', 'Staff'].includes(role.name)" class="badge bg-secondary ms-2">
                                        System Role
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Description:</td>
                                <td>
                                    <span v-if="role.description">{{ role.description }}</span>
                                    <span v-else class="text-muted fst-italic">No description</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Created:</td>
                                <td>{{ new Date(role.created_at).toLocaleString() }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Updated:</td>
                                <td>{{ new Date(role.updated_at).toLocaleString() }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Permissions -->
                <div v-if="role.permissions && role.permissions.length > 0" class="card mt-4">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-key me-2"></i>
                            Permissions
                            <span class="badge bg-success ms-2">{{ role.permissions.length }}</span>
                        </h5>
                        <div class="row g-2">
                            <div 
                                v-for="permission in role.permissions" 
                                :key="permission.id"
                                class="col-md-6"
                            >
                                <div class="d-flex align-items-center p-2 bg-light rounded">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <span>{{ permission.name }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Users with this Role -->
                <div v-if="role.users && role.users.length > 0" class="card mt-4">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-people me-2"></i>
                            Users with this Role
                            <span class="badge bg-primary ms-2">{{ role.users.length }}</span>
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="user in role.users" :key="user.uuid">
                                        <td><strong>{{ user.name }}</strong></td>
                                        <td>{{ user.email }}</td>
                                        <td>
                                            <span :class="user.is_active ? 'badge bg-success' : 'badge bg-danger'">
                                                {{ user.is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <Link :href="route('users.show', user.uuid)" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
                                            </Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="card mt-4">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-people fs-1 text-muted mb-3"></i>
                        <h6 class="text-muted">No Users</h6>
                        <p class="text-muted">No users have been assigned to this role yet.</p>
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
                            <Link :href="route('roles.edit', role.id)" class="btn btn-warning">
                                <i class="bi bi-pencil me-1"></i>
                                Edit Role
                            </Link>
                            <button 
                                v-if="!['Administrator', 'Manager', 'Staff'].includes(role.name)"
                                @click="deleteRole" 
                                class="btn btn-danger"
                            >
                                <i class="bi bi-trash me-1"></i>
                                Delete Role
                            </button>
                            <div v-else class="alert alert-warning mb-0">
                                <small>
                                    <i class="bi bi-shield-lock me-1"></i>
                                    System roles cannot be deleted
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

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
                                        {{ role.users ? role.users.length : 0 }}
                                    </div>
                                    <small class="text-muted">Users</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center">
                                    <div class="fs-4 fw-bold text-success">
                                        {{ role.permissions ? role.permissions.length : 0 }}
                                    </div>
                                    <small class="text-muted">Permissions</small>
                                </div>
                            </div>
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
                                    Role created
                                </small>
                                <div class="text-muted small">
                                    {{ new Date(role.created_at).toLocaleDateString() }}
                                </div>
                            </div>
                            <div v-if="role.updated_at !== role.created_at" class="timeline-item mt-2">
                                <small class="text-muted">
                                    <i class="bi bi-pencil text-warning me-1"></i>
                                    Last updated
                                </small>
                                <div class="text-muted small">
                                    {{ new Date(role.updated_at).toLocaleDateString() }}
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
</style>
