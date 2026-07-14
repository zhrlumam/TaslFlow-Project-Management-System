<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { Head, usePage, router, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { showSuccessToast, showErrorToast } from '@/utils/notifications'

const page = usePage()
const can  = computed(() => page.props.can || {})

// ── State ─────────────────────────────────────────────────
const selectedModel  = ref('Category')
const uploadFile     = ref(null)
const fileInputRef   = ref(null)
const fileName       = ref('')
const isUploading    = ref(false)
const jobHistory     = ref([])
const pollingInterval = ref(null)
const dragOver       = ref(false)

// ── Handle File Drop / Select ─────────────────────────────
const onFileSelect = (e) => {
    const f = e.target.files[0]
    if (f) setFile(f)
}

const onDrop = (e) => {
    dragOver.value = false
    const f = e.dataTransfer.files[0]
    if (f) setFile(f)
}

const setFile = (f) => {
    const allowed = ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                     'application/vnd.ms-excel']
    if (!allowed.includes(f.type) && !f.name.match(/\.(xlsx|xls)$/i)) {
        showErrorToast('Only .xlsx / .xls files are accepted.')
        return
    }
    if (f.size > 10 * 1024 * 1024) {
        showErrorToast('File size must not exceed 10 MB.')
        return
    }
    uploadFile.value = f
    fileName.value   = f.name
}

const clearFile = () => {
    uploadFile.value  = null
    fileName.value    = ''
    if (fileInputRef.value) fileInputRef.value.value = ''
}

