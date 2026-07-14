<script setup>
import { ref, computed, watch } from 'vue'
import { usePage, Link } from '@inertiajs/vue3'
import Sidebar from '@/Components/Sidebar.vue'
import Navbar from '@/Components/Navbar.vue'
import Footer from '@/Components/Footer.vue'
import { showSuccessToast, showErrorToast, showWarningToast, showInfoToast } from '@/utils/notifications'

const page = usePage()
const sidebarCollapsed = ref(false)

const user = computed(() => page.props.auth.user)

const toggleSidebar = () => {
    sidebarCollapsed.value = !sidebarCollapsed.value
}

// Watch for flash messages and display toast notifications
watch(
    () => page.props.flash,
    (flash) => {
        if (!flash) return
        if (flash.success) showSuccessToast(flash.success)
        if (flash.error)   showErrorToast(flash.error)
        if (flash.warning) showWarningToast(flash.warning)
        if (flash.info)    showInfoToast(flash.info)
    },
    { deep: true, immediate: true }
)
</script>

<template>
    <div class="wrapper">
        <!-- Sidebar -->
        <Sidebar
            :collapsed="sidebarCollapsed"
            @toggle="toggleSidebar"
        />

        <!-- Main Content -->
        <div class="main-content" :class="{ 'sidebar-collapsed': sidebarCollapsed }">
            <!-- Navbar -->
            <Navbar
                :user="user"
                @toggle-sidebar="toggleSidebar"
            />

            <!-- Page Content -->
            <main class="content">
                <div class="container-fluid p-4">
                    <slot />
                </div>
            </main>

            <!-- Footer -->
            <Footer />
        </div>
    </div>
</template>

<style scoped>
.wrapper {
    display: flex;
    min-height: 100vh;
    background: #f8f9fa;
}

.main-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    transition: margin-left 0.3s ease;
    margin-left: 250px;
}

.main-content.sidebar-collapsed {
    margin-left: 80px;
}

.content {
    flex: 1;
    padding-top: 60px;
}

@media (max-width: 768px) {
    .main-content {
        margin-left: 0;
    }

    .main-content.sidebar-collapsed {
        margin-left: 0;
    }
}
</style>
