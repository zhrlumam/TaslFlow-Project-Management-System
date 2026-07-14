<script setup>
import { computed, ref } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const props = defineProps({
    collapsed: Boolean
})

const emit = defineEmits(['toggle'])

const page = usePage()
const user = computed(() => page.props.auth.user)
const can  = computed(() => page.props.can || {})

const hasRole = (role) => {
    return user.value?.roles?.some(r => r.name === role) || false
}

const isActive = (...routeNames) => {
    return routeNames.some(r => route().current(r))
}

// Collapsible state for Reports group
const reportsOpen = ref(
    route().current('reports.*') || route().current('audit-logs.*')
)

// Show Reports section for any authenticated user with at least category-list
// (they'll see locked sub-items if they don't have individual permissions)
const showReports = computed(() => {
    return can.value.category_list // any authenticated user in the app
})
</script>

<template>
    <aside class="sidebar" :class="{ collapsed }">
        <div class="sidebar-header">
            <Link :href="route('dashboard')" class="logo">
                <i class="bi bi-kanban"></i>
                <span v-if="!collapsed" class="logo-text">TaskFlow</span>
            </Link>
        </div>

        <nav class="sidebar-nav">
            <ul class="nav flex-column">

                <!-- Dashboard -->
                <li class="nav-item">
                    <Link :href="route('dashboard')" class="nav-link" :class="{ active: isActive('dashboard') }">
                        <i class="bi bi-speedometer2"></i>
                        <span v-if="!collapsed" class="nav-text">Dashboard</span>
                    </Link>
                </li>

                <!-- Categories -->
                <li class="nav-item" v-if="can.category_list">
                    <Link :href="route('categories.index')" class="nav-link" :class="{ active: isActive('categories.index') }">
                        <i class="bi bi-folder"></i>
                        <span v-if="!collapsed" class="nav-text">Categories</span>
                    </Link>
                </li>

                <!-- Projects -->
                <li class="nav-item" v-if="can.project_list">
                    <Link :href="route('projects.index')" class="nav-link" :class="{ active: isActive('projects.index') }">
                        <i class="bi bi-diagram-3"></i>
                        <span v-if="!collapsed" class="nav-text">Projects</span>
                    </Link>
                </li>

                <!-- Tasks -->
                <li class="nav-item" v-if="can.task_list">
                    <Link :href="route('tasks.index')" class="nav-link" :class="{ active: isActive('tasks.index') }">
                        <i class="bi bi-check2-square"></i>
                        <span v-if="!collapsed" class="nav-text">Tasks</span>
                    </Link>
                </li>

                <!-- Users -->
                <li class="nav-item" v-if="can.user_list">
                    <Link :href="route('users.index')" class="nav-link" :class="{ active: isActive('users.index') }">
                        <i class="bi bi-people"></i>
                        <span v-if="!collapsed" class="nav-text">Users</span>
                    </Link>
                </li>

                <!-- Roles -->
                <li class="nav-item" v-if="can.role_list">
                    <Link :href="route('roles.index')" class="nav-link" :class="{ active: isActive('roles.index') }">
                        <i class="bi bi-shield-lock"></i>
                        <span v-if="!collapsed" class="nav-text">Roles</span>
                    </Link>
                </li>

                <!-- ─── Reports Group ─── -->
                <li class="nav-item" v-if="showReports">
                    <!-- Collapsible header -->
                    <button
                        @click="reportsOpen = !reportsOpen"
                        class="nav-link nav-group-header"
                        :class="{ active: isActive('audit-logs.index', 'reports.export-excel', 'reports.import-excel') }"
                        type="button"
                    >
                        <i class="bi bi-bar-chart-line"></i>
                        <span v-if="!collapsed" class="nav-text">Reports</span>
                        <i
                            v-if="!collapsed"
                            class="bi ms-auto chevron"
                            :class="reportsOpen ? 'bi-chevron-down' : 'bi-chevron-right'"
                        ></i>
                    </button>

                    <!-- Sub-items (hidden when sidebar collapsed) -->
                    <ul v-if="reportsOpen && !collapsed" class="nav flex-column sub-nav">
                        <li class="nav-item" v-if="can.audit_view">
                            <Link
                                :href="route('audit-logs.index')"
                                class="nav-link sub-link"
                                :class="{ active: isActive('audit-logs.index') }"
                            >
                                <i class="bi bi-clock-history"></i>
                                <span class="nav-text">Audit Trail</span>
                            </Link>
                        </li>
                        <!-- Disabled Audit Trail for non-authorized -->
                        <li class="nav-item" v-else>
                            <span class="nav-link sub-link disabled-link" title="Diperlukan permission: audit-view">
                                <i class="bi bi-lock"></i>
                                <span class="nav-text">Audit Trail</span>
                                <i class="bi bi-lock-fill ms-auto text-warning small"></i>
                            </span>
                        </li>

                        <li class="nav-item" v-if="can.excel_export">
                            <Link
                                :href="route('reports.export-excel')"
                                class="nav-link sub-link"
                                :class="{ active: isActive('reports.export-excel') }"
                            >
                                <i class="bi bi-file-earmark-arrow-down"></i>
                                <span class="nav-text">Export Excel</span>
                            </Link>
                        </li>
                        <!-- Disabled Export Excel for non-authorized -->
                        <li class="nav-item" v-else>
                            <span class="nav-link sub-link disabled-link" title="Diperlukan permission: excel-export">
                                <i class="bi bi-file-earmark-arrow-down"></i>
                                <span class="nav-text">Export Excel</span>
                                <i class="bi bi-lock-fill ms-auto text-warning small"></i>
                            </span>
                        </li>

                        <li class="nav-item" v-if="can.excel_import">
                            <Link
                                :href="route('reports.import-excel')"
                                class="nav-link sub-link"
                                :class="{ active: isActive('reports.import-excel') }"
                            >
                                <i class="bi bi-file-earmark-arrow-up"></i>
                                <span class="nav-text">Import Excel</span>
                            </Link>
                        </li>
                        <!-- Disabled Import Excel for non-authorized -->
                        <li class="nav-item" v-else>
                            <span class="nav-link sub-link disabled-link" title="Diperlukan permission: excel-import">
                                <i class="bi bi-file-earmark-arrow-up"></i>
                                <span class="nav-text">Import Excel</span>
                                <i class="bi bi-lock-fill ms-auto text-warning small"></i>
                            </span>
                        </li>

                        <!-- No-access notice if all locked -->
                        <li v-if="!can.audit_view && !can.excel_export && !can.excel_import" class="px-3 py-2">
                            <small class="text-warning opacity-75">
                                <i class="bi bi-info-circle me-1"></i>Tidak memiliki akses
                            </small>
                        </li>
                    </ul>
                </li>

                <!-- Reports group for users with ANY report-related permission (show locked state) -->
                <li class="nav-item" v-else-if="can.category_list">
                    <button
                        @click="reportsOpen = !reportsOpen"
                        class="nav-link nav-group-header opacity-50"
                        type="button"
                        title="Tidak memiliki akses ke Reports"
                    >
                        <i class="bi bi-bar-chart-line"></i>
                        <span v-if="!collapsed" class="nav-text">Reports</span>
                        <i v-if="!collapsed" class="bi bi-lock-fill ms-auto text-warning small"></i>
                    </button>
                </li>

            </ul>
        </nav>

        <button
            @click="emit('toggle')"
            class="toggle-btn"
            type="button"
        >
            <i :class="collapsed ? 'bi-chevron-right' : 'bi-chevron-left'"></i>
        </button>
    </aside>
</template>

<style scoped>
.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    height: 100vh;
    width: 250px;
    background: #2c3e50;
    color: white;
    transition: width 0.3s ease;
    z-index: 1000;
    box-shadow: 2px 0 5px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
}

.sidebar.collapsed {
    width: 80px;
}

.sidebar-header {
    height: 60px;
    display: flex;
    align-items: center;
    padding: 0 20px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    flex-shrink: 0;
}

.logo {
    display: flex;
    align-items: center;
    color: white;
    text-decoration: none;
    font-size: 1.5rem;
    font-weight: bold;
    gap: 10px;
}

.logo:hover {
    color: #3498db;
}

.logo-text {
    transition: opacity 0.3s ease;
}

.sidebar.collapsed .logo-text {
    opacity: 0;
    width: 0;
    overflow: hidden;
}

.sidebar-nav {
    flex: 1;
    overflow-y: auto;
    padding: 20px 0;
}

.nav-item {
    margin-bottom: 2px;
}

.nav-link {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    transition: all 0.25s ease;
    gap: 12px;
    font-size: 0.95rem;
    width: 100%;
    border: none;
    background: transparent;
    cursor: pointer;
    text-align: left;
}

.nav-link:hover {
    background: rgba(52, 152, 219, 0.15);
    color: white;
}

.nav-link.active {
    background: #3498db;
    color: white;
    border-left: 4px solid #2980b9;
}

.nav-link i {
    font-size: 1.2rem;
    min-width: 20px;
}

/* Sub navigation */
.sub-nav {
    background: rgba(0, 0, 0, 0.15);
    border-left: 2px solid rgba(52, 152, 219, 0.4);
    margin-left: 20px;
    border-radius: 0 0 4px 4px;
    overflow: hidden;
    animation: slideDown 0.2s ease;
}

@keyframes slideDown {
    from { opacity: 0; transform: translateY(-8px); }
    to   { opacity: 1; transform: translateY(0); }
}

.sub-link {
    padding: 9px 16px;
    font-size: 0.88rem;
    color: rgba(255,255,255,0.7);
}

.sub-link:hover {
    color: white;
    background: rgba(52, 152, 219, 0.12);
}

.sub-link.active {
    background: rgba(52, 152, 219, 0.6);
    color: white;
    border-left: 3px solid #3498db;
}

.sub-link i {
    font-size: 1rem;
}

/* Disabled links in sidebar */
.disabled-link {
    cursor: not-allowed;
    opacity: 0.55;
    pointer-events: all !important;
}

.disabled-link:hover {
    background: rgba(255, 193, 7, 0.08) !important;
    color: rgba(255,255,255,0.5) !important;
}

/* Group chevron animation */
.chevron {
    font-size: 0.75rem !important;
    min-width: auto !important;
    transition: transform 0.2s ease;
}

.sidebar.collapsed .nav-text {
    opacity: 0;
    width: 0;
    overflow: hidden;
}

.toggle-btn {
    position: absolute;
    bottom: 20px;
    right: 20px;
    background: #3498db;
    border: none;
    color: white;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.toggle-btn:hover {
    background: #2980b9;
    transform: scale(1.1);
}

@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
    }

    .sidebar.show {
        transform: translateX(0);
    }
}

.sidebar-nav::-webkit-scrollbar {
    width: 6px;
}

.sidebar-nav::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,0.2);
    border-radius: 3px;
}

.sidebar-nav::-webkit-scrollbar-thumb:hover {
    background: rgba(255,255,255,0.3);
}
</style>
