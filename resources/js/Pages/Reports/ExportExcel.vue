<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { Head, usePage, router, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { showSuccessToast, showErrorToast } from '@/utils/notifications'

const page = usePage()
const can  = computed(() => page.props.can || {})

// ── State ────────────────────────────────────────────────
const selectedModel   = ref('Project')
const selectedColumns = ref([])
const isExporting     = ref(false)
const jobHistory      = ref([])
const pollingInterval = ref(null)

// ── Column definitions per model ──────────────────────────
const modelColumns = {
    Category: [
        { key: 'name',        label: 'Name' },
        { key: 'description', label: 'Description' },
        { key: 'is_active',   label: 'Status' },
        { key: 'created_at',  label: 'Created Date' },
    ],
    Project: [
        { key: 'name',        label: 'Project Name' },
        { key: 'category',    label: 'Category' },
        { key: 'description', label: 'Description' },
        { key: 'start_date',  label: 'Start Date' },
        { key: 'end_date',    label: 'End Date' },
        { key: 'is_active',   label: 'Status' },
        { key: 'created_at',  label: 'Created Date' },
    ],
    Task: [
        { key: 'title',       label: 'Task Title' },
        { key: 'project',     label: 'Project' },
        { key: 'assigned_to', label: 'Assigned To' },
        { key: 'description', label: 'Description' },
        { key: 'deadline',    label: 'Deadline' },
        { key: 'completed',   label: 'Completed' },
        { key: 'created_at',  label: 'Created Date' },
    ],
    User: [
        { key: 'name',       label: 'Name' },
        { key: 'email',      label: 'Email' },
        { key: 'role',       label: 'Role' },
        { key: 'is_active',  label: 'Status' },
        { key: 'created_at', label: 'Created Date' },
    ],
}

const currentColumns = computed(() => modelColumns[selectedModel.value] || [])

// Auto-select all when model changes
const onModelChange = () => {
    selectedColumns.value = currentColumns.value.map(c => c.key)
}

const toggleColumn = (key) => {
    if (selectedColumns.value.includes(key)) {
        selectedColumns.value = selectedColumns.value.filter(k => k !== key)
    } else {
        selectedColumns.value.push(key)
    }
}

const selectAll  = () => { selectedColumns.value = currentColumns.value.map(c => c.key) }
const clearAll   = () => { selectedColumns.value = [] }

// ── Submit Export ─────────────────────────────────────────
const submitExport = () => {
    if (selectedColumns.value.length === 0) {
        showErrorToast('Please select at least one column.')
        return
    }
    isExporting.value = true

    router.post(
        route('excel-jobs.export'),
        {
            model_type: selectedModel.value,
            columns:    selectedColumns.value,
        },
        {
            preserveScroll: true,
            onSuccess: () => {
                showSuccessToast('Export queued! Check history below.')
                isExporting.value = false
                loadHistory()
            },
            onError: (err) => {
                showErrorToast(Object.values(err)[0] || 'Export failed.')
                isExporting.value = false
            },
        }
    )
}

// ── Job History ───────────────────────────────────────────
const loadHistory = async () => {
    try {
        const res = await fetch(route('excel-jobs.list'))
        const data = await res.json()
        jobHistory.value = data.filter(j => j.type === 'export')
    } catch {}
}

const pollPending = async () => {
    const hasPending = jobHistory.value.some(j => ['pending','processing'].includes(j.status))
    if (hasPending) await loadHistory()
}

const downloadFile = (uuid) => {
    window.open(route('excel-jobs.download', uuid), '_blank')
}

const statusBadge = (status) => ({
    pending:    'badge-pending',
    processing: 'badge-processing',
    completed:  'badge-completed',
    failed:     'badge-failed',
}[status] || 'badge-pending')

onMounted(() => {
    onModelChange()
    loadHistory()
    pollingInterval.value = setInterval(pollPending, 4000)
})

onUnmounted(() => {
    if (pollingInterval.value) clearInterval(pollingInterval.value)
})
</script>

<template>
    <Head title="Export Excel – Reports" />

    <AppLayout>
        <!-- Permission Denied Block -->
        <div v-if="!can.excel_export" class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card border-0 shadow text-center p-5">
                    <div class="mb-3">
                        <span style="font-size: 4rem;">🔒</span>
                    </div>
                    <h4 class="text-danger mb-2">Akses Ditolak</h4>
                    <p class="text-muted mb-3">
                        Anda tidak memiliki izin untuk melakukan Export Excel.
                    </p>
                    <div class="alert alert-warning text-start d-inline-block mb-3">
                        <strong>Permission dibutuhkan:</strong>
                        <code class="ms-2">excel-export</code>
                    </div>
                    <p class="small text-muted mb-4">
                        Hubungi Administrator jika Anda membutuhkan akses ini.
                    </p>
                    <Link :href="route('dashboard')" class="btn btn-primary">
                        <i class="bi bi-house me-2"></i>Kembali ke Dashboard
                    </Link>
                </div>
            </div>
        </div>

        <!-- Normal Export UI -->
        <template v-else>
        <!-- Page Header -->
        <div class="page-header mb-4">
            <div class="header-content">
                <div class="header-icon">
                    <i class="bi bi-file-earmark-arrow-down"></i>
                </div>
                <div>
                    <h2 class="mb-1">Export Excel</h2>
                    <p class="text-muted mb-0">Generate and download Excel reports in the background</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- ── Left: Export Form ── -->
            <div class="col-lg-5">
                <div class="export-card">
                    <div class="card-header-custom">
                        <i class="bi bi-sliders me-2"></i>
                        Export Configuration
                    </div>
                    <div class="card-body-custom">

                        <!-- Model Select -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Data Source</label>
                            <div class="model-grid">
                                <button
                                    v-for="model in ['Category','Project','Task','User']"
                                    :key="model"
                                    @click="selectedModel = model; onModelChange()"
                                    class="model-btn"
                                    :class="{ active: selectedModel === model }"
                                    type="button"
                                >
                                    <i :class="['bi', model === 'Category' ? 'bi-folder' : model === 'Project' ? 'bi-diagram-3' : model === 'Task' ? 'bi-check2-square' : 'bi-people']"></i>
                                    {{ model }}
                                </button>
                            </div>
                        </div>

                        <!-- Column Selection -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-semibold mb-0">Select Columns</label>
                                <div class="btn-group btn-group-sm">
                                    <button @click="selectAll" type="button" class="btn btn-outline-primary btn-xs">All</button>
                                    <button @click="clearAll"  type="button" class="btn btn-outline-secondary btn-xs">None</button>
                                </div>
                            </div>
                            <div class="columns-list">
                                <label
                                    v-for="col in currentColumns"
                                    :key="col.key"
                                    class="column-checkbox-item"
                                    :class="{ checked: selectedColumns.includes(col.key) }"
                                >
                                    <input
                                        type="checkbox"
                                        :value="col.key"
                                        :checked="selectedColumns.includes(col.key)"
                                        @change="toggleColumn(col.key)"
                                        class="form-check-input me-2"
                                    />
                                    {{ col.label }}
                                </label>
                            </div>
                            <small class="text-muted mt-1 d-block">{{ selectedColumns.length }} of {{ currentColumns.length }} columns selected</small>
                        </div>

                        <!-- Export Button -->
                        <button
                            @click="submitExport"
                            :disabled="isExporting || selectedColumns.length === 0"
                            class="btn-export w-100"
                            type="button"
                        >
                            <span v-if="isExporting">
                                <i class="bi bi-arrow-clockwise spin me-2"></i>Queuing...
                            </span>
                            <span v-else>
                                <i class="bi bi-file-earmark-arrow-down me-2"></i>Export to Excel
                            </span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- ── Right: Job History ── -->
            <div class="col-lg-7">
                <div class="export-card">
                    <div class="card-header-custom d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-clock-history me-2"></i>Export History</span>
                        <button @click="loadHistory" class="btn btn-sm btn-outline-secondary refresh-btn" type="button">
                            <i class="bi bi-arrow-clockwise"></i>
                        </button>
                    </div>
                    <div class="card-body-custom">
                        <div v-if="jobHistory.length === 0" class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <p>No export jobs yet. Start an export above!</p>
                        </div>
                        <div v-else class="history-list">
                            <div
                                v-for="job in jobHistory"
                                :key="job.uuid"
                                class="history-item"
                                :class="`status-${job.status}`"
                            >
                                <div class="history-left">
                                    <div class="history-icon">
                                        <i class="bi bi-file-earmark-excel"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ job.model_type }} Export</div>
                                        <div class="history-meta">
                                            <span :class="['status-badge', statusBadge(job.status)]">{{ job.status }}</span>
                                            <span class="text-muted small">{{ job.human_time }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="history-right">
                                    <!-- Pending/Processing: spinner -->
                                    <span v-if="['pending','processing'].includes(job.status)" class="spin-indicator">
                                        <i class="bi bi-hourglass-split"></i>
                                    </span>
                                    <!-- Completed: download button -->
                                    <button
                                        v-else-if="job.can_download"
                                        @click="downloadFile(job.uuid)"
                                        class="btn-download"
                                        type="button"
                                        title="Download"
                                    >
                                        <i class="bi bi-download me-1"></i>Download
                                    </button>
                                    <!-- Failed -->
                                    <span v-else class="text-danger small"><i class="bi bi-exclamation-circle"></i> Failed</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </template><!-- end v-else (has excel_export permission) -->
    </AppLayout>
</template>

<style scoped>
/* ─── Page Header ─── */
.page-header { }
.header-content {
    display: flex;
    align-items: center;
    gap: 16px;
}
.header-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: linear-gradient(135deg, #10b981, #059669);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    flex-shrink: 0;
    box-shadow: 0 4px 14px rgba(16,185,129,0.35);
}

/* ─── Card ─── */
.export-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 16px rgba(0,0,0,0.07);
    border: 1px solid #e8ecf1;
    overflow: hidden;
    height: 100%;
}
.card-header-custom {
    padding: 16px 20px;
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    border-bottom: 1px solid #e8ecf1;
    font-weight: 600;
    color: #374151;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
}
.card-body-custom {
    padding: 20px;
}

