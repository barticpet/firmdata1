/**
 * User Management JavaScript
 * Funcționalități pentru administrarea utilizatorilor
 */

class UserManagement {
    constructor() {
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        this.userToDelete = null;
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.setupBulkActions();
        this.setupModals();
    }

    setupEventListeners() {
        // Role change dropdown handlers
        document.querySelectorAll('select[onchange*="changeUserRole"]').forEach(select => {
            select.addEventListener('change', (e) => {
                const userId = this.extractUserIdFromOnchange(e.target.getAttribute('onchange'));
                this.changeUserRole(userId, e.target.value, e.target);
            });
        });

        // Status toggle button handlers
        document.querySelectorAll('button[onclick*="toggleUserStatus"]').forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const userId = this.extractUserIdFromOnclick(button.getAttribute('onclick'));
                this.toggleUserStatus(userId);
            });
        });

        // Delete button handlers
        document.querySelectorAll('button[onclick*="deleteUser"]').forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const onclickValue = button.getAttribute('onclick');
                const matches = onclickValue.match(/deleteUser\((\d+),\s*'([^']+)'\)/);
                if (matches) {
                    this.deleteUser(parseInt(matches[1]), matches[2]);
                }
            });
        });
    }

    setupBulkActions() {
        const selectAllCheckbox = document.getElementById('select-all');
        const userCheckboxes = document.querySelectorAll('.user-checkbox');
        const bulkActionBtn = document.getElementById('bulk-action-btn');

        if (!selectAllCheckbox || !bulkActionBtn) return;

        // Select All functionality
        selectAllCheckbox.addEventListener('change', () => {
            userCheckboxes.forEach(checkbox => {
                checkbox.checked = selectAllCheckbox.checked;
            });
            this.updateBulkActionButton();
        });

        // Individual checkbox functionality
        userCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                this.updateSelectAllState();
                this.updateBulkActionButton();
            });
        });

        // Bulk action button
        bulkActionBtn.addEventListener('click', () => {
            this.showBulkModal();
        });

        // Bulk action form
        const bulkForm = document.getElementById('bulk-action-form');
        if (bulkForm) {
            bulkForm.addEventListener('submit', (e) => {
                this.handleBulkSubmit(e);
            });
        }

        // Bulk action dropdown
        const bulkActionSelect = document.getElementById('bulk-action');
        if (bulkActionSelect) {
            bulkActionSelect.addEventListener('change', () => {
                this.toggleRoleSelection(bulkActionSelect.value);
            });
        }
    }

    setupModals() {
        // Delete modal buttons
        const confirmDeleteBtn = document.getElementById('confirm-delete');
        const cancelDeleteBtn = document.getElementById('cancel-delete');
        
        if (confirmDeleteBtn) {
            confirmDeleteBtn.addEventListener('click', () => {
                this.confirmDelete();
            });
        }

        if (cancelDeleteBtn) {
            cancelDeleteBtn.addEventListener('click', () => {
                this.hideDeleteModal();
            });
        }

        // Bulk modal buttons
        const cancelBulkBtn = document.getElementById('cancel-bulk');
        if (cancelBulkBtn) {
            cancelBulkBtn.addEventListener('click', () => {
                this.hideBulkModal();
            });
        }

        // Close modals when clicking outside
        window.addEventListener('click', (event) => {
            const deleteModal = document.getElementById('delete-modal');
            const bulkModal = document.getElementById('bulk-modal');
            
            if (event.target === deleteModal) {
                this.hideDeleteModal();
            }
            
            if (event.target === bulkModal) {
                this.hideBulkModal();
            }
        });
    }

    // Helper methods for extracting IDs from onclick attributes
    extractUserIdFromOnchange(onchangeValue) {
        const match = onchangeValue.match(/changeUserRole\((\d+)/);
        return match ? parseInt(match[1]) : null;
    }

    extractUserIdFromOnclick(onclickValue) {
        const match = onclickValue.match(/toggleUserStatus\((\d+)\)/);
        return match ? parseInt(match[1]) : null;
    }

    // API Methods
    async changeUserRole(userId, newRole, selectElement) {
        const originalValue = selectElement.dataset.originalValue || selectElement.value;
        selectElement.dataset.originalValue = originalValue;

        if (!confirm('Ești sigur că vrei să schimbi rolul acestui utilizator?')) {
            selectElement.value = originalValue;
            return;
        }

        selectElement.disabled = true;
        this.showLoading(selectElement);

        try {
            const response = await fetch(`/superadmin/users/${userId}/role`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken
                },
                body: JSON.stringify({ role: newRole })
            });

            const data = await response.json();

            if (response.ok && data.success) {
                this.showNotification(data.success, 'success');
                this.updateUserRoleBadge(userId, data.user);
                selectElement.dataset.originalValue = newRole;
            } else {
                this.showNotification(data.error || 'A apărut o eroare', 'error');
                selectElement.value = originalValue;
            }
        } catch (error) {
            console.error('Error:', error);
            this.showNotification('A apărut o eroare de conectare', 'error');
            selectElement.value = originalValue;
        } finally {
            selectElement.disabled = false;
            this.hideLoading(selectElement);
        }
    }

    async toggleUserStatus(userId) {
        const userRow = document.querySelector(`tr[data-user-id="${userId}"]`);
        if (!userRow) return;

        const toggleButton = userRow.querySelector('button[onclick*="toggleUserStatus"]');
        if (toggleButton) {
            toggleButton.disabled = true;
            this.showLoading(toggleButton);
        }

        try {
            const response = await fetch(`/superadmin/users/${userId}/toggle-status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken
                }
            });

            const data = await response.json();

            if (response.ok && data.success) {
                this.showNotification(data.success, 'success');
                this.updateUserStatus(userId, data.user);
            } else {
                this.showNotification(data.error || 'A apărut o eroare', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            this.showNotification('A apărut o eroare de conectare', 'error');
        } finally {
            if (toggleButton) {
                toggleButton.disabled = false;
                this.hideLoading(toggleButton);
            }
        }
    }

    // UI Update Methods
    updateUserRoleBadge(userId, userData) {
        const userRow = document.querySelector(`tr[data-user-id="${userId}"]`);
        if (!userRow) return;

        const badge = userRow.querySelector('.inline-flex.items-center.px-2\\.5');
        if (badge) {
            badge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border ${userData.role_badge_color}`;
            badge.textContent = userData.role_display;
        }
    }

    updateUserStatus(userId, userData) {
        const userRow = document.querySelector(`tr[data-user-id="${userId}"]`);
        if (!userRow) return;

        const statusElement = userRow.querySelector('.inline-flex.items-center.text-sm');
        const toggleButton = userRow.querySelector('button[onclick*="toggleUserStatus"]');
        
        if (statusElement) {
            statusElement.className = `inline-flex items-center text-sm ${userData.status_color}`;
            statusElement.innerHTML = `
                <svg class="w-2 h-2 mr-1.5" fill="currentColor" viewBox="0 0 8 8">
                    <circle cx="4" cy="4" r="3" />
                </svg>
                ${userData.status_text}
            `;
        }

        if (toggleButton) {
            toggleButton.textContent = userData.is_active ? 'Dezactivează' : 'Activează';
        }
    }

    // Bulk Actions Methods
    updateSelectAllState() {
        const selectAllCheckbox = document.getElementById('select-all');
        const userCheckboxes = document.querySelectorAll('.user-checkbox');
        
        if (!selectAllCheckbox || !userCheckboxes.length) return;

        const checkedCount = document.querySelectorAll('.user-checkbox:checked').length;
        const totalCount = userCheckboxes.length;
        
        selectAllCheckbox.checked = checkedCount === totalCount;
        selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < totalCount;
    }

    updateBulkActionButton() {
        const bulkActionBtn = document.getElementById('bulk-action-btn');
        if (!bulkActionBtn) return;

        const checkedCount = document.querySelectorAll('.user-checkbox:checked').length;
        
        if (checkedCount > 0) {
            bulkActionBtn.classList.remove('hidden');
            bulkActionBtn.textContent = `Acțiuni în masă (${checkedCount})`;
        } else {
            bulkActionBtn.classList.add('hidden');
        }
    }

    showBulkModal() {
        const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
        const selectedCount = checkedBoxes.length;
        
        const selectedCountElement = document.getElementById('selected-count');
        if (selectedCountElement) {
            selectedCountElement.textContent = selectedCount;
        }
        
        const modal = document.getElementById('bulk-modal');
        if (modal) {
            modal.classList.remove('hidden');
        }
    }

    hideBulkModal() {
        const modal = document.getElementById('bulk-modal');
        if (modal) {
            modal.classList.add('hidden');
        }
        
        // Reset form
        const form = document.getElementById('bulk-action-form');
        if (form) {
            form.reset();
            this.toggleRoleSelection('');
        }
    }

    toggleRoleSelection(action) {
        const roleSelection = document.getElementById('role-selection');
        if (!roleSelection) return;

        if (action === 'change_role') {
            roleSelection.classList.remove('hidden');
        } else {
            roleSelection.classList.add('hidden');
        }
    }

    handleBulkSubmit(event) {
        const action = document.getElementById('bulk-action')?.value;
        if (!action) {
            event.preventDefault();
            alert('Te rog selectează o acțiune');
            return;
        }
        
        const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
        const userIds = Array.from(checkedBoxes).map(cb => cb.value);
        
        const userIdsInput = document.getElementById('bulk-user-ids');
        if (userIdsInput) {
            userIdsInput.value = JSON.stringify(userIds);
        }
        
        if (action === 'delete') {
            if (!confirm(`Ești sigur că vrei să ștergi ${userIds.length} utilizatori? Această acțiune nu poate fi anulată.`)) {
                event.preventDefault();
                return;
            }
        }
    }

    // Delete Methods
    deleteUser(userId, userName) {
        this.userToDelete = userId;
        const messageElement = document.getElementById('delete-message');
        if (messageElement) {
            messageElement.textContent = 
                `Ești sigur că vrei să ștergi utilizatorul "${userName}"? Această acțiune nu poate fi anulată și va șterge și toate abonamentele asociate.`;
        }
        this.showDeleteModal();
    }

    showDeleteModal() {
        const modal = document.getElementById('delete-modal');
        if (modal) {
            modal.classList.remove('hidden');
        }
    }

    hideDeleteModal() {
        const modal = document.getElementById('delete-modal');
        if (modal) {
            modal.classList.add('hidden');
        }
        this.userToDelete = null;
    }

    confirmDelete() {
        if (!this.userToDelete) return;

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/superadmin/users/${this.userToDelete}`;
        form.innerHTML = `
            <input type="hidden" name="_token" value="${this.csrfToken}">
            <input type="hidden" name="_method" value="DELETE">
        `;
        document.body.appendChild(form);
        form.submit();
    }

    // Utility Methods
    showLoading(element) {
        element.classList.add('loading');
        if (element.tagName === 'BUTTON') {
            element.dataset.originalText = element.textContent;
            element.textContent = 'Se încarcă...';
        }
    }

    hideLoading(element) {
        element.classList.remove('loading');
        if (element.tagName === 'BUTTON' && element.dataset.originalText) {
            element.textContent = element.dataset.originalText;
            delete element.dataset.originalText;
        }
    }

    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        const bgColor = {
            'success': 'bg-green-500',
            'error': 'bg-red-500',
            'warning': 'bg-yellow-500',
            'info': 'bg-blue-500'
        }[type] || 'bg-blue-500';

        notification.className = `fixed top-4 right-4 z-50 p-4 rounded-md shadow-lg max-w-sm ${bgColor} text-white transform transition-all duration-300 translate-x-full`;
        notification.innerHTML = `
            <div class="flex items-center">
                <span class="flex-1">${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Trigger animation
        setTimeout(() => {
            notification.classList.remove('translate-x-full');
        }, 100);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }
        }, 5000);
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new UserManagement();
});