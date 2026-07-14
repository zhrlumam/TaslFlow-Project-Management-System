import Swal from 'sweetalert2'

/**
 * Show success toast notification
 */
export const showSuccessToast = (message) => {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    Toast.fire({
        icon: 'success',
        title: message
    })
}

/**
 * Show error toast notification
 */
export const showErrorToast = (message) => {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true,
    })

    Toast.fire({
        icon: 'error',
        title: message
    })
}

/**
 * Show delete confirmation dialog
 */
export const confirmDelete = async (itemName, itemType = 'item') => {
    const result = await Swal.fire({
        title: 'Are you sure?',
        html: `You are about to delete <strong>"${itemName}"</strong>.<br>This action can be undone by restoring from trash.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        focusCancel: true
    })

    return result.isConfirmed
}

/**
 * Show restore confirmation dialog
 */
export const confirmRestore = async (itemName) => {
    const result = await Swal.fire({
        title: 'Restore Item?',
        html: `Do you want to restore <strong>"${itemName}"</strong>?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, restore it!',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    })

    return result.isConfirmed
}

/**
 * Show warning toast notification
 */
export const showWarningToast = (message) => {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true,
    })

    Toast.fire({
        icon: 'warning',
        title: message
    })
}

/**
 * Show info toast notification
 */
export const showInfoToast = (message) => {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
    })

    Toast.fire({
        icon: 'info',
        title: message
    })
}

/**
 * Show permission denied alert (SweetAlert modal)
 */
export const showPermissionDenied = (permissionName = null) => {
    const permMsg = permissionName
        ? `<br><small>Permission dibutuhkan: <code>${permissionName}</code></small>`
        : ''

    Swal.fire({
        icon: 'warning',
        title: '🔒 Akses Ditolak',
        html: `Anda tidak memiliki izin untuk melakukan aksi ini.${permMsg}`,
        confirmButtonText: 'OK',
        confirmButtonColor: '#f59e0b',
        showCancelButton: true,
        cancelButtonText: 'Hubungi Admin',
        cancelButtonColor: '#6c757d',
    }).then((result) => {
        if (result.dismiss === Swal.DismissReason.cancel) {
            window.location.href = 'mailto:admin@taskflow.com?subject=Permission Request'
        }
    })
}

/**
 * Show validation errors
 */
export const showValidationErrors = (errors) => {
    const errorList = Object.values(errors).flat().join('<br>')
    
    Swal.fire({
        icon: 'error',
        title: 'Validation Error',
        html: errorList,
        confirmButtonColor: '#3085d6',
    })
}