/* ─── Model Grid ─── */
.model-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
}
.model-btn {
    padding: 10px;
    border: 2px solid #e5e7eb;
    border-radius: 10px;
    background: white;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.2s;
    color: #6b7280;
}
.model-btn:hover {
    border-color: #10b981;
    background: #f0fdf4;
    color: #059669;
}
.model-btn.active {
    border-color: #10b981;
    background: #10b981;
    color: white;
}

/* ─── Columns ─── */
.columns-list {
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    overflow: hidden;
    max-height: 240px;
    overflow-y: auto;
}
.column-checkbox-item {
    display: flex;
    align-items: center;
    padding: 9px 14px;
    cursor: pointer;
    border-bottom: 1px solid #f3f4f6;
    font-size: 0.9rem;
    transition: background 0.15s;
    color: #374151;
}
.column-checkbox-item:last-child { border-bottom: none; }
.column-checkbox-item:hover { background: #f9fafb; }
.column-checkbox-item.checked { background: #f0fdf4; color: #059669; font-weight: 500; }

/* ─── Export Button ─── */
.btn-export {
    padding: 13px;
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.2s;
    box-shadow: 0 4px 14px rgba(16,185,129,0.3);
}
.btn-export:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(16,185,129,0.4);
}
.btn-export:disabled { opacity: 0.65; cursor: not-allowed; transform: none; }

/* ─── History ─── */
.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #9ca3af;
}
.empty-state i { font-size: 2.5rem; display: block; margin-bottom: 12px; }
.history-list { display: flex; flex-direction: column; gap: 10px; }
.history-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 14px;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    transition: all 0.2s;
}
.history-item.status-pending    { border-left: 4px solid #f59e0b; background: #fffbeb; }
.history-item.status-processing { border-left: 4px solid #3b82f6; background: #eff6ff; }
.history-item.status-completed  { border-left: 4px solid #10b981; background: #f0fdf4; }
.history-item.status-failed     { border-left: 4px solid #ef4444; background: #fef2f2; }

.history-left  { display: flex; align-items: center; gap: 12px; }
.history-icon  { width: 36px; height: 36px; border-radius: 8px; background: #e5e7eb; display: flex; align-items: center; justify-content: center; color: #6b7280; font-size: 1.1rem; }
.history-meta  { display: flex; align-items: center; gap: 8px; margin-top: 3px; }
.history-right { flex-shrink: 0; }

/* Status badges */
.status-badge  { padding: 2px 8px; border-radius: 99px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; }
.badge-pending    { background: #fef3c7; color: #92400e; }
.badge-processing { background: #dbeafe; color: #1e40af; }
.badge-completed  { background: #d1fae5; color: #065f46; }
.badge-failed     { background: #fee2e2; color: #991b1b; }

.btn-download {
    padding: 5px 14px;
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 0.82rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}
.btn-download:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(16,185,129,0.3); }

.spin-indicator { color: #6b7280; font-size: 1.1rem; }
.refresh-btn { padding: 4px 10px; }
.btn-xs { font-size: 0.75rem; padding: 2px 8px; }

@keyframes spin { to { transform: rotate(360deg); } }
.spin { display: inline-block; animation: spin 1s linear infinite; }
</style>
