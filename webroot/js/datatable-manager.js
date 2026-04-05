class DataTableManager {
    constructor(tableElement) {
        this.table = tableElement;
        this.model = tableElement.dataset.model;
        this.init();
    }

    init() {
        this.initBulkActions();
        this.initRowActions();
        this.initSorting();
        this.initFilters();
    }

    // ENHANCED Bulk Actions (Week 2)
    initBulkActions() {
        // Select All checkbox
        const selectAll = this.table.querySelector('[data-bulk-action="select-all"]');
        if (selectAll) {
            selectAll.addEventListener('change', (e) => {
                this.table.querySelectorAll('.row-selector').forEach(checkbox => {
                    checkbox.checked = e.target.checked;
                });
                this.toggleBulkPanel();
            });
        }

        // Individual row checkboxes
        this.table.addEventListener('change', (e) => {
            if (e.target.classList.contains('row-selector')) {
                this.toggleBulkPanel();
            }
        });

        // Bulk action buttons
        this.table.closest('.datatable-container')?.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-bulk-action]');
            if (!btn || btn.dataset.bulkAction === 'select-all') return;
            
            const selectedIds = this.getSelectedIds();
            if (selectedIds.length === 0) {
                alert('Please select at least one item');
                return;
            }
            
            this.handleBulkAction(btn.dataset.bulkAction, selectedIds);
        });
    }

    // ENHANCED Row Actions (Week 2)
    initRowActions() {
        this.table.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-row-action]');
            if (!btn) return;

            const action = btn.dataset.rowAction;
            const rowId = btn.closest('tr').dataset.rowId;
            
            if (btn.dataset.confirm && !confirm(btn.dataset.confirm)) {
                return;
            }
            
            this.handleAction(action, rowId);
        });
    }

    // NEW Sorting (Week 2)
    initSorting() {
        this.table.querySelectorAll('th[data-sortable="true"]').forEach(header => {
            header.addEventListener('click', () => {
                const field = header.dataset.field;
                const direction = header.dataset.sortDirection === 'asc' ? 'desc' : 'asc';
                
                // Update UI indicators
                this.table.querySelectorAll('th[data-sortable="true"]').forEach(h => {
                    h.classList.remove('active', 'asc', 'desc');
                    h.removeAttribute('data-sort-direction');
                });
                
                header.classList.add('active', direction);
                header.dataset.sortDirection = direction;
                
                // Trigger event
                this.dispatchEvent('sort', { field, direction });
            });
        });
    }

    // NEW Helper Methods (Week 2)
    getSelectedIds() {
        return Array.from(this.table.querySelectorAll('.row-selector:checked'))
                   .map(el => el.value);
    }

    toggleBulkPanel() {
        const panel = this.table.parentElement.querySelector('.bulk-actions-panel');
        if (panel) {
            panel.style.display = this.getSelectedIds().length ? 'block' : 'none';
        }
    }

    handleBulkAction(action, ids) {
        this.dispatchEvent('bulk-action', { action, ids });
    }

    dispatchEvent(type, detail) {
        this.table.dispatchEvent(new CustomEvent(`datatable:${type}`, {
            detail,
            bubbles: true
        }));
    }

    /* Your existing action handlers remain unchanged */
    handleAction(action, rowId) {
        const actions = {
            edit: () => this.openEditModal(rowId),
            delete: () => this.confirmDelete(rowId),
            annotate: () => this.openAnnotationForm(rowId)
        };
        if (actions[action]) actions[action]();
    }
}

// Auto-initialization with MutationObserver for dynamic tables
const observer = new MutationObserver((mutations) => {
    mutations.forEach((mutation) => {
        mutation.addedNodes.forEach((node) => {
            if (node.nodeType === 1) { // Element node
                node.querySelectorAll('[data-datatable]').forEach(table => {
                    new DataTableManager(table);
                });
            }
        });
    });
});

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-datatable]').forEach(table => {
        new DataTableManager(table);
    });
    observer.observe(document.body, { childList: true, subtree: true });
});