<script setup>
import { ref, onMounted, computed } from 'vue'
import { Head, Link, usePage, router } from '@inertiajs/vue3'

const props = defineProps({
    statistics: {
        type: Object,
        required: true
    },
    canLogin: String,
    canRegister: String
})

const page = usePage()
const isAuthenticated = computed(() => page.props.auth?.user)
const showMobileMenu = ref(false)

// Add logout function
const logout = () => {
    router.post(route('logout'))
}

// Animated counter
const animatedStats = ref({
    categories: 0,
    projects: 0,
    tasks: 0,
    users: 0,
    completed_tasks: 0
})

const animateCounter = (key, target) => {
    const duration = 2000
    const steps = 60
    const increment = target / steps
    const stepDuration = duration / steps
    let current = 0

    const timer = setInterval(() => {
        current += increment
        if (current >= target) {
            animatedStats.value[key] = target
            clearInterval(timer)
        } else {
            animatedStats.value[key] = Math.floor(current)
        }
    }, stepDuration)
}

onMounted(() => {
    Object.keys(props.statistics).forEach(key => {
        animateCounter(key, props.statistics[key])
    })
})

const features = [
    {
        icon: 'bi-kanban',
        title: 'Project Management',
        description: 'Kelola proyek dengan mudah, atur kategori, dan monitor progress secara real-time.'
    },
    {
        icon: 'bi-check2-square',
        title: 'Task Management',
        description: 'Buat, assign, dan track tasks dengan sistem yang intuitif dan efisien.'
    },
    {
        icon: 'bi-people',
        title: 'User Management',
        description: 'Kelola tim Anda dengan sistem user management yang powerful dan fleksibel.'
    },
    {
        icon: 'bi-shield-check',
        title: 'Role & Permission',
        description: 'Kontrol akses dengan sistem role-based permission yang aman dan terstruktur.'
    },
    {
        icon: 'bi-clock-history',
        title: 'Audit Trail',
        description: 'Track semua aktivitas dengan audit trail lengkap untuk keamanan maksimal.'
    },
    {
        icon: 'bi-graph-up',
        title: 'Reports & Monitoring',
        description: 'Dashboard analytics dan reporting yang komprehensif untuk decision making.'
    }
]

const benefits = [
    {
        icon: 'bi-shield-lock',
        title: 'Secure',
        description: 'Keamanan data terjamin dengan enkripsi dan audit trail'
    },
    {
        icon: 'bi-lightning',
        title: 'Fast',
        description: 'Performa tinggi dengan Laravel 12 dan Vue 3'
    },
    {
        icon: 'bi-hand-thumbs-up',
        title: 'Easy',
        description: 'Interface yang intuitif dan mudah digunakan'
    },
    {
        icon: 'bi-phone',
        title: 'Responsive',
        description: 'Akses dari device apapun dengan tampilan optimal'
    }
]

const workflow = [
    { step: '1', title: 'Create Project', icon: 'bi-plus-circle' },
    { step: '2', title: 'Assign Task', icon: 'bi-person-check' },
    { step: '3', title: 'Complete Task', icon: 'bi-check-circle' },
    { step: '4', title: 'Audit Log', icon: 'bi-file-text' }
]

const toggleMobileMenu = () => {
    showMobileMenu.value = !showMobileMenu.value
}

const scrollToSection = (sectionId) => {
    const element = document.getElementById(sectionId)
    if (element) {
        element.scrollIntoView({ behavior: 'smooth' })
        showMobileMenu.value = false
    }
}
</script>

