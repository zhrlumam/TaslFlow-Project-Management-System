<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import DataTable from '@/Components/DataTable.vue'
import UnauthorizedAlert from '@/Components/UnauthorizedAlert.vue'
import { computed } from 'vue'
import { confirmDelete, showSuccessToast } from '@/utils/notifications'

const props = defineProps({
    categories: Object,
    filters: Object,
})

const page = usePage()
const can = computed(() => page.props.can ?? {})

const columns = [
    { key: 'name', label: 'Name', sortable: true },
    { key: 'description', label: 'Description', sortable: false },
    { key: 'is_active', label: 'Status', sortable: true },
    { key: 'created_at', label: 'Created At', sortable: true },
    { key: 'actions', label: 'Actions', sortable: false },
]

const deleteCategory = async (category) => {
    const confirmed = await confirmDelete(category.name, 'category')
    if (!confirmed) return

    router.delete(route('categories.destroy', category.uuid), {
        preserveScroll: true,
        onSuccess: () => showSuccessToast('Category deleted successfully!'),
    })
}
</script>

<template>
    <Head title="Categories" />

    <AppLayout>
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Categories</h2>
                <p class="text-muted mb-0">Manage project categories</p>
            </div>
            <div class="btn-group">
                <!-- Trash: hanya yg bisa delete -->
                <Link
                    v-if="can.category_delete"
                    :href="route('categories.trashed')"
                    class="btn btn-secondary"
                >
                    <i class="bi bi-trash me-1"></i> Trash
                </Link>
                <!-- Create: hanya yg punya izin -->
                <Link
                    v-if="can.category_create"
                    :href="route('categories.create')"
                    class="btn btn-primary"
                >
                    <i class="bi bi-plus-circle me-1"></i> Add Category
                </Link>
            </div>
        </div>

        <!-- Warning jika tidak bisa create -->
        <UnauthorizedAlert
            v-if="!can.category_create"
            message="Anda hanya dapat melihat daftar kategori. Aksi Tambah, Edit, dan Hapus tidak tersedia untuk role Anda."
            class="mb-4"
        />

        <!-- DataTable -->
        <DataTable
            :data="categories"
            :columns="columns"
            :filters="filters"
        >
            <!-- Filter Slot -->
            <template #filters>
                <div class="row g-2">
                    <div class="col-md-4">
                        <select
                            class="form-select"
                            :value="filters.is_active"
                            @change="(e) => router.get(route('categories.index'), { ...filters, is_active: e.target.value })"
                        >
                            <option value="">All Status</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input
                            type="date"
                            class="form-control"
                            placeholder="From Created Date"
                            title="From Created Date"
                            :value="filters.date_from"
                            @change="(e) => router.get(route('categories.index'), { ...filters, date_from: e.target.value })"
                        />
                    </div>
                    <div class="col-md-4">
                        <input
                            type="date"
                            class="form-control"
                            placeholder="To Created Date"
                            title="To Created Date"
                            :value="filters.date_to"
                            @change="(e) => router.get(route('categories.index'), { ...filters, date_to: e.target.value })"
                        />
                    </div>
                </div>
            </template>

            <!-- Row Slot -->
            <template #row="{ item }">
                <td>
                    <strong>{{ item.name }}</strong>
                </td>
                <td>
                    <span class="text-muted">{{ item.description || '-' }}</span>
                </td>
                <td>
                    <span :class="item.is_active ? 'badge bg-success' : 'badge bg-danger'">
                        {{ item.is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <small class="text-muted">
                        {{ new Date(item.created_at).toLocaleDateString() }}
                    </small>
                </td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <!-- View: semua yang bisa list -->
                        <Link
                            :href="route('categories.show', item.uuid)"
                            class="btn btn-info"
                            title="View"
                        >
                            <i class="bi bi-eye"></i>
                        </Link>

                        <!-- Edit: hanya yg punya izin -->
                        <Link
                            v-if="can.category_edit"
                            :href="route('categories.edit', item.uuid)"
                            class="btn btn-warning"
                            title="Edit"
                        >
                            <i class="bi bi-pencil"></i>
                        </Link>
                        <span
                            v-else
                            class="btn btn-outline-secondary btn-sm disabled"
                            title="Anda tidak memiliki izin edit"
                        >
                            <i class="bi bi-lock"></i>
                        </span>

                        <!-- Delete: hanya yg punya izin -->
                        <button
                            v-if="can.category_delete"
                            @click="deleteCategory(item)"
                            class="btn btn-danger"
                            title="Delete"
                        >
                            <i class="bi bi-trash"></i>
                        </button>
                        <span
                            v-else
                            class="btn btn-outline-secondary btn-sm disabled"
                            title="Anda tidak memiliki izin hapus"
                        >
                            <i class="bi bi-lock"></i>
                        </span>
                    </div>
                </td>
            </template>
        </DataTable>
    </AppLayout>
</template>

<style scoped>
.btn-group-sm .btn {
    padding: 4px 8px;
}
.btn.disabled {
    pointer-events: none;
    opacity: 0.45;
}
</style>
