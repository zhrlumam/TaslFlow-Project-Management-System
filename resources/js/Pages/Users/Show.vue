<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { confirmDelete, showSuccessToast } from '@/utils/notifications'

const props = defineProps({
    user: Object,
})

const deleteUser = async () => {
    const confirmed = await confirmDelete(props.user.name, 'user')
    if (!confirmed) return
    
    router.delete(route('users.destroy', props.user.uuid), {
        onSuccess: () => {
            router.visit(route('users.index'))
        }
    })
}
</script>

<template>
    <Head :title="`User: ${user.name}`" />

    <AppLayout>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">{{ user.name }}</h2>
                <p class="text-muted mb-0">User Details</p>
            </div>
            <div class="btn-group">
                <Link :href="route('users.edit', user.uuid)" class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i>
                    Edit
                </Link>
                <button @click="deleteUser" class="btn btn-danger">
                    <i class="bi bi-trash me-1"></i>
                    Delete
                </button>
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
                        <h5 class="card-title">
                            <i class="bi bi-person-circle me-2"></i>
                            User Information
                        </h5>
                        
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold text-muted" style="width: 150px;">Name:</td>
                                <td>{{ user.name }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Email:</td>
                                <td>{{ user.email }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Phone:</td>
                                <td>
                                    <span v-if="user.phone">{{ user.phone }}</span>
                                    <span v-else class="text-muted fst-italic">No phone number</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Role:</td>
                                <td>
                                    <span v-if="user.roles && user.roles.length > 0" class="badge bg-primary">
                                        {{ user.roles[0].name }}
                                    </span>
                                    <span v-else class="text-muted">No role assigned</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Status:</td>
                                <td>
                                    <span :class="user.is_active ? 'badge bg-success' : 'badge bg-danger'">
                                        {{ user.is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">UUID:</td>
                                <td><code class="text-muted">{{ user.uuid }}</code></td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Created:</td>
                                <td>{{ new Date(user.created_at).toLocaleString() }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Updated:</td>
                                <td>{{ new Date(user.updated_at).toLocaleString() }}</td>
                            </tr>
                        </table>

                        <!-- Metadata -->
                        <div v-if="user.metadata && Object.keys(user.metadata).length > 0" class="mt-4">
                            <h6 class="text-muted">
                                <i class="bi bi-code-square me-2"></i>
                                Metadata (JSON)
                            </h6>
                            <div class="bg-light p-3 rounded">
                                <pre class="mb-0"><code>{{ JSON.stringify(user.metadata, null, 2) }}</code></pre>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Related Projects -->
                <div v-if="user.projects && user.projects.length > 0" class="card mt-4">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-folder me-2"></i>
                            Created Projects
                            <span class="badge bg-primary ms-2">{{ user.projects.length }}</span>
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Project Name</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="project in user.projects" :key="project.uuid">
                                        <td><strong>{{ project.name }}</strong></td>
                                        <td>
                                            <span v-if="project.category" class="badge bg-info">
                                                {{ project.category.name }}
                                            </span>
                                        </td>
                                        <td>
                                            <span :class="project.is_active ? 'badge bg-success' : 'badge bg-danger'">
                                                {{ project.is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <Link :href="route('projects.show', project.uuid)" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
                                            </Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Related Tasks -->
                <div v-if="user.tasks && user.tasks.length > 0" class="card mt-4">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-check2-square me-2"></i>
                            Assigned Tasks
                            <span class="badge bg-primary ms-2">{{ user.tasks.length }}</span>
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Task Name</th>
                                        <th>Project</th>
                                        <th>Status</th>
                                        <th>Deadline</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="task in user.tasks" :key="task.uuid">
                                        <td><strong>{{ task.title }}</strong></td>
                                        <td>
                                            <span v-if="task.project" class="badge bg-info">
                                                {{ task.project.name }}
                                            </span>
                                        </td>
                                        <td>
                                            <span :class="task.completed ? 'badge bg-success' : 'badge bg-warning'">
                                                {{ task.completed ? 'Completed' : 'Pending' }}
                                            </span>
                                        </td>
                                        <td>
                                            <small>{{ task.deadline ? new Date(task.deadline).toLocaleDateString() : '-' }}</small>
                                        </td>
                                        <td>
                                            <Link :href="route('tasks.show', task.uuid)" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
                                            </Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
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
                            <Link :href="route('users.edit', user.uuid)" class="btn btn-warning">
                                <i class="bi bi-pencil me-1"></i>
                                Edit User
                            </Link>
                            <button @click="deleteUser" class="btn btn-danger">
                                <i class="bi bi-trash me-1"></i>
                                Delete User
                            </button>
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
                                        {{ user.projects ? user.projects.length : 0 }}
                                    </div>
                                    <small class="text-muted">Projects</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center">
                                    <div class="fs-4 fw-bold text-success">
                                        {{ user.tasks ? user.tasks.length : 0 }}
                                    </div>
                                    <small class="text-muted">Tasks</small>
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
                                    User created
                                </small>
                                <div class="text-muted small">
                                    {{ new Date(user.created_at).toLocaleDateString() }}
                                </div>
                            </div>
                            <div v-if="user.updated_at !== user.created_at" class="timeline-item mt-2">
                                <small class="text-muted">
                                    <i class="bi bi-pencil text-warning me-1"></i>
                                    Last updated
                                </small>
                                <div class="text-muted small">
                                    {{ new Date(user.updated_at).toLocaleDateString() }}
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
