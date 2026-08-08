// JavaScript pour l'administration VOCA
document.addEventListener('DOMContentLoaded', function() {
    // Sidebar toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    const adminSidebar = document.getElementById('adminSidebar');
    
    if (sidebarToggle && adminSidebar) {
        sidebarToggle.addEventListener('click', function() {
            adminSidebar.classList.toggle('active');
            
            // Animation du bouton
            const spans = sidebarToggle.querySelectorAll('span');
            spans.forEach((span, index) => {
                if (adminSidebar.classList.contains('active')) {
                    if (index === 0) span.style.transform = 'rotate(45deg) translateY(6px)';
                    if (index === 1) span.style.opacity = '0';
                    if (index === 2) span.style.transform = 'rotate(-45deg) translateY(-6px)';
                } else {
                    span.style.transform = '';
                    span.style.opacity = '';
                }
            });
        });
    }
    
    // User dropdown
    const userDropdownToggle = document.getElementById('userDropdownToggle');
    const userDropdownMenu = document.getElementById('userDropdownMenu');
    
    if (userDropdownToggle && userDropdownMenu) {
        userDropdownToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdownMenu.style.display = userDropdownMenu.style.display === 'block' ? 'none' : 'block';
        });
        
        // Fermer le dropdown en cliquant dehors
        document.addEventListener('click', function() {
            userDropdownMenu.style.display = 'none';
        });
        
        userDropdownMenu.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }
    
    // Auto-hide flash messages
    const flashMessages = document.querySelectorAll('.admin-flash-message');
    flashMessages.forEach(message => {
        setTimeout(() => {
            message.style.opacity = '0';
            setTimeout(() => {
                message.remove();
            }, 300);
        }, 5000);
    });
    
    // Confirmation pour les actions destructives
    const deleteButtons = document.querySelectorAll('[data-confirm]');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const message = this.getAttribute('data-confirm');
            if (message && !confirm(message)) {
                e.preventDefault();
            }
        });
    });
    
    // Toggle pour les éléments expandables
    const toggleButtons = document.querySelectorAll('[data-toggle]');
    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const target = document.getElementById(this.getAttribute('data-target'));
            if (target) {
                target.style.display = target.style.display === 'none' ? 'block' : 'none';
                this.textContent = target.style.display === 'none' ? 'Voir plus' : 'Voir moins';
            }
        });
    });
    
    // Auto-resize pour les textareas
    const textareas = document.querySelectorAll('textarea[data-auto-resize]');
    textareas.forEach(textarea => {
        function resizeTextarea() {
            textarea.style.height = 'auto';
            textarea.style.height = textarea.scrollHeight + 'px';
        }
        
        textarea.addEventListener('input', resizeTextarea);
        resizeTextarea(); // Initial resize
    });
    
    // Character counter
    const charCounters = document.querySelectorAll('[data-char-counter]');
    charCounters.forEach(input => {
        const counterId = input.getAttribute('data-char-counter');
        const counter = document.getElementById(counterId);
        const maxLength = input.getAttribute('maxlength');
        
        if (counter && maxLength) {
            function updateCounter() {
                const remaining = maxLength - input.value.length;
                counter.textContent = remaining;
                
                if (remaining < 20) {
                    counter.classList.add('char-counter--warning');
                } else {
                    counter.classList.remove('char-counter--warning');
                }
                
                if (remaining < 0) {
                    counter.classList.add('char-counter--error');
                } else {
                    counter.classList.remove('char-counter--error');
                }
            }
            
            input.addEventListener('input', updateCounter);
            updateCounter(); // Initial update
        }
    });
    
    // Search functionality
    const searchInputs = document.querySelectorAll('[data-search]');
    searchInputs.forEach(input => {
        const targetSelector = input.getAttribute('data-search');
        const targets = document.querySelectorAll(targetSelector);
        
        input.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            
            targets.forEach(target => {
                const text = target.textContent.toLowerCase();
                target.style.display = text.includes(query) ? '' : 'none';
            });
        });
    });
    
    // Filter functionality
    const filterSelects = document.querySelectorAll('[data-filter]');
    filterSelects.forEach(select => {
        const targetSelector = select.getAttribute('data-filter');
        const targets = document.querySelectorAll(targetSelector);
        
        select.addEventListener('change', function() {
            const value = this.value.toLowerCase();
            
            targets.forEach(target => {
                const filterValue = target.getAttribute('data-filter-value') || target.textContent.toLowerCase();
                target.style.display = !value || filterValue.includes(value) ? '' : 'none';
            });
        });
    });
    
    // Sort functionality
    const sortSelects = document.querySelectorAll('[data-sort]');
    sortSelects.forEach(select => {
        const targetSelector = select.getAttribute('data-sort');
        const targets = Array.from(document.querySelectorAll(targetSelector));
        
        select.addEventListener('change', function() {
            const sortBy = this.value;
            const container = targets[0].parentNode;
            
            targets.sort((a, b) => {
                const aText = a.querySelector(sortBy).textContent.trim();
                const bText = b.querySelector(sortBy).textContent.trim();
                
                return aText.localeCompare(bText);
            });
            
            targets.forEach(target => container.appendChild(target));
        });
    });
    
    // Bulk actions
    const checkAll = document.getElementById('checkAll');
    const checkboxes = document.querySelectorAll('[data-bulk-action]');
    
    if (checkAll) {
        checkAll.addEventListener('change', function() {
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActions();
        });
    }
    
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkActions);
    });
    
    function updateBulkActions() {
        const checkedBoxes = document.querySelectorAll('[data-bulk-action]:checked');
        const bulkActions = document.getElementById('bulkActions');
        
        if (bulkActions) {
            bulkActions.style.display = checkedBoxes.length > 0 ? 'block' : 'none';
            
            const countElement = document.getElementById('bulkCount');
            if (countElement) {
                countElement.textContent = checkedBoxes.length;
            }
        }
    }
    
    // Date picker enhancement
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        // Set max date to today
        input.max = new Date().toISOString().split('T')[0];
        
        // Add date formatting
        input.addEventListener('change', function() {
            const date = new Date(this.value);
            const formatted = date.toLocaleDateString('fr-FR', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            
            const displayElement = document.getElementById(this.id + '-display');
            if (displayElement) {
                displayElement.textContent = formatted;
            }
        });
    });
    
    // File upload preview
    const fileInputs = document.querySelectorAll('input[type="file"][data-preview]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            const file = this.files[0];
            const previewId = this.getAttribute('data-preview');
            const preview = document.getElementById(previewId);
            
            if (file && preview) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    });
    
    // Auto-save functionality
    let autoSaveTimer;
    const autoSaveForms = document.querySelectorAll('[data-auto-save]');
    
    autoSaveForms.forEach(form => {
        const inputs = form.querySelectorAll('input, textarea, select');
        let formData = new FormData(form);
        
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                clearTimeout(autoSaveTimer);
                autoSaveTimer = setTimeout(() => {
                    autoSave(form);
                }, 2000);
            });
        });
        
        function autoSave(form) {
            const saveIndicator = document.getElementById('autoSaveIndicator');
            if (saveIndicator) {
                saveIndicator.textContent = 'Enregistrement...';
                saveIndicator.classList.add('auto-save--saving');
            }
            
            // Simulate auto-save (replace with actual AJAX call)
            setTimeout(() => {
                if (saveIndicator) {
                    saveIndicator.textContent = 'Enregistré';
                    saveIndicator.classList.remove('auto-save--saving');
                    saveIndicator.classList.add('auto-save--saved');
                    
                    setTimeout(() => {
                        saveIndicator.textContent = '';
                        saveIndicator.classList.remove('auto-save--saved');
                    }, 2000);
                }
            }, 500);
        }
    });
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl+S to save
        if (e.ctrlKey && e.key === 's') {
            e.preventDefault();
            const submitButton = document.querySelector('form button[type="submit"]');
            if (submitButton) {
                submitButton.click();
            }
        }
        
        // Escape to close modals
        if (e.key === 'Escape') {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                modal.style.display = 'none';
            });
        }
    });
    
    // Loading states
    const submitButtons = document.querySelectorAll('button[type="submit"]');
    submitButtons.forEach(button => {
        const form = button.closest('form');
        
        if (form) {
            form.addEventListener('submit', function() {
                button.disabled = true;
                button.innerHTML = '<span class="spinner"></span> Chargement...';
                
                // Re-enable after 10 seconds (fallback)
                setTimeout(() => {
                    button.disabled = false;
                    button.innerHTML = button.getAttribute('data-original-text') || 'Envoyer';
                }, 10000);
            });
        }
    });
    
    // Tooltips
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip';
            tooltip.textContent = this.getAttribute('data-tooltip');
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
            tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
        });
        
        element.addEventListener('mouseleave', function() {
            const tooltip = document.querySelector('.tooltip');
            if (tooltip) {
                tooltip.remove();
            }
        });
    });
    
    // Copy to clipboard
    const copyButtons = document.querySelectorAll('[data-copy]');
    copyButtons.forEach(button => {
        button.addEventListener('click', function() {
            const text = this.getAttribute('data-copy');
            
            navigator.clipboard.writeText(text).then(() => {
                const originalText = this.textContent;
                this.textContent = 'Copié!';
                this.classList.add('copied');
                
                setTimeout(() => {
                    this.textContent = originalText;
                    this.classList.remove('copied');
                }, 2000);
            });
        });
    });
});

// Styles additionnels pour l'admin
const adminStyles = document.createElement('style');
adminStyles.textContent = `
    .spinner {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-top: 2px solid white;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    .char-counter {
        font-size: 0.875rem;
        color: var(--text-light);
    }
    
    .char-counter--warning {
        color: var(--admin-warning);
    }
    
    .char-counter--error {
        color: var(--admin-danger);
    }
    
    .auto-save--saving {
        color: var(--admin-warning);
    }
    
    .auto-save--saved {
        color: var(--admin-success);
    }
    
    .tooltip {
        position: absolute;
        background: var(--admin-dark);
        color: white;
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 0.875rem;
        z-index: 1003;
        pointer-events: none;
        white-space: nowrap;
    }
    
    .tooltip::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        border: 5px solid transparent;
        border-top-color: var(--admin-dark);
    }
    
    .copied {
        background: var(--admin-success) !important;
        color: white !important;
    }
    
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    @media (max-width: 768px) {
        .admin-sidebar__toggle {
            display: block;
        }
    }
`;

document.head.appendChild(adminStyles);