<template>
    <Head title="Home - TaskFlow Project Management System" />

    <div class="landing-page">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
            <div class="container">
                <Link href="/" class="navbar-brand fw-bold text-primary">
                    <i class="bi bi-check2-circle me-2"></i>TaskFlow
                </Link>
                
                <button 
                    class="navbar-toggler" 
                    type="button" 
                    @click="toggleMobileMenu"
                    aria-label="Toggle navigation"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" :class="{ show: showMobileMenu }">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="#home" @click.prevent="scrollToSection('home')">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#features" @click.prevent="scrollToSection('features')">Features</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#about" @click.prevent="scrollToSection('about')">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#contact" @click.prevent="scrollToSection('contact')">Contact</a>
                        </li>
                    </ul>

                    <div class="d-flex ms-lg-3 gap-2">
                        <template v-if="isAuthenticated">
                            <Link :href="route('dashboard')" class="btn btn-primary">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </Link>
                            <button @click="logout" type="button" class="btn btn-outline-danger">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </template>
                        <template v-else>
                            <Link :href="canLogin" class="btn btn-outline-primary">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login
                            </Link>
                            <Link :href="canRegister" class="btn btn-primary">
                                <i class="bi bi-person-plus me-1"></i> Register
                            </Link>
                        </template>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section id="home" class="hero-section bg-gradient-primary text-white py-5">
            <div class="container">
                <div class="row align-items-center min-vh-75">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <h1 class="display-3 fw-bold mb-3 animate-fade-in">TaskFlow</h1>
                        <h2 class="display-6 mb-4 animate-fade-in">Project Management System</h2>
                        <p class="lead mb-4 animate-fade-in">
                            Sistem manajemen proyek berbasis Laravel 12 yang membantu perusahaan mengelola 
                            Project, Task, User, Role dan Audit Trail dengan efisien dan terstruktur.
                        </p>
                        <div class="d-flex gap-3 animate-fade-in">
                            <template v-if="isAuthenticated">
                                <Link :href="route('dashboard')" class="btn btn-light btn-lg">
                                    <i class="bi bi-speedometer2 me-2"></i> Go to Dashboard
                                </Link>
                                <button @click="logout" type="button" class="btn btn-outline-light btn-lg">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </template>
                            <template v-else>
                                <Link :href="canRegister" class="btn btn-light btn-lg">
                                    <i class="bi bi-rocket-takeoff me-2"></i> Get Started
                                </Link>
                                <Link :href="canLogin" class="btn btn-outline-light btn-lg">
                                    <i class="bi bi-box-arrow-in-right me-2"></i> Login
                                </Link>
                            </template>
                        </div>
                    </div>
                    <div class="col-lg-6 animate-fade-in">
                        <div class="hero-illustration">
                            <i class="bi bi-kanban display-1 text-white opacity-75"></i>
                            <div class="floating-card">
                                <i class="bi bi-check-circle text-success"></i>
                            </div>
                            <div class="floating-card delay-1">
                                <i class="bi bi-person-check text-info"></i>
                            </div>
                            <div class="floating-card delay-2">
                                <i class="bi bi-graph-up text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="display-5 fw-bold mb-3">Powerful Features</h2>
                    <p class="lead text-muted">Semua yang Anda butuhkan untuk manajemen proyek yang efektif</p>
                </div>
                <div class="row g-4">
                    <div v-for="(feature, index) in features" :key="index" class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm hover-lift">
                            <div class="card-body text-center p-4">
                                <div class="feature-icon mb-3">
                                    <i :class="feature.icon" class="text-primary"></i>
                                </div>
                                <h5 class="card-title fw-bold mb-3">{{ feature.title }}</h5>
                                <p class="card-text text-muted">{{ feature.description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why Choose Section -->
        <section class="py-5">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="display-5 fw-bold mb-3">Why Choose TaskFlow?</h2>
                    <p class="lead text-muted">Keunggulan yang membuat TaskFlow menjadi pilihan terbaik</p>
                </div>
                <div class="row g-4">
                    <div v-for="(benefit, index) in benefits" :key="index" class="col-md-6 col-lg-3">
                        <div class="card h-100 border-0 bg-light hover-lift">
                            <div class="card-body text-center p-4">
                                <div class="benefit-icon mb-3">
                                    <i :class="benefit.icon" class="text-primary"></i>
                                </div>
                                <h5 class="card-title fw-bold mb-2">{{ benefit.title }}</h5>
                                <p class="card-text text-muted small">{{ benefit.description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section class="py-5 bg-gradient-primary text-white">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="display-5 fw-bold mb-3">TaskFlow in Numbers</h2>
                    <p class="lead">Data real-time dari sistem kami</p>
                </div>
                <div class="row g-4">
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="stat-card text-center">
                            <div class="stat-icon mb-2">
                                <i class="bi bi-folder"></i>
                            </div>
                            <h3 class="display-6 fw-bold mb-1">{{ animatedStats.categories }}</h3>
                            <p class="mb-0 small">Categories</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="stat-card text-center">
                            <div class="stat-icon mb-2">
                                <i class="bi bi-kanban"></i>
                            </div>
                            <h3 class="display-6 fw-bold mb-1">{{ animatedStats.projects }}</h3>
                            <p class="mb-0 small">Total Projects</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="stat-card text-center">
                            <div class="stat-icon mb-2">
                                <i class="bi bi-list-task"></i>
                            </div>
                            <h3 class="display-6 fw-bold mb-1">{{ animatedStats.tasks }}</h3>
                            <p class="mb-0 small">Total Tasks</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="stat-card text-center">
                            <div class="stat-icon mb-2">
                                <i class="bi bi-people"></i>
                            </div>
                            <h3 class="display-6 fw-bold mb-1">{{ animatedStats.users }}</h3>
                            <p class="mb-0 small">Total Users</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="stat-card text-center">
                            <div class="stat-icon mb-2">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <h3 class="display-6 fw-bold mb-1">{{ animatedStats.completed_tasks }}</h3>
                            <p class="mb-0 small">Completed Tasks</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="stat-card text-center">
                            <div class="stat-icon mb-2">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <h3 class="display-6 fw-bold mb-1">
                                {{ animatedStats.tasks > 0 ? Math.round((animatedStats.completed_tasks / animatedStats.tasks) * 100) : 0 }}%
                            </h3>
                            <p class="mb-0 small">Success Rate</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Workflow Section -->
        <section class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="display-5 fw-bold mb-3">How It Works</h2>
                    <p class="lead text-muted">Workflow sederhana untuk produktivitas maksimal</p>
                </div>
                <div class="row g-4 justify-content-center">
                    <template v-for="(step, index) in workflow" :key="index">
                        <div class="col-6 col-md-3 col-lg-2">
                            <div class="workflow-step text-center">
                                <div class="step-circle mb-3 mx-auto">
                                    <i :class="step.icon"></i>
                                </div>
                                <div class="step-number badge bg-primary mb-2">Step {{ step.step }}</div>
                                <h6 class="fw-bold">{{ step.title }}</h6>
                            </div>
                        </div>
                        <!-- Arrow between steps (desktop only) -->
                        <div v-if="index < workflow.length - 1" class="col-auto d-none d-lg-flex align-items-center workflow-arrow-col">
                            <i class="bi bi-arrow-right text-primary workflow-arrow-icon"></i>
                        </div>
                    </template>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="py-5">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <h2 class="display-5 fw-bold mb-4">About TaskFlow</h2>
                        <p class="lead mb-4">
                            TaskFlow adalah solusi manajemen proyek modern yang dibangun dengan teknologi terkini 
                            untuk membantu tim Anda bekerja lebih efisien dan terorganisir.
                        </p>
                        <p class="mb-4">
                            Dengan fitur-fitur lengkap seperti project management, task tracking, user management, 
                            role-based access control, dan audit trail, TaskFlow memberikan kontrol penuh atas 
                            semua aspek manajemen proyek Anda.
                        </p>
                        <div class="d-flex gap-3 flex-wrap">
                            <div class="badge bg-primary-subtle text-primary p-2 px-3">
                                <i class="bi bi-check-circle me-1"></i> Laravel 12
                            </div>
                            <div class="badge bg-success-subtle text-success p-2 px-3">
                                <i class="bi bi-check-circle me-1"></i> Vue 3
                            </div>
                            <div class="badge bg-info-subtle text-info p-2 px-3">
                                <i class="bi bi-check-circle me-1"></i> Bootstrap 5
                            </div>
                            <div class="badge bg-warning-subtle text-warning p-2 px-3">
                                <i class="bi bi-check-circle me-1"></i> Inertia.js
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-image">
                            <div class="card border-0 shadow-lg">
                                <div class="card-body p-5 text-center">
                                    <i class="bi bi-gear-fill display-1 text-primary mb-4"></i>
                                    <h4 class="fw-bold mb-3">Built with Modern Stack</h4>
                                    <p class="text-muted">
                                        Menggunakan teknologi terdepan untuk performa dan skalabilitas terbaik
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Call to Action Section -->
        <section class="py-5 bg-gradient-primary text-white">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-lg cta-card">
                            <div class="card-body text-center p-5">
                                <i class="bi bi-rocket-takeoff display-3 text-primary mb-4"></i>
                                <h2 class="display-5 fw-bold mb-4 text-dark">
                                    Ready to Manage Your Projects?
                                </h2>
                                <p class="lead text-muted mb-4">
                                    Mulai kelola proyek Anda dengan lebih efisien menggunakan TaskFlow
                                </p>
                                <div class="d-flex gap-3 justify-content-center">
                                    <template v-if="isAuthenticated">
                                        <Link :href="route('dashboard')" class="btn btn-primary btn-lg">
                                            <i class="bi bi-speedometer2 me-2"></i> Go to Dashboard
                                        </Link>
                                        <button @click="logout" type="button" class="btn btn-outline-primary btn-lg">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </button>
                                    </template>
                                    <template v-else>
                                        <Link :href="canRegister" class="btn btn-primary btn-lg">
                                            <i class="bi bi-person-plus me-2"></i> Get Started Free
                                        </Link>
                                        <Link :href="canLogin" class="btn btn-outline-primary btn-lg">
                                            <i class="bi bi-box-arrow-in-right me-2"></i> Login Now
                                        </Link>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer id="contact" class="footer bg-dark text-white py-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-4 mb-4 mb-lg-0">
                        <h4 class="fw-bold mb-3">
                            <i class="bi bi-check2-circle me-2"></i>TaskFlow
                        </h4>
                        <p class="text-white-50">
                            Modern project management system built with Laravel 12, Vue 3, 
                            Bootstrap 5, and Inertia.js
                        </p>
                        <div class="social-links mt-3">
                            <a href="#" class="text-white me-3"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="text-white me-3"><i class="bi bi-twitter"></i></a>
                            <a href="#" class="text-white me-3"><i class="bi bi-linkedin"></i></a>
                            <a href="#" class="text-white"><i class="bi bi-github"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <h5 class="fw-bold mb-3">Quick Links</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <a href="#home" @click.prevent="scrollToSection('home')" class="text-white-50 text-decoration-none hover-text-white">
                                    <i class="bi bi-chevron-right me-1"></i> Home
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="#features" @click.prevent="scrollToSection('features')" class="text-white-50 text-decoration-none hover-text-white">
                                    <i class="bi bi-chevron-right me-1"></i> Features
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="#about" @click.prevent="scrollToSection('about')" class="text-white-50 text-decoration-none hover-text-white">
                                    <i class="bi bi-chevron-right me-1"></i> About
                                </a>
                            </li>
                            <li class="mb-2">
                                <template v-if="isAuthenticated">
                                    <Link :href="route('dashboard')" class="text-white-50 text-decoration-none hover-text-white">
                                        <i class="bi bi-chevron-right me-1"></i> Dashboard
                                    </Link>
                                </template>
                                <template v-else>
                                    <Link :href="canLogin" class="text-white-50 text-decoration-none hover-text-white">
                                        <i class="bi bi-chevron-right me-1"></i> Login
                                    </Link>
                                </template>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <h5 class="fw-bold mb-3">Technology Stack</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2 text-white-50">
                                <i class="bi bi-check2 text-success me-2"></i> Laravel 12
                            </li>
                            <li class="mb-2 text-white-50">
                                <i class="bi bi-check2 text-success me-2"></i> Vue 3
                            </li>
                            <li class="mb-2 text-white-50">
                                <i class="bi bi-check2 text-success me-2"></i> Bootstrap 5
                            </li>
                            <li class="mb-2 text-white-50">
                                <i class="bi bi-check2 text-success me-2"></i> Inertia.js
                            </li>
                        </ul>
                    </div>
                </div>
                <hr class="my-4 bg-white opacity-10">
                <div class="text-center text-white-50">
                    <p class="mb-0">
                        &copy; {{ new Date().getFullYear() }} TaskFlow. All rights reserved. 
                        Built with <i class="bi bi-heart-fill text-danger"></i> using modern technologies.
                    </p>
                </div>
            </div>
        </footer>
    </div>
</template>

<style scoped>
/* Modern Color Palette */
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

/* Hero Section */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    position: relative;
    overflow: hidden;
}

.bg-gradient-primary::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    opacity: 0.3;
    z-index: 0;
}

.bg-gradient-primary > * {
    position: relative;
    z-index: 1;
}

.min-vh-75 {
    min-height: 80vh;
}

.hero-illustration {
    position: relative;
    text-align: center;
    padding: 3rem;
}

.hero-illustration > i {
    font-size: 200px !important;
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 0.6;
        transform: scale(1);
    }
    50% {
        opacity: 0.8;
        transform: scale(1.05);
    }
}

.floating-card {
    position: absolute;
    background: white;
    border-radius: 20px;
    width: 90px;
    height: 90px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
    animation: float 3s ease-in-out infinite;
    font-size: 2.5rem;
    backdrop-filter: blur(10px);
}

.floating-card:nth-child(2) {
    top: 10%;
    right: 10%;
}

.floating-card:nth-child(3) {
    top: 50%;
    left: 10%;
}

.floating-card:nth-child(4) {
    bottom: 10%;
    right: 30%;
}

.floating-card.delay-1 {
    animation-delay: 0.7s;
}

.floating-card.delay-2 {
    animation-delay: 1.4s;
}

@keyframes float {
    0%, 100% {
        transform: translateY(0) rotate(0deg);
    }
    50% {
        transform: translateY(-25px) rotate(5deg);
    }
}

/* Animations */
.animate-fade-in {
    animation: fadeIn 1s ease-in;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Modern Cards */
.hover-lift {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border-radius: 16px;
    overflow: hidden;
}

.hover-lift:hover {
    transform: translateY(-12px) scale(1.02);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2) !important;
}

.hover-lift::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    transform: scaleX(0);
    transition: transform 0.4s ease;
}

