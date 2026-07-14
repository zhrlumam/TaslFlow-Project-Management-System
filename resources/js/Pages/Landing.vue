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
                <div class="row g-4 align-items-center justify-content-center">
                    <div v-for="(step, index) in workflow" :key="index" class="col-6 col-md-3 col-lg-2">
                        <div class="workflow-step text-center">
                            <div class="step-circle mb-3 mx-auto">
                                <i :class="step.icon"></i>
                            </div>
                            <div class="step-number badge bg-primary mb-2">Step {{ step.step }}</div>
                            <h6 class="fw-bold">{{ step.title }}</h6>
                        </div>
                        <div v-if="index < workflow.length - 1" class="workflow-arrow d-none d-md-block">
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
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
/* Hero Section */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.min-vh-75 {
    min-height: 75vh;
}

.hero-illustration {
    position: relative;
    text-align: center;
    padding: 3rem;
}

.floating-card {
    position: absolute;
    background: white;
    border-radius: 50%;
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    animation: float 3s ease-in-out infinite;
    font-size: 2rem;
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
    animation-delay: 0.5s;
}

.floating-card.delay-2 {
    animation-delay: 1s;
}

@keyframes float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-20px);
    }
}

/* Animations */
.animate-fade-in {
    animation: fadeIn 1s ease-in;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Cards */
.hover-lift {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
}

.feature-icon i {
    font-size: 3rem;
}

.benefit-icon i {
    font-size: 2.5rem;
}

/* Statistics */
.stat-card {
    padding: 1rem;
}

.stat-icon i {
    font-size: 2.5rem;
}

/* Workflow */
.workflow-step {
    position: relative;
}

.step-circle {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2.5rem;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.workflow-arrow {
    position: absolute;
    top: 50%;
    right: -30%;
    transform: translateY(-50%);
    font-size: 2rem;
    color: #667eea;
}

/* CTA Card */
.cta-card {
    background: white;
    border-radius: 20px;
}

/* Footer */
.footer a:hover {
    color: white !important;
}

.social-links a {
    display: inline-block;
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    text-align: center;
    line-height: 40px;
    transition: all 0.3s ease;
}

.social-links a:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-3px);
}

.hover-text-white:hover {
    color: white !important;
}

/* Mobile Menu */
@media (max-width: 991px) {
    .navbar-collapse {
        background: white;
        padding: 1rem;
        border-radius: 0.5rem;
        margin-top: 1rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
}

/* Responsive */
@media (max-width: 768px) {
    .display-3 {
        font-size: 2.5rem;
    }
    
    .display-5 {
        font-size: 2rem;
    }
    
    .display-6 {
        font-size: 1.5rem;
    }
    
    .workflow-arrow {
        display: none !important;
    }
}
</style>
