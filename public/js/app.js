/**
 * Clinic Booking System - Main JavaScript
 * ============================================
 */

// Global Variables
let currentUser = null;
let refreshInterval = null;

// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

/**
 * Initialize the application
 */
function initializeApp() {
    // Initialize tooltips
    initializeTooltips();
    
    // Initialize clocks
    initializeClocks();
    
    // Initialize real-time updates
    initializeRealTimeUpdates();
    
    // Initialize form validations
    initializeFormValidations();
    
    // Initialize modals
    initializeModals();
    
    // Initialize AJAX setup
    initializeAjax();
    
    console.log('Clinic Booking System initialized');
}

/**
 * Initialize Bootstrap tooltips
 */
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

/**
 * Initialize clock displays
 */
function initializeClocks() {
    updateClocks();
    setInterval(updateClocks, 1000);
}

/**
 * Update all clock displays
 */
function updateClocks() {
    const now = new Date();
    
    // Update main clock
    const mainClock = document.getElementById('currentTime');
    if (mainClock) {
        mainClock.textContent = now.toLocaleTimeString('ar-SA', { 
            hour: '2-digit', 
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });
    }
    
    // Update admin clock
    const adminClock = document.getElementById('adminClock');
    if (adminClock) {
        adminClock.textContent = now.toLocaleTimeString('en-US', { 
            hour: '2-digit', 
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });
    }
}

/**
 * Initialize real-time updates
 */
function initializeRealTimeUpdates() {
    // Auto-refresh queue and appointments every 30 seconds
    if (shouldAutoRefresh()) {
        refreshInterval = setInterval(() => {
            refreshCurrentPage();
        }, 30000);
    }
    
    // Initialize WebSocket connections if available
    initializeWebSocket();
}

/**
 * Check if current page should auto-refresh
 */
function shouldAutoRefresh() {
    const path = window.location.pathname;
    return path.includes('dashboard') || path.includes('queue');
}

/**
 * Refresh current page data
 */
function refreshCurrentPage() {
    // Show loading indicator
    showLoading();
    
    // Fetch current page data
    fetch(window.location.href, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.text())
    .then(html => {
        // Update only the dynamic parts
        updateDynamicContent(html);
        hideLoading();
    })
    .catch(error => {
        console.error('Error refreshing page:', error);
        hideLoading();
    });
}

/**
 * Update dynamic content without full page reload
 */
function updateDynamicContent(html) {
    const parser = new DOMParser();
    const doc = parser.parseFromString(html, 'text/html');
    
    // Update queue tables
    const queueTables = doc.querySelectorAll('.queue-list, .appointment-list');
    queueTables.forEach((newTable, index) => {
        const oldTable = document.querySelectorAll('.queue-list, .appointment-list')[index];
        if (oldTable) {
            oldTable.innerHTML = newTable.innerHTML;
        }
    });
    
    // Update statistics
    const stats = doc.querySelectorAll('.stat-number');
    stats.forEach((newStat, index) => {
        const oldStat = document.querySelectorAll('.stat-number')[index];
        if (oldStat && oldStat.textContent !== newStat.textContent) {
            oldStat.textContent = newStat.textContent;
            oldStat.classList.add('bounce');
            setTimeout(() => oldStat.classList.remove('bounce'), 2000);
        }
    });
}

/**
 * Initialize WebSocket for real-time updates
 */
function initializeWebSocket() {
    // WebSocket implementation would go here
    // For now, we'll use polling
    console.log('WebSocket not implemented, using polling instead');
}

/**
 * Initialize form validations
 */
function initializeFormValidations() {
    // Add custom validation rules
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', handleFormSubmit);
    });
    
    // Phone number validation
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    phoneInputs.forEach(input => {
        input.addEventListener('input', validatePhoneNumber);
    });
    
    // Date validation
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        input.addEventListener('change', validateDate);
    });
}

/**
 * Handle form submission
 */
function handleFormSubmit(event) {
    const form = event.target;
    
    // Add loading state
    const submitButton = form.querySelector('button[type="submit"]');
    if (submitButton) {
        submitButton.disabled = true;
        submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';
    }
    
    // Form will be submitted normally or via AJAX
    setTimeout(() => {
        if (submitButton) {
            submitButton.disabled = false;
            submitButton.innerHTML = submitButton.getAttribute('data-original-text') || 'Submit';
        }
    }, 5000);
}

/**
 * Validate phone number
 */
function validatePhoneNumber(event) {
    const input = event.target;
    const value = input.value.replace(/\s/g, '');
    
    // Support both Saudi and Sudanese phone numbers
    const saudiRegex = /^(\+966|0)?5[0-9]{8}$/;
    const sudanRegex = /^(\+249|0)?(9[01]|1[0-9])[0-9]{7}$/;
    
    if (value && !saudiRegex.test(value) && !sudanRegex.test(value)) {
        input.setCustomValidity('Please enter a valid Saudi or Sudanese phone number');
    } else {
        input.setCustomValidity('');
    }
}

/**
 * Validate date
 */
function validateDate(event) {
    const input = event.target;
    const selectedDate = new Date(input.value);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    if (selectedDate < today) {
        input.setCustomValidity('Date cannot be in the past');
    } else {
        input.setCustomValidity('');
    }
}

/**
 * Initialize modals
 */