.hover-lift:hover::before {
    transform: scaleX(1);
}

.feature-icon i {
    font-size: 3.5rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.benefit-icon i {
    font-size: 3rem;
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-10px);
    }
}

/* Statistics with Modern Design */
.stat-card {
    padding: 1.5rem;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
}

.stat-card:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: scale(1.05);
}

.stat-icon i {
    font-size: 3rem;
    opacity: 0.9;
}

/* Workflow with Modern Step Design */
.workflow-step {
    position: relative;
}

.step-circle {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 3rem;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
    transition: all 0.3s ease;
    position: relative;
}

.step-circle::before {
    content: '';
    position: absolute;
    inset: -3px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    z-index: -1;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.workflow-step:hover .step-circle {
    transform: scale(1.1) rotate(5deg);
}

.workflow-step:hover .step-circle::before {
    opacity: 0.3;
}

/* Workflow Arrow - Fixed positioning */
.workflow-arrow-col {
    padding: 0 !important;
    max-width: 50px;
}

.workflow-arrow-icon {
    font-size: 2.5rem;
    animation: arrowBounce 1.5s infinite;
}

@keyframes arrowBounce {
    0%, 100% {
        transform: translateX(0);
    }
    50% {
        transform: translateX(10px);
    }
}

/* CTA Card with Glass Effect */
.cta-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 24px;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.cta-card i {
    animation: rocketBounce 2s infinite;
}

@keyframes rocketBounce {
    0%, 100% {
        transform: translateY(0) rotate(0deg);
    }
    50% {
        transform: translateY(-15px) rotate(-5deg);
    }
}

/* Modern Button Styling */
.btn-lg {
    padding: 0.875rem 2rem;
    font-weight: 600;
    border-radius: 12px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.btn-lg:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.btn-light {
    background: white;
    border: none;
}

.btn-outline-light {
    border: 2px solid white;
    background: transparent;
}

.btn-outline-light:hover {
    background: white;
    color: #667eea !important;
}

/* Navbar Enhancement */
.navbar {
    backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.95) !important;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.navbar-brand {
    font-size: 1.5rem;
    font-weight: 700;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.nav-link {
    font-weight: 500;
    position: relative;
    transition: color 0.3s ease;
}

.nav-link::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 2px;
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    transition: all 0.3s ease;
    transform: translateX(-50%);
}

.nav-link:hover::after {
    width: 80%;
}

/* Footer Enhancement */
.footer {
    background: #1a1a2e;
}

.footer a {
    transition: all 0.3s ease;
}

.footer a:hover {
    color: white !important;
    transform: translateX(5px);
}

.social-links a {
    display: inline-block;
    width: 45px;
    height: 45px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    text-align: center;
    line-height: 45px;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.social-links a:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: white;
    transform: translateY(-5px) rotate(5deg);
}

.hover-text-white:hover {
    color: white !important;
}

/* Section Spacing */
section {
    padding: 5rem 0;
}

/* Typography Enhancement */
.display-3, .display-5 {
    font-weight: 800;
    line-height: 1.2;
}

.lead {
    font-size: 1.25rem;
    line-height: 1.8;
}

/* Badge Enhancement */
.badge {
    padding: 0.5rem 1rem;
    font-size: 0.9rem;
    font-weight: 600;
    border-radius: 8px;
}

/* Mobile Menu Enhancement */
@media (max-width: 991px) {
    .navbar-collapse {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        margin-top: 1rem;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    }
}

/* Responsive Adjustments */
@media (max-width: 1199px) {
    .step-circle {
        width: 90px;
        height: 90px;
        font-size: 2.5rem;
    }
}

@media (max-width: 991px) {
    .display-3 {
        font-size: 3rem;
    }
    
    .display-5 {
        font-size: 2.25rem;
    }
    
    .display-6 {
        font-size: 1.75rem;
    }
    
    .min-vh-75 {
        min-height: auto;
        padding: 2rem 0;
    }
    
    .hero-illustration > i {
        font-size: 150px !important;
    }
    
    .floating-card {
        width: 75px;
        height: 75px;
        font-size: 2rem;
    }
}

@media (max-width: 768px) {
    .display-3 {
        font-size: 2.5rem;
    }
    
    .display-5 {
        font-size: 1.85rem;
    }
    
    .display-6 {
        font-size: 1.4rem;
    }
    
    .lead {
        font-size: 1.1rem;
    }
    
    .step-circle {
        width: 80px;
        height: 80px;
        font-size: 2rem;
    }
    
    .hero-illustration > i {
        font-size: 100px !important;
    }
    
    .floating-card {
        width: 60px;
        height: 60px;
        font-size: 1.5rem;
    }
    
    .floating-card:nth-child(2) {
        top: 5%;
        right: 5%;
    }

    .floating-card:nth-child(3) {
        top: 50%;
        left: 5%;
    }

    .floating-card:nth-child(4) {
        bottom: 5%;
        right: 25%;
    }
    
    section {
        padding: 3rem 0;
    }
    
    .stat-card {
        padding: 1rem;
    }
    
    .stat-icon i {
        font-size: 2.5rem;
    }
    
    .feature-icon i {
        font-size: 2.5rem;
    }
    
    .benefit-icon i {
        font-size: 2.5rem;
    }
    
    .btn-lg {
        padding: 0.75rem 1.5rem;
        font-size: 1rem;
    }
    
    .cta-card .card-body {
        padding: 2.5rem 1.5rem !important;
    }
    
    .navbar-brand {
        font-size: 1.25rem;
    }
}

@media (max-width: 576px) {
    .display-3 {
        font-size: 2rem;
    }
    
    .display-5 {
        font-size: 1.5rem;
    }
    
    .display-6 {
        font-size: 1.25rem;
    }
    
    .lead {
        font-size: 1rem;
    }
    
    .hero-illustration {
        padding: 1.5rem;
    }
    
    .hero-illustration > i {
        font-size: 80px !important;
    }
    
    .floating-card {
        width: 50px;
        height: 50px;
        font-size: 1.25rem;
    }
    
    .step-circle {
        width: 70px;
        height: 70px;
        font-size: 1.75rem;
    }
    
    .stat-card h3 {
        font-size: 2rem;
    }
    
    .stat-card p {
        font-size: 0.85rem;
    }
    
    section {
        padding: 2.5rem 0;
    }
    
    .btn-lg {
        padding: 0.65rem 1.25rem;
        font-size: 0.95rem;
        width: 100%;
        margin-bottom: 0.5rem;
    }
    
    .d-flex.gap-3 {
        flex-direction: column;
        gap: 0.5rem !important;
    }
    
    .social-links a {
        width: 40px;
        height: 40px;
        line-height: 40px;
        font-size: 0.9rem;
    }
    
    .feature-icon i,
    .benefit-icon i {
        font-size: 2rem;
    }
    
    .stat-icon i {
        font-size: 2rem;
    }
    
    .cta-card i {
        font-size: 3rem !important;
    }
    
    .cta-card .card-body {
        padding: 2rem 1rem !important;
    }
    
    .navbar-toggler {
        padding: 0.5rem;
        font-size: 1rem;
    }
}

/* Smooth Scrolling */
html {
    scroll-behavior: smooth;
}

/* Selection Color */
::selection {
    background: #667eea;
    color: white;
}

/* Loading Animation for Page */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.landing-page {
    animation: fadeInUp 0.6s ease-out;
}
</style>
