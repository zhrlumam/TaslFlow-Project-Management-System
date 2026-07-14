<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, usePage } from '@inertiajs/vue3'
import UpdateProfileInformation from './Partials/UpdateProfileInformation.vue'
import UpdatePassword from './Partials/UpdatePassword.vue'
import DeleteAccount from './Partials/DeleteAccount.vue'
import { computed } from 'vue'

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
})

const page = usePage()
const user = computed(() => page.props.auth.user)
</script>

<template>
    <Head title="Profile Settings" />

    <AppLayout>
        <!-- Page Header - Consistent with Dashboard -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Profile Settings</h2>
                <p class="text-muted mb-0">Manage your account settings and preferences</p>
            </div>
        </div>

        <!-- Profile Stats Cards Row -->
        <div class="row g-4 mb-4">
            <div class="col-xl-4 col-md-6">
                <div class="stat-card stat-card-primary">
                    <div class="stat-icon">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-value">{{ user?.name }}</h3>
                        <p class="stat-label">Full Name</p>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="stat-card stat-card-info">
                    <div class="stat-icon">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-value text-truncate">{{ user?.email }}</h3>
                        <p class="stat-label">Email Address</p>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="stat-card stat-card-success">
                    <div class="stat-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-value">{{ user?.roles?.length || 0 }}</h3>
                        <p class="stat-label">Active Roles</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Messages -->
        <div v-if="status === 'profile-updated'" class="alert alert-success alert-dismissible fade show mb-4">
            <i class="bi bi-check-circle me-2"></i>
            Profile information updated successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

        <div v-if="status === 'password-updated'" class="alert alert-success alert-dismissible fade show mb-4">
            <i class="bi bi-check-circle me-2"></i>
            Password updated successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

        <!-- Profile Management Cards -->
        <div class="row g-4">
            <!-- Profile Information Card -->
            <div class="col-xl-8 col-lg-7">
                <div class="card h-100">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-person-badge me-2 text-primary"></i>Personal Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <UpdateProfileInformation 
                            :must-verify-email="mustVerifyEmail" 
                            :status="status" 
                        />
                    </div>
                </div>
            </div>

            <!-- Account Details Sidebar -->
            <div class="col-xl-4 col-lg-5">
                <div class="card h-100">
                    <div class="card-header bg-light">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-info-circle me-2 text-info"></i>Account Details
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="profile-detail-item">
                            <label class="detail-label">User ID</label>
                            <div class="detail-value">
                                <small class="font-monospace">{{ user?.uuid }}</small>
                            </div>
                        </div>
                        <div class="profile-detail-item">
                            <label class="detail-label">Account Status</label>
                            <div class="detail-value">
                                <span class="badge bg-success">Active</span>
                            </div>
                        </div>
                        <div class="profile-detail-item">
                            <label class="detail-label">User Roles</label>
                            <div class="detail-value">
                                <div class="d-flex flex-wrap gap-1">
                                    <span 
                                        v-for="role in user?.roles" 
                                        :key="role.id" 
                                        class="badge bg-primary"
                                    >
                                        {{ role.name }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="profile-detail-item">
                            <label class="detail-label">Permissions</label>
                            <div class="detail-value">
                                <small class="text-muted">{{ user?.permissions?.length || 0 }} permissions assigned</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Security Section -->
        <div class="row g-4 mt-2">
            <div class="col-xl-8 col-lg-7">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-key me-2 text-warning"></i>Security Settings
                        </h5>
                    </div>
                    <div class="card-body">
                        <UpdatePassword />
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-5">
                <div class="card">
                    <div class="card-header bg-light">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-shield-check me-2 text-success"></i>Security Tips
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="security-tip">
                            <i class="bi bi-check2 text-success me-2"></i>
                            <small>Use a strong password with 8+ characters</small>
                        </div>
                        <div class="security-tip">
                            <i class="bi bi-check2 text-success me-2"></i>
                            <small>Include numbers and special characters</small>
                        </div>
                        <div class="security-tip">
                            <i class="bi bi-check2 text-success me-2"></i>
                            <small>Don't share your password with anyone</small>
                        </div>
                        <div class="security-tip">
                            <i class="bi bi-check2 text-success me-2"></i>
                            <small>Change your password regularly</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Danger Zone Section -->
        <div class="row g-4 mt-2">
            <div class="col-xl-8 col-lg-7">
                <div class="card border-danger">
                    <div class="card-header bg-danger text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-exclamation-triangle me-2"></i>Danger Zone
                        </h5>
                    </div>
                    <div class="card-body">
                        <DeleteAccount />
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-5">
                <div class="card border-warning">
                    <div class="card-header bg-warning">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-exclamation-circle me-2"></i>Warning
                        </h6>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-2">
                            <strong>Account deletion is permanent.</strong>
                        </p>
                        <ul class="list-unstyled small text-muted">
                            <li><i class="bi bi-x-circle text-danger me-2"></i>All your data will be deleted</li>
                            <li><i class="bi bi-x-circle text-danger me-2"></i>Projects and tasks will be removed</li>
                            <li><i class="bi bi-x-circle text-danger me-2"></i>This action cannot be undone</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
/* Use same stat-card styling as Dashboard */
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
    transform: translateY(-3px);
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

.stat-card-info .stat-icon {
    background: rgba(26, 188, 156, 0.1);
    color: #1abc9c;
}

.stat-content {
    flex: 1;
}

.stat-value {
    font-size: 1.2rem;
    font-weight: 700;
    margin: 0;
    color: #2c3e50;
}

.stat-label {
    margin: 0;
    color: #7f8c8d;
    font-size: 0.9rem;
}

/* Card consistent styling */
.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.card-header {
    border-bottom: 1px solid rgba(0,0,0,0.125);
    padding: 1rem 1.5rem;
    border-radius: 10px 10px 0 0;
}

.card-body {
    padding: 1.5rem;
}

.profile-detail-item {
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #f1f3f4;
}

.profile-detail-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.detail-label {
    display: block;
    font-size: 0.75rem;
    font-weight: 600;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
}

.detail-value {
    font-size: 0.9rem;
    color: #495057;
}

.security-tip {
    display: flex;
    align-items: flex-start;
    margin-bottom: 0.75rem;
}

.security-tip:last-child {
    margin-bottom: 0;
}

.alert {
    border: none;
    border-radius: 10px;
    padding: 1rem 1.25rem;
    border-left: 4px solid;
}

.alert-success {
    background-color: #d1fae5;
    border-left-color: #10b981;
    color: #065f46;
}

.font-monospace {
    font-family: 'Courier New', monospace;
    font-size: 0.8rem;
}

@media (max-width: 767.98px) {
    .stat-card {
        padding: 15px;
        flex-direction: column;
        text-align: center;
        gap: 10px;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        font-size: 1.5rem;
    }

    .card-body {
        padding: 1rem;
    }

    .stat-value {
        font-size: 1rem;
    }
}
</style>