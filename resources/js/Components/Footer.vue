<template>
    <footer class="footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0">
                        &copy; {{ currentYear }} TaskFlow. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">
                        Version 1.0.0 | Powered by Laravel & Vue.js
                    </p>
                </div>
            </div>
        </div>
    </footer>
</template>

<script setup>
import { computed } from 'vue'

const currentYear = computed(() => new Date().getFullYear())
</script>

<style scoped>
.footer {
    background: white;
    border-top: 1px solid #e0e0e0;
    padding: 15px 0;
    margin-top: auto;
}

.footer p {
    color: #6c757d;
    font-size: 0.875rem;
}
</style>
