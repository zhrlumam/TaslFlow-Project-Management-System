<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
    data: Object,        // Paginated data from backend
    columns: Array,      // Column definitions
    filters: Object,     // Current filters
})

const sortColumn = ref(props.filters?.sort_by || '')
const sortOrder = ref(props.filters?.sort_order || 'desc')
const searchQuery = ref(props.filters?.search || '')

const handleSort = (column) => {
    if (!column.sortable) return
    
    if (sortColumn.value === column.key) {
        sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc'
    } else {
        sortColumn.value = column.key
        sortOrder.value = 'asc'
    }
    
    router.get(route(route().current()), {
        ...props.filters,
        sort_by: sortColumn.value,
        sort_order: sortOrder.value,
    }, {
        preserveState: true,
        preserveScroll: true,
    })
}

const handleSearch = () => {
    router.get(route(route().current()), {
        ...props.filters,
        search: searchQuery.value,
    }, {
        preserveState: true,
        preserveScroll: true,
    })
}

const handlePageChange = (url) => {
    if (!url) return
    
    router.get(url, {}, {
        preserveState: true,
        preserveScroll: true,
    })
}
</script>

<template>
    <div class="datatable-wrapper">
        <!-- Search Bar -->
        <div class="mb-3">
            <div class="row">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            v-model="searchQuery"
                            @keyup.enter="handleSearch"
                            type="text"
                            class="form-control"
                            placeholder="Search..."
                        >
                        <button @click="handleSearch" class="btn btn-primary" type="button">
                            Search
                        </button>
                    </div>
                </div>
                <div class="col-md-6">
                    <slot name="filters"></slot>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th 
                            v-for="column in columns" 
                            :key="column.key"
                            @click="handleSort(column)"
                            :class="{ 'cursor-pointer': column.sortable }"
                        >
                            {{ column.label }}
                            <span v-if="column.sortable && sortColumn === column.key">
                                <i :class="sortOrder === 'asc' ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
                            </span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="!data.data || data.data.length === 0">
                        <td :colspan="columns.length" class="text-center text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            No data available
                        </td>
                    </tr>
                    <tr v-for="item in data.data" :key="item.id">
                        <slot name="row" :item="item"></slot>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div v-if="data.last_page > 1" class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Showing {{ data.from }} to {{ data.to }} of {{ data.total }} entries
            </div>
            <nav>
                <ul class="pagination mb-0">
                    <li class="page-item" :class="{ disabled: !data.prev_page_url }">
                        <button 
                            @click="handlePageChange(data.prev_page_url)"
                            class="page-link"
                            :disabled="!data.prev_page_url"
                        >
                            Previous
                        </button>
                    </li>
                    
                    <li 
                        v-for="page in data.links.slice(1, -1)" 
                        :key="page.label"
                        class="page-item"
                        :class="{ active: page.active }"
                    >
                        <button 
                            @click="handlePageChange(page.url)"
                            class="page-link"
                            v-html="page.label"
                        ></button>
                    </li>
                    
                    <li class="page-item" :class="{ disabled: !data.next_page_url }">
                        <button 
                            @click="handlePageChange(data.next_page_url)"
                            class="page-link"
                            :disabled="!data.next_page_url"
                        >
                            Next
                        </button>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</template>

<style scoped>
.datatable-wrapper {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.cursor-pointer {
    cursor: pointer;
    user-select: none;
}

.cursor-pointer:hover {
    background: #f8f9fa;
}

thead th {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    color: #6c757d;
    border-bottom: 2px solid #e0e0e0;
}

tbody tr:hover {
    background: #f8f9fa;
}
</style>
