import { usePage } from '@inertiajs/vue3';

/**
 * Check if the current user has a specific permission
 * @param {string} permission - Permission name to check
 * @returns {boolean}
 */
export function can(permission) {
    const page = usePage();
    const userPermissions = page.props.auth?.permissions || [];
    
    return userPermissions.includes(permission);
}

/**
 * Check if the current user has any of the specified permissions
 * @param {Array<string>} permissions - Array of permission names
 * @returns {boolean}
 */
export function hasAnyPermission(permissions) {
    if (!Array.isArray(permissions)) {
        return false;
    }
    
    return permissions.some(permission => can(permission));
}

/**
 * Check if the current user has all of the specified permissions
 * @param {Array<string>} permissions - Array of permission names
 * @returns {boolean}
 */
export function hasAllPermissions(permissions) {
    if (!Array.isArray(permissions)) {
        return false;
    }
    
    return permissions.every(permission => can(permission));
}

/**
 * Get the user's role
 * @returns {string|null}
 */
export function getUserRole() {
    const page = usePage();
    return page.props.auth?.role || null;
}

/**
 * Check if user is an administrator
 * @returns {boolean}
 */
export function isAdmin() {
    return getUserRole() === 'Administrator';
}

/**
 * Check if user is a manager
 * @returns {boolean}
 */
export function isManager() {
    return getUserRole() === 'Manager';
}

/**
 * Check if user is staff
 * @returns {boolean}
 */
export function isStaff() {
    return getUserRole() === 'Staff';
}

/**
 * Get all user permissions
 * @returns {Array<string>}
 */
export function getAllPermissions() {
    const page = usePage();
    return page.props.auth?.permissions || [];
}

/**
 * Get permission message for display
 * @param {string} permission - Permission name
 * @returns {string}
 */
export function getPermissionMessage(permission) {
    const messages = {
        'category-view': 'melihat kategori',
        'category-create': 'membuat kategori',
        'category-edit': 'mengedit kategori',
        'category-delete': 'menghapus kategori',
        
        'project-view': 'melihat project',
        'project-create': 'membuat project',
        'project-edit': 'mengedit project',
        'project-delete': 'menghapus project',
        
        'task-view': 'melihat task',
        'task-create': 'membuat task',
        'task-edit': 'mengedit task',
        'task-delete': 'menghapus task',
        
        'user-view': 'melihat user',
        'user-create': 'membuat user',
        'user-edit': 'mengedit user',
        'user-delete': 'menghapus user',
        
        'role-view': 'melihat role',
        'role-create': 'membuat role',
        'role-edit': 'mengedit role',
        'role-delete': 'menghapus role',
        
        'excel-export': 'export Excel',
        'excel-import': 'import Excel',
        'audit-view': 'melihat audit trail'
    };
    
    return messages[permission] || permission;
}

export default {
    can,
    hasAnyPermission,
    hasAllPermissions,
    getUserRole,
    isAdmin,
    isManager,
    isStaff,
    getAllPermissions,
    getPermissionMessage
};