// ── Submit Import ─────────────────────────────────────────
const submitImport = () => {
    if (!uploadFile.value) {
        showErrorToast('Please select an Excel file first.')
        return
    }

    const formData = new FormData()
    formData.append('file',       uploadFile.value)
    formData.append('model_type', selectedModel.value)

    isUploading.value = true

    // Use fetch + Inertia-style CSRF for FormData upload
    fetch(route('excel-jobs.import'), {
        method:  'POST',
        headers: {
            'X-CSRF-TOKEN':  document.querySelector('meta[name="csrf-token"]')?.content || '',
            'X-Inertia':     'true',
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: formData,
    })
    .then(async (res) => {
        if (res.ok || res.status === 200 || res.status === 302) {
            showSuccessToast('Import job queued! Check status in history.')
            clearFile()
            loadHistory()
        } else {
            const json = await res.json().catch(() => ({}))
            const msg  = json?.errors?.file?.[0] || json?.message || 'Import failed.'
            showErrorToast(msg)
        }
    })
    .catch(() => showErrorToast('Network error. Please try again.'))
    .finally(() => { isUploading.value = false })
}

// ── Template download ─────────────────────────────────────
const templates = {
    Category: [['Name', 'Description', 'Status'], ['Electronics', 'Electronic items', 'Active']],
    Project:  [['Project Name', 'Category', 'Description', 'Start Date', 'End Date', 'Status'], ['Website Redesign', 'IT', 'Redesign project', '2026-01-01', '2026-06-30', 'Active']],
    Task:     [['Task Title', 'Project', 'Description', 'Deadline', 'Completed'], ['Fix Login Bug', 'Website Redesign', 'Fix auth issue', '2026-02-15', 'Pending']],
}

const downloadTemplate = () => {
    const rows  = templates[selectedModel.value] || []
    const csv   = rows.map(r => r.join(',')).join('\n')
    const blob  = new Blob([csv], { type: 'text/csv' })
    const url   = URL.createObjectURL(blob)
    const a     = document.createElement('a')
    a.href      = url
    a.download  = `${selectedModel.value.toLowerCase()}_template.csv`
    a.click()
    URL.revokeObjectURL(url)
}

// ── Job History ───────────────────────────────────────────
const loadHistory = async () => {
    try {
        const res  = await fetch(route('excel-jobs.list'))
        const data = await res.json()
        jobHistory.value = data.filter(j => j.type === 'import')
    } catch {}
}

const pollPending = async () => {
    const hasPending = jobHistory.value.some(j => ['pending','processing'].includes(j.status))
    if (hasPending) await loadHistory()
}

const parseErrors = (job) => {
    if (!job.error) return null
    try {
        const d = JSON.parse(job.error)
        return d?.errors || null
    } catch {
        return [job.error]
    }
}

const statusBadge = (status) => ({
    pending:    'badge-pending',
    processing: 'badge-processing',
    completed:  'badge-completed',
    failed:     'badge-failed',
}[status] || 'badge-pending')

onMounted(() => {
    loadHistory()
    pollingInterval.value = setInterval(pollPending, 4000)
})
onUnmounted(() => {
    if (pollingInterval.value) clearInterval(pollingInterval.value)
})
</script>

<template>
    <Head title="Import Excel – Reports" />

    <AppLayout>
        <!-- Permission Denied Block -->
        <div v-if="!can.excel_import" class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card border-0 shadow text-center p-5">
                    <div class="mb-3">
                        <span style="font-size: 4rem;">🔒</span>
                    </div>
                    <h4 class="text-danger mb-2">Akses Ditolak</h4>
                    <p class="text-muted mb-3">
                        Anda tidak memiliki izin untuk melakukan Import Excel.
                    </p>
                    <div class="alert alert-warning text-start d-inline-block mb-3">
                        <strong>Permission dibutuhkan:</strong>
                        <code class="ms-2">excel-import</code>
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

        <!-- Normal Import UI -->
        <template v-else>
        <!-- Page Header -->
        <div class="page-header mb-4">
            <div class="header-content">
                <div class="header-icon">
                    <i class="bi bi-file-earmark-arrow-up"></i>
                </div>
                <div>
                    <h2 class="mb-1">Import Excel</h2>
                    <p class="text-muted mb-0">Upload an Excel file to bulk-import data in the background</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- ── Left: Upload Form ── -->
            <div class="col-lg-5">
                <div class="import-card">
                    <div class="card-header-custom">
                        <i class="bi bi-upload me-2"></i>Upload File
                    </div>
                    <div class="card-body-custom">

                        <!-- Model Select -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Target Model</label>
                            <div class="model-grid">
                                <button
                                    v-for="model in ['Category','Project','Task']"
                                    :key="model"
                                    @click="selectedModel = model"
                                    class="model-btn"
                                    :class="{ active: selectedModel === model }"
                                    type="button"
                                >
                                    <i :class="['bi', model === 'Category' ? 'bi-folder' : model === 'Project' ? 'bi-diagram-3' : 'bi-check2-square']"></i>
                                    {{ model }}
                                </button>
                            </div>
                        </div>

                        <!-- Drop Zone -->
                        <div
                            class="drop-zone"
                            :class="{ 'drag-active': dragOver, 'has-file': !!fileName }"
                            @dragover.prevent="dragOver = true"
                            @dragleave.prevent="dragOver = false"
                            @drop.prevent="onDrop"
                            @click="fileInputRef.click()"
                        >
                            <input
                                ref="fileInputRef"
                                type="file"
                                accept=".xlsx,.xls"
                                class="d-none"
                                @change="onFileSelect"
                            />
                            <div v-if="!fileName" class="drop-placeholder">
                                <i class="bi bi-cloud-upload"></i>
                                <p class="mb-1 fw-semibold">Drag & drop here</p>
                                <p class="text-muted small">or click to browse (.xlsx, .xls, max 10 MB)</p>
                            </div>
                            <div v-else class="drop-selected">
                                <i class="bi bi-file-earmark-excel text-success"></i>
                                <p class="mb-0 fw-semibold">{{ fileName }}</p>
                                <button
                                    @click.stop="clearFile"
                                    class="btn-remove-file"
                                    type="button"
                                >
                                    <i class="bi bi-x-circle"></i> Remove
                                </button>
                            </div>
                        </div>

                        <!-- Template Download -->
                        <div class="template-hint mt-3">
                            <i class="bi bi-lightbulb text-warning me-1"></i>
                            Need a template?
                            <button @click="downloadTemplate" type="button" class="btn-link-style">
                                Download {{ selectedModel }} template
                            </button>
                        </div>

                        <!-- Import Button -->
                        <button
                            @click="submitImport"
                            :disabled="isUploading || !uploadFile"
                            class="btn-import w-100 mt-3"
                            type="button"
                        >
                            <span v-if="isUploading">
                                <i class="bi bi-arrow-clockwise spin me-2"></i>Uploading...
                            </span>
                            <span v-else>
                                <i class="bi bi-file-earmark-arrow-up me-2"></i>Import Data
                            </span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- ── Right: Import History ── -->
            <div class="col-lg-7">
                <div class="import-card">
                    <div class="card-header-custom d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-clock-history me-2"></i>Import History</span>
                        <button @click="loadHistory" class="btn btn-sm btn-outline-secondary refresh-btn" type="button">
                            <i class="bi bi-arrow-clockwise"></i>
                        </button>
                    </div>
                    <div class="card-body-custom">
                        <div v-if="jobHistory.length === 0" class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <p>No import jobs yet.</p>
                        </div>
                        <div v-else class="history-list">
                            <div
                                v-for="job in jobHistory"
                                :key="job.uuid"
                                class="history-item"
                                :class="`status-${job.status}`"
                            >
                                <div class="history-header">
                                    <div class="history-left">
                                        <div class="history-icon">
                                            <i class="bi bi-file-earmark-excel"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ job.model_type }} Import</div>
                                            <div class="text-muted small">{{ job.file_name }}</div>
                                            <div class="history-meta">
                                                <span :class="['status-badge', statusBadge(job.status)]">{{ job.status }}</span>
                                                <span class="text-muted small">{{ job.human_time }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="['pending','processing'].includes(job.status)" class="spin-indicator">
                                        <i class="bi bi-hourglass-split"></i>
                                    </div>
                                </div>

                                <!-- Error details -->
                                <div v-if="job.status === 'completed' && parseErrors(job)" class="error-details mt-2">
                                    <div class="text-warning small fw-semibold mb-1">⚠ Some rows had errors:</div>
                                    <div
                                        v-for="(err, idx) in parseErrors(job)"
                                        :key="idx"
                                        class="error-row"
                                    >
                                        <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>{{ err }}
                                    </div>
                                </div>
                                <div v-if="job.status === 'failed' && job.error && !parseErrors(job)" class="error-details mt-2">
                                    <div class="error-row">
                                        <i class="bi bi-x-circle-fill text-danger me-1"></i>{{ job.error }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </template><!-- end v-else (has excel_import permission) -->
    </AppLayout>
</template>

<style scoped>
/* ─── Page Header ─── */
.header-content { display: flex; align-items: center; gap: 16px; }
.header-icon {
    width: 52px; height: 52px;
    border-radius: 14px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem; color: white; flex-shrink: 0;
    box-shadow: 0 4px 14px rgba(59,130,246,0.35);
}

/* ─── Card ─── */
.import-card {
    background: white; border-radius: 16px;
    box-shadow: 0 2px 16px rgba(0,0,0,0.07);
    border: 1px solid #e8ecf1; overflow: hidden; height: 100%;
}
.card-header-custom {
    padding: 16px 20px;
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    border-bottom: 1px solid #e8ecf1;
    font-weight: 600; color: #374151; font-size: 0.95rem;
    display: flex; align-items: center;
}
.card-body-custom { padding: 20px; }

/* ─── Model Grid ─── */
.model-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
.model-btn {
    padding: 10px 8px; border: 2px solid #e5e7eb; border-radius: 10px;
    background: white; cursor: pointer; display: flex; align-items: center;
    gap: 6px; font-size: 0.85rem; font-weight: 500;
    transition: all 0.2s; color: #6b7280; justify-content: center;
}
.model-btn:hover { border-color: #3b82f6; background: #eff6ff; color: #1d4ed8; }
.model-btn.active { border-color: #3b82f6; background: #3b82f6; color: white; }

/* ─── Drop Zone ─── */
.drop-zone {
    border: 2px dashed #d1d5db; border-radius: 12px;
    padding: 32px 20px; text-align: center; cursor: pointer;
    transition: all 0.2s; background: #f9fafb;
}
.drop-zone:hover  { border-color: #3b82f6; background: #eff6ff; }
.drop-zone.drag-active { border-color: #3b82f6; background: #dbeafe; transform: scale(1.01); }
.drop-zone.has-file { border-color: #10b981; background: #f0fdf4; }

.drop-placeholder i { font-size: 2.2rem; color: #9ca3af; display: block; margin-bottom: 10px; }
.drop-selected i     { font-size: 2.2rem; display: block; margin-bottom: 10px; }

.btn-remove-file {
    margin-top: 8px; padding: 4px 12px;
    border: 1px solid #ef4444; background: white; color: #ef4444;
    border-radius: 6px; font-size: 0.82rem; cursor: pointer;
    transition: all 0.15s;
}
.btn-remove-file:hover { background: #ef4444; color: white; }

/* ─── Template Hint ─── */
.template-hint { font-size: 0.85rem; color: #6b7280; }
.btn-link-style { background: none; border: none; color: #3b82f6; cursor: pointer; font-weight: 600; padding: 0; font-size: 0.85rem; text-decoration: underline; }
.btn-link-style:hover { color: #1d4ed8; }

/* ─── Import Button ─── */
.btn-import {
    padding: 13px; background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white; border: none; border-radius: 10px;
    font-weight: 600; font-size: 0.95rem; cursor: pointer;
    transition: all 0.2s; box-shadow: 0 4px 14px rgba(59,130,246,0.3);
}
.btn-import:hover:not(:disabled) { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(59,130,246,0.4); }
.btn-import:disabled { opacity: 0.65; cursor: not-allowed; transform: none; }

/* ─── History ─── */
.empty-state { text-align: center; padding: 40px 20px; color: #9ca3af; }
.empty-state i { font-size: 2.5rem; display: block; margin-bottom: 12px; }
.history-list { display: flex; flex-direction: column; gap: 10px; }
.history-item {
    padding: 14px; border-radius: 10px; border: 1px solid #e5e7eb; transition: all 0.2s;
}
.history-item.status-pending    { border-left: 4px solid #f59e0b; background: #fffbeb; }
.history-item.status-processing { border-left: 4px solid #3b82f6; background: #eff6ff; }
.history-item.status-completed  { border-left: 4px solid #10b981; background: #f0fdf4; }
.history-item.status-failed     { border-left: 4px solid #ef4444; background: #fef2f2; }

.history-header { display: flex; align-items: flex-start; justify-content: space-between; }
.history-left   { display: flex; align-items: flex-start; gap: 12px; }
.history-icon   { width: 36px; height: 36px; border-radius: 8px; background: #e5e7eb; display: flex; align-items: center; justify-content: center; color: #6b7280; font-size: 1.1rem; flex-shrink: 0; }
.history-meta   { display: flex; align-items: center; gap: 8px; margin-top: 4px; }

.status-badge   { padding: 2px 8px; border-radius: 99px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; }
.badge-pending    { background: #fef3c7; color: #92400e; }
.badge-processing { background: #dbeafe; color: #1e40af; }
.badge-completed  { background: #d1fae5; color: #065f46; }
.badge-failed     { background: #fee2e2; color: #991b1b; }

.spin-indicator { color: #6b7280; font-size: 1.1rem; }
.refresh-btn    { padding: 4px 10px; }

/* ─── Error Details ─── */
.error-details {
    border-top: 1px dashed #e5e7eb; padding-top: 10px;
    max-height: 140px; overflow-y: auto;
}
.error-row {
    font-size: 0.82rem; padding: 3px 6px;
    border-radius: 4px; margin-bottom: 2px; color: #374151;
}
.error-row:nth-child(even) { background: rgba(0,0,0,0.025); }

@keyframes spin { to { transform: rotate(360deg); } }
.spin { display: inline-block; animation: spin 1s linear infinite; }
</style>
