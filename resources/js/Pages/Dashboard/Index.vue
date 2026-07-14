<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({
    stats: Object
})
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Dashboard</h2>
                <p class="text-muted mb-0">Welcome to TaskFlow Project Management System</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-3 col-md-6">
                <div class="stat-card stat-card-primary">
                    <div class="stat-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-value">{{ stats?.users || 0 }}</h3>
                        <p class="stat-label">Total Users</p>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card stat-card-success">
                    <div class="stat-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-value">{{ stats?.roles || 0 }}</h3>
                        <p class="stat-label">Total Roles</p>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card stat-card-warning">
                    <div class="stat-icon">
                        <i class="bi bi-folder"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-value">{{ stats?.categories || 0 }}</h3>
                        <p class="stat-label">Total Categories</p>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card stat-card-info">
                    <div class="stat-icon">
                        <i class="bi bi-diagram-3"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-value">{{ stats?.projects || 0 }}</h3>
                        <p class="stat-label">Total Projects</p>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card stat-card-danger">
                    <div class="stat-icon">
                        <i class="bi bi-check2-square"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-value">{{ stats?.tasks || 0 }}</h3>
                        <p class="stat-label">Total Tasks</p>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card stat-card-success">
                    <div class="stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-value">{{ stats?.completed_tasks || 0 }}</h3>
                        <p class="stat-label">Completed Tasks</p>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card stat-card-warning">
                    <div class="stat-icon">
                        <i class="bi bi-clock"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-value">{{ stats?.pending_tasks || 0 }}</h3>
                        <p class="stat-label">Pending Tasks</p>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card stat-card-primary">
                    <div class="stat-icon">
                        <i class="bi bi-activity"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-value">{{ stats?.active_projects || 0 }}</h3>
                        <p class="stat-label">Active Projects</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Quick Actions</h5>
                        <div class="d-flex gap-2 flex-wrap">
                            <Link :href="route('categories.create')" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-1"></i> New Category
                            </Link>
                            <Link :href="route('projects.create')" class="btn btn-success">
                                <i class="bi bi-plus-circle me-1"></i> New Project
                            </Link>
                            <Link :href="route('tasks.create')" class="btn btn-info">
                                <i class="bi bi-plus-circle me-1"></i> New Task
                            </Link>
                            <Link :href="route('users.create')" class="btn btn-warning">
                                <i class="bi bi-plus-circle me-1"></i> New User
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.stat-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    display: flex;
    align-items: center;
    gap: 15px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
}

.stat-card-primary .stat-icon {
    background: rgba(52, 152, 219, 0.1);
    color: #3498db;
}

.stat-card-success .stat-icon {
    background: rgba(46, 204, 113, 0.1);
    color: #2ecc71;
}

.stat-card-warning .stat-icon {
    background: rgba(241, 196, 15, 0.1);
    color: #f1c40f;
}

.stat-card-info .stat-icon {
    background: rgba(26, 188, 156, 0.1);
    color: #1abc9c;
}

.stat-card-danger .stat-icon {
    background: rgba(231, 76, 60, 0.1);
    color: #e74c3c;
}

.stat-content {
    flex: 1;
}

.stat-value {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 5px;
    color: #2c3e50;
}

.stat-label {
    color: #6c757d;
    margin: 0;
    font-size: 0.9rem;
}

.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}
</style>
