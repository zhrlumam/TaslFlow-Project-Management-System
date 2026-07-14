<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { confirmDelete, showSuccessToast } from '@/utils/notifications'

const props = defineProps({
    category: Object,
    projects: Object, // Related projects data
})

const deleteCategory = async () => {
    const confirmed = await confirmDelete(props.category.name, 'category')
    if (!confirmed) return
    
    router.delete(route('categories.destroy', props.category.uuid), {
        onSuccess: () => {
            router.visit(route('categories.index'))
        }
    })
}
</script>

<template>
    <Head :title="`Category: ${category.name}`" />

    <AppLayout>
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">{{ category.name }}</h2>
                <p class="text-muted mb-0">Category Details</p>
            </div>
            <div class="btn-group">
                <Link 
                    :href="route('categories.edit', category.uuid)" 
                    class="btn btn-warning"
                >
                    <i class="bi bi-pencil me-1"></i>
                    Edit
                </Link>
                <button 
                    @click="deleteCategory"
                    class="btn btn-danger"
                >
                    <i class="bi bi-trash me-1"></i>
                    Delete
                </button>
                <Link 
                    :href="route('categories.index')" 
                    class="btn btn-secondary"
                >
                    <i class="bi bi-arrow-left me-1"></i>
                    Back to List
                </Link>
            </div>
        </div>

        <div class="row">
            <!-- Category Information -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-info-circle me-2"></i>
                            Category Information
                        </h5>
                        
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold text-muted" style="width: 150px;">Name:</td>
                                <td>{{ category.name }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Description:</td>
                                <td>
                                    <span v-if="category.description">{{ category.description }}</span>
                                    <span v-else class="text-muted fst-italic">No description available</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Status:</td>
                                <td>
                                    <span 
                                        :class="category.is_active ? 'badge bg-success' : 'badge bg-danger'"
                                    >
                                        {{ category.is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">UUID:</td>
                                <td>
                                    <code class="text-muted">{{ category.uuid }}</code>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Created:</td>
                                <td>
                                    {{ new Date(category.created_at).toLocaleString() }}
                                    <small class="text-muted ms-2">
                                        ({{ new Date(category.created_at).toLocaleDateString() }})
                                    </small>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Last Updated:</td>
                                <td>
                                    {{ new Date(category.updated_at).toLocaleString() }}
                                    <small class="text-muted ms-2">
                                        ({{ new Date(category.updated_at).toLocaleDateString() }})
                                    </small>
                                </td>
                            </tr>
                        </table>

                        <!-- Metadata Section -->
                        <div v-if="category.metadata && Object.keys(category.metadata).length > 0" class="mt-4">
                            <h6 class="text-muted">
                                <i class="bi bi-code-square me-2"></i>
                                Metadata (JSON)
                            </h6>
                            <div class="bg-light p-3 rounded">
                                <pre class="mb-0"><code>{{ JSON.stringify(category.metadata, null, 2) }}</code></pre>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Related Projects -->
                <div v-if="projects && projects.data.length > 0" class="card mt-4">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-folder me-2"></i>
                            Related Projects
                            <span class="badge bg-primary ms-2">{{ projects.total }}</span>
                        </h5>

                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Project Name</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="project in projects.data" :key="project.uuid">
                                        <td>
                                            <strong>{{ project.name }}</strong>
                                        </td>
                                        <td>
                                            <span class="text-muted">
                                                {{ project.description?.substring(0, 50) }}
                                                <span v-if="project.description?.length > 50">...</span>
                                            </span>
                                        </td>
                                        <td>
                                            <span 
                                                :class="project.is_active ? 'badge bg-success' : 'badge bg-danger'"
                                            >
                                                {{ project.is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ new Date(project.start_date).toLocaleDateString() }}
                                            </small>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ project.end_date ? new Date(project.end_date).toLocaleDateString() : 'Ongoing' }}
                                            </small>
                                        </td>
                                        <td>
                                            <Link 
                                                :href="route('projects.show', project.uuid)" 
                                                class="btn btn-sm btn-info"
                                                title="View Project"
                                            >
                                                <i class="bi bi-eye"></i>
                                            </Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Projects Pagination -->
                        <div v-if="projects.last_page > 1" class="mt-3">
                            <nav>
                                <ul class="pagination pagination-sm justify-content-center mb-0">
                                    <li class="page-item" :class="{ disabled: !projects.prev_page_url }">
                                        <Link 
                                            :href="projects.prev_page_url"
                                            class="page-link"
                                            :class="{ disabled: !projects.prev_page_url }"
                                        >
                                            Previous
                                        </Link>
                                    </li>
                                    
                                    <li 
                                        v-for="page in projects.links.slice(1, -1)" 
                                        :key="page.label"
                                        class="page-item"
                                        :class="{ active: page.active }"
                                    >
                                        <Link 
                                            :href="page.url"
                                            class="page-link"
                                            v-html="page.label"
                                        ></Link>
                                    </li>
                                    
                                    <li class="page-item" :class="{ disabled: !projects.next_page_url }">
                                        <Link 
                                            :href="projects.next_page_url"
                                            class="page-link"
                                            :class="{ disabled: !projects.next_page_url }"
                                        >
                                            Next
                                        </Link>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>

                <!-- Empty State for Projects -->
                <div v-else class="card mt-4">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-folder-x fs-1 text-muted mb-3"></i>
                        <h6 class="text-muted">No Projects Found</h6>
                        <p class="text-muted mb-3">This category doesn't have any associated projects yet.</p>
                        <Link 
                            :href="route('projects.create')" 
                            class="btn btn-primary btn-sm"
                        >
                            <i class="bi bi-plus-circle me-1"></i>
                            Create Project
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-md-4">
                <!-- Quick Actions -->
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="bi bi-lightning me-2"></i>
                            Quick Actions
                        </h6>
                        <div class="d-grid gap-2">
                            <Link 
                                :href="route('categories.edit', category.uuid)" 
                                class="btn btn-warning"
                            >
                                <i class="bi bi-pencil me-1"></i>
                                Edit Category
                            </Link>
                            <Link 
                                :href="route('projects.create', { category: category.uuid })" 
                                class="btn btn-success"
                            >
                                <i class="bi bi-plus-circle me-1"></i>
                                Create Project
                            </Link>
                            <button 
                                @click="deleteCategory"
                                class="btn btn-danger"
                            >
                                <i class="bi bi-trash me-1"></i>
                                Delete Category
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Statistics -->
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
                                        {{ projects ? projects.total : 0 }}
                                    </div>
                                    <small class="text-muted">Total Projects</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center">
                                    <div class="fs-4 fw-bold text-success">
                                        {{ projects ? projects.data.filter(p => p.is_active).length : 0 }}
                                    </div>
                                    <small class="text-muted">Active Projects</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="bi bi-clock-history me-2"></i>
                            Recent Activity
                        </h6>
                        <div class="timeline">
                            <div class="timeline-item">
                                <small class="text-muted">
                                    <i class="bi bi-plus-circle text-success me-1"></i>
                                    Category created
                                </small>
                                <div class="text-muted small">
                                    {{ new Date(category.created_at).toLocaleDateString() }}
                                </div>
                            </div>
                            <div v-if="category.updated_at !== category.created_at" class="timeline-item mt-2">
                                <small class="text-muted">
                                    <i class="bi bi-pencil text-warning me-1"></i>
                                    Last updated
                                </small>
                                <div class="text-muted small">
                                    {{ new Date(category.updated_at).toLocaleDateString() }}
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

pre code {
    font-size: 0.85rem;
    color: #6c757d;
}

.table-borderless td {
    padding: 0.5rem 0;
    border: none;
}

.btn-group .btn {
    border-radius: 0.375rem;
    margin-left: 0.25rem;
}

.btn-group .btn:first-child {
    margin-left: 0;
}
</style>