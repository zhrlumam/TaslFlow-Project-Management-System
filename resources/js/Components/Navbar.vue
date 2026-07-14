<script setup>
import { Link, router } from '@inertiajs/vue3'
import { onMounted, nextTick, ref } from 'vue'

const props = defineProps({
    user: Object
})

const emit = defineEmits(['toggle-sidebar'])

const dropdownOpen = ref(false)

const logout = () => {
    router.post(route('logout'))
}

const toggleDropdown = () => {
    dropdownOpen.value = !dropdownOpen.value
}

const closeDropdown = () => {
    dropdownOpen.value = false
}

// Close dropdown when clicking outside
onMounted(() => {
    document.addEventListener('click', (e) => {
        const dropdown = document.querySelector('.dropdown')
        if (dropdown && !dropdown.contains(e.target)) {
            dropdownOpen.value = false
        }
    })
})
</script>

<template>
    <nav class="navbar">
        <div class="navbar-content">
            <!-- Mobile Menu Toggle -->
            <button 
                @click="emit('toggle-sidebar')" 
                class="btn btn-link d-md-none"
                type="button"
            >
                <i class="bi bi-list fs-4"></i>
            </button>

            <!-- Navbar Title -->
            <div class="navbar-title d-none d-md-block">
                <h5 class="mb-0">TaskFlow - Project Management</h5>
            </div>

            <!-- User Profile Dropdown - Right Side -->
            <div class="navbar-end">
                <div class="dropdown" :class="{ show: dropdownOpen }">
                    <button 
                        class="btn btn-link user-dropdown" 
                        type="button" 
                        @click="toggleDropdown"
                        :aria-expanded="dropdownOpen"
                    >
                        <i class="bi bi-person-circle me-2"></i>
                        <span class="d-none d-md-inline">{{ user?.name }}</span>
                        <i class="bi bi-chevron-down ms-1"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" :class="{ show: dropdownOpen }">
                        <li>
                            <div class="dropdown-header">
                                <strong>{{ user?.name }}</strong>
                                <br>
                                <small class="text-muted">{{ user?.email }}</small>
                                <br>
                                <span 
                                    v-for="role in user?.roles" 
                                    :key="role.id"
                                    class="badge bg-primary mt-1 me-1"
                                >
                                    {{ role.name }}
                                </span>
                            </div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <Link 
                                :href="route('profile.edit')" 
                                class="dropdown-item"
                                @click="closeDropdown"
                            >
                                <i class="bi bi-person me-2"></i>Profile
                            </Link>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <button 
                                @click="logout" 
                                type="button" 
                                class="dropdown-item text-danger"
                            >
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</template>

<style scoped>
.navbar {
    position: fixed;
    top: 0;
    right: 0;
    left: 250px;
    height: 60px;
    background: white;
    border-bottom: 1px solid #e0e0e0;
    z-index: 999;
    transition: left 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.navbar-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 100%;
    padding: 0 20px;
    width: 100%;
}

.navbar-title h5 {
    color: #2c3e50;
    font-weight: 600;
}

.navbar-end {
    display: flex;
    align-items: center;
    margin-left: auto;
}

.dropdown {
    position: relative;
}

.user-dropdown {
    color: #2c3e50;
    text-decoration: none;
    display: flex;
    align-items: center;
    border: none;
    background: none;
    padding: 8px 12px;
    border-radius: 8px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.user-dropdown:hover {
    color: #3498db;
    background: #f8f9fa;
}

.user-dropdown:focus {
    outline: none;
    box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
}

.dropdown-menu {
    position: absolute;
    right: 0;
    left: auto;
    top: 100%;
    margin-top: 8px;
    min-width: 280px;
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    padding: 0;
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.3s ease;
    display: block;
}

.dropdown-menu.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.dropdown-header {
    padding: 15px 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px 12px 0 0;
    border-bottom: 1px solid #e0e0e0;
}

.dropdown-header .badge {
    background: rgba(255, 255, 255, 0.2) !important;
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.dropdown-item {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    color: #495057;
    text-decoration: none;
    transition: all 0.2s ease;
    border: none;
    background: none;
    width: 100%;
    text-align: left;
    cursor: pointer;
}

.dropdown-item:hover {
    background: #f8f9fa;
    color: #2c3e50;
    text-decoration: none;
}

.dropdown-item.text-danger:hover {
    background: #fef2f2;
    color: #dc2626;
}

.dropdown-divider {
    margin: 0;
    border-color: #e0e0e0;
}

.bi-chevron-down {
    font-size: 0.8rem;
    transition: transform 0.3s ease;
}

.dropdown.show .bi-chevron-down {
    transform: rotate(180deg);
}

@media (max-width: 768px) {
    .navbar {
        left: 0;
    }
    
    .navbar-content {
        padding: 0 15px;
    }
    
    .dropdown-menu {
        min-width: 260px;
        right: 15px;
    }
    
    .dropdown-header {
        padding: 12px 15px;
    }
    
    .dropdown-item {
        padding: 10px 15px;
    }
}
</style>