function initializeModals() {
    // Handle modal shown events
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        modal.addEventListener('shown.bs.modal', handleModalShown);
        modal.addEventListener('hidden.bs.modal', handleModalHidden);
    });
}

/**
 * Handle modal shown event
 */
function handleModalShown(event) {
    const modal = event.target;
    
    // Focus first input
    const firstInput = modal.querySelector('input:not([type="hidden"]), select, textarea');
    if (firstInput) {
        firstInput.focus();
    }
    
    // Load dynamic content if needed
    if (modal.id === 'checkInModal') {
        loadDoctorsForCheckIn();
    }
}

/**
 * Handle modal hidden event
 */
function handleModalHidden(event) {
    const modal = event.target;
    
    // Reset form
    const form = modal.querySelector('form');
    if (form) {
        form.reset();
        form.classList.remove('was-validated');
    }
}

/**
 * Load doctors for check-in modal
 */
function loadDoctorsForCheckIn() {
    const doctorSelect = document.getElementById('doctor_select');
    if (!doctorSelect) return;
    
    fetch('/api/doctors')
        .then(response => response.json())
        .then(data => {
            doctorSelect.innerHTML = '<option value="">Choose a doctor...</option>';
            
            if (data.status === 'success') {
                data.data.forEach(doctor => {
                    doctorSelect.innerHTML += `<option value="${doctor.id}">Dr. ${doctor.user.name} - ${doctor.specialty.name}</option>`;
                });
            }
        })
        .catch(error => {
            console.error('Error loading doctors:', error);
            doctorSelect.innerHTML = '<option value="">Error loading doctors</option>';
        });
}

/**
 * Initialize AJAX setup
 */
function initializeAjax() {
    // Setup CSRF token
    const token = document.querySelector('meta[name="csrf-token"]');
    if (token) {
        window.csrfToken = token.getAttribute('content');
    }
    
    // Setup global AJAX error handler
    window.addEventListener('unhandledrejection', function(event) {
        console.error('Unhandled promise rejection:', event.reason);
        showNotification('An error occurred. Please try again.', 'error');
    });
}

/**
 * Show loading indicator
 */
function showLoading() {
    const loader = document.createElement('div');
    loader.id = 'global-loader';
    loader.className = 'position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center';
    loader.style.backgroundColor = 'rgba(0,0,0,0.5)';
    loader.style.zIndex = '9999';
    loader.innerHTML = '<div class="spinner"></div>';
    document.body.appendChild(loader);
}

/**
 * Hide loading indicator
 */
function hideLoading() {
    const loader = document.getElementById('global-loader');
    if (loader) {
        loader.remove();
    }
}

/**
 * Show notification
 */
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 end-0 m-3`;
    notification.style.zIndex = '9999';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

/**
 * Format time
 */
function formatTime(timeString) {
    const date = new Date(`2000-01-01T${timeString}`);
    return date.toLocaleTimeString('en-US', { 
        hour: '2-digit', 
        minute: '2-digit',
        hour12: false 
    });
}

/**
 * Format date
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

/**
 * Get relative time
 */
function getRelativeTime(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diffMs = now - date;
    const diffMins = Math.floor(diffMs / 60000);
    const diffHours = Math.floor(diffMs / 3600000);
    const diffDays = Math.floor(diffMs / 86400000);
    
    if (diffMins < 1) return 'Just now';
    if (diffMins < 60) return `${diffMins} minute${diffMins > 1 ? 's' : ''} ago`;
    if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
    if (diffDays < 7) return `${diffDays} day${diffDays > 1 ? 's' : ''} ago`;
    
    return formatDate(dateString);
}

/**
 * Debounce function
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Throttle function
 */
function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

/**
 * Copy to clipboard
 */
function copyToClipboard(text) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(() => {
            showNotification('Copied to clipboard!', 'success');
        }).catch(err => {
            console.error('Failed to copy: ', err);
        });
    } else {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        showNotification('Copied to clipboard!', 'success');
    }
}

/**
 * Print element
 */
function printElement(elementId) {
    const element = document.getElementById(elementId);
    if (!element) return;
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Print</title>
            <link href="${window.location.origin}/css/app.css" rel="stylesheet">
            <style>
                body { font-family: 'Tajawal', sans-serif; }
                .no-print { display: none !important; }
            </style>
        </head>
        <body>
            ${element.innerHTML}
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}

/**
 * Export data to CSV
 */
function exportToCSV(data, filename) {
    const csv = convertToCSV(data);
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

/**
 * Convert data to CSV format
 */
function convertToCSV(data) {
    if (!data || data.length === 0) return '';
    
    const headers = Object.keys(data[0]);
    const csvHeaders = headers.join(',');
    
    const csvRows = data.map(row => {
        return headers.map(header => {
            const value = row[header];
            return typeof value === 'string' && value.includes(',') 
                ? `"${value}"` 
                : value;
        }).join(',');
    });
    
    return csvHeaders + '\n' + csvRows.join('\n');
}

/**
 * Clean up on page unload
 */
window.addEventListener('beforeunload', function() {
    if (refreshInterval) {
        clearInterval(refreshInterval);
    }
});

// Global functions for easy access
window.showNotification = showNotification;
window.showLoading = showLoading;
window.hideLoading = hideLoading;
window.copyToClipboard = copyToClipboard;
window.printElement = printElement;
window.exportToCSV = exportToCSV;
window.formatTime = formatTime;
window.formatDate = formatDate;
window.getRelativeTime = getRelativeTime;
