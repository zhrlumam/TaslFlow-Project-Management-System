<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import DataTable from '@/Components/DataTable.vue'
import { confirmRestore, showSuccessToast } from '@/utils/notifications'

const props = defineProps({
    categories: Object,
    filters: Object,
})

const columns = [
    { key: 'name', label: 'Name', sortable: true },
    { key: 'description', label: 'Description', sortable: false },
    { key: 'deleted_at', label: 'Deleted At', sortable: true },
    { key: 'actions', label: 'Actions', sortable: false },
]

const restoreCategory = async (category) => {
    const confirmed = await confirmRestore(category.name)
    if (!confirmed) return
    
    router.post(route('categories.restore', category.uuid), {}, {
        preserveScroll: true,
        onSuccess: () => {
            showSuccessToast('Category restored successfully!')
        }
    })
}
</script>

<template>
    <Head title="Trashed Categories" />

    <AppLayout>
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Trashed Categories</h2>
                <p class="text-muted mb-0">Manage deleted categories</p>
            </div>
            <Link 
                :href="route('categories.index')" 
                class="btn btn-secondary"
            >
                <i class="bi bi-arrow-left me-1"></i>
                Back to Categories
            </Link>
        </div>

        <!-- DataTable -->
        <DataTable 
            :data="categories" 
            :columns="columns"
            :filters="filters"
        >
            <!-- Row Slot -->
            <template #row="{ item }">
                <td>
                    <strong>{{ item.name }}</strong>
                </td>
                <td>
                    <span class="text-muted">
                        {{ item.description || '-' }}
                    </span>
                </td>
                <td>
                    <small class="text-muted">
                        {{ new Date(item.deleted_at).toLocaleString() }}
                    </small>
                </td>
                <td>
                    <button 
                        @click="restoreCategory(item)"
                        class="btn btn-sm btn-success"
                        title="Restore"
                    >
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Restore
                    </button>
                </td>
            </template>
        </DataTable>

        <!-- Empty State -->
        <div v-if="!categories.data || categories.data.length === 0" class="text-center py-5">
            <i class="bi bi-trash fs-1 text-muted mb-3 d-block"></i>
            <h5 class="text-muted">No Trashed Categories</h5>
            <p class="text-muted">All deleted categories will appear here</p>
            <Link 
                :href="route('categories.index')" 
                class="btn btn-primary"
            >
                <i class="bi bi-arrow-left me-1"></i>
                Back to Categories
            </Link>
        </div>
    </AppLayout>
</template>

<style scoped>
.btn-group-sm .btn {
    padding: 4px 8px;
}
</style>
