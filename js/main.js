// Enhanced Pet Adoption System - Bootstrap 5 + Custom JavaScript

// Global variables
let isLoading = false;
let currentFilter = 'all';
let searchTimeout = null;

// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

// Initialize Application
function initializeApp() {
    initBootstrap();
    initSearch();
    initFilters();
    initForms();
    initAnimations();
    initAccessibility();
    initLazyLoading();
    initFavorites();
    
    console.log('Enhanced Pet Adoption System initialized successfully');
}

// Initialize Bootstrap Components
function initBootstrap() {
    // Initialize Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initialize Bootstrap popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // Enhance navbar collapse behavior
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');
    
    if (navbarToggler && navbarCollapse) {
        navbarToggler.addEventListener('click', function() {
            // Add animation class
            navbarCollapse.classList.add('collapsing');
        });
    }
}

// Search Functions
function initSearch() {
    const searchInput = document.getElementById('searchInput');
    const searchForm = document.querySelector('.search-form');
    
    if (searchInput) {
        // Real-time search with debouncing
        searchInput.addEventListener('input', handleSearchInput);
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                performSearch(searchInput.value);
            }
        });
        
        // Add search enhancement animations
        searchInput.addEventListener('focus', function() {
            this.closest('.input-group').classList.add('shadow-lg');
        });
        
        searchInput.addEventListener('blur', function() {
            this.closest('.input-group').classList.remove('shadow-lg');
        });
    }
    
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const searchValue = searchInput ? searchInput.value : '';
            performSearch(searchValue);
        });
    }
}

function handleSearchInput(e) {
    const searchValue = e.target.value;
    
    // Clear previous timeout
    if (searchTimeout) {
        clearTimeout(searchTimeout);
    }
    
    // Debounce search
    searchTimeout = setTimeout(() => {
        performSearch(searchValue);
    }, 300);
}

function performSearch(searchValue) {
    const petCards = document.querySelectorAll('.pet-card');
    const noResults = document.getElementById('noResults');
    const petsCount = document.getElementById('petsCount');
    let visibleCount = 0;
    
    if (!petCards.length) return;
    
    const searchTerm = searchValue.toLowerCase().trim();
    
    petCards.forEach((card, index) => {
        const petName = card.getAttribute('data-name') || '';
        const petType = card.getAttribute('data-type') || '';
        const locationText = card.querySelector('.text-muted')?.textContent || '';
        const descText = card.querySelector('.card-text')?.textContent || '';
        
        const searchableText = `${petName} ${petType} ${locationText} ${descText}`.toLowerCase();
        const matchesSearch = searchTerm === '' || searchableText.includes(searchTerm);
        const matchesFilter = currentFilter === 'all' || petType === currentFilter;
        
        if (matchesSearch && matchesFilter) {
            card.style.display = 'block';
            // Add staggered animation
            setTimeout(() => {
                card.classList.add('fade-in');
            }, index * 100);
            visibleCount++;
        } else {
            card.style.display = 'none';
            card.classList.remove('fade-in');
        }
    });
    
    // Update pets count with animation
    if (petsCount) {
        petsCount.style.transform = 'scale(0)';
        setTimeout(() => {
            petsCount.textContent = visibleCount;
            petsCount.style.transform = 'scale(1)';
        }, 150);
    }
    
    // Show/hide no results message
    if (noResults) {
        if (visibleCount === 0) {
            noResults.style.display = 'block';
            noResults.classList.add('fade-in');
        } else {
            noResults.style.display = 'none';
            noResults.classList.remove('fade-in');
        }
    }
}

// Global search function for form submission
function searchPets(event) {
    event.preventDefault();
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        performSearch(searchInput.value);
    }
}

// Clear search function
function clearSearch() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.value = '';
        performSearch('');
    }
    
    // Reset filters
    const filterAll = document.getElementById('filter-all');
    if (filterAll) {
        filterAll.checked = true;
        currentFilter = 'all';
    }
}

// Filter Functions
function initFilters() {
    const filterInputs = document.querySelectorAll('input[name="filter"]');
    
    filterInputs.forEach(input => {
        input.addEventListener('change', function() {
            if (this.checked) {
                const filter = this.getAttribute('data-filter');
                setActiveFilter(filter);
                currentFilter = filter;
                
                // Re-run search with current filter
                const searchInput = document.getElementById('searchInput');
                const searchValue = searchInput ? searchInput.value : '';
                performSearch(searchValue);
                
                // Add visual feedback
                this.closest('.btn').classList.add('pulse');
                setTimeout(() => {
                    this.closest('.btn').classList.remove('pulse');
                }, 300);
            }
        });
    });
}

function setActiveFilter(filter) {
    const filterInputs = document.querySelectorAll('input[name="filter"]');
    
    filterInputs.forEach(input => {
        const btn = input.closest('.btn');
        if (input.getAttribute('data-filter') === filter) {
            input.checked = true;
            btn.classList.add('active');
        } else {
            input.checked = false;
            btn.classList.remove('active');
        }
    });
}

// Enhanced Form Functions
function initForms() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        // Add real-time validation
        const inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('blur', validateInput);
            input.addEventListener('input', clearValidationError);
            
            // Add focus enhancements
            input.addEventListener('focus', function() {
                this.closest('.form-group, .mb-3, .col-md-6, .col-12')?.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.closest('.form-group, .mb-3, .col-md-6, .col-12')?.classList.remove('focused');
            });
        });
        
        // Handle form submission with enhanced feedback
        form.addEventListener('submit', handleFormSubmit);
    });
}

function validateInput(e) {
    const input = e.target;
    let isValid = true;
    let message = '';
    
    // Clear previous validation states
    input.classList.remove('is-valid', 'is-invalid');
    
    // Required field validation
    if (input.hasAttribute('required') && !input.value.trim()) {
        isValid = false;
        message = 'This field is required';
    }
    
    // Email validation
    if (input.type === 'email' && input.value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(input.value)) {
            isValid = false;
            message = 'Please enter a valid email address';
        }
    }
    
    // Phone validation
    if (input.type === 'tel' && input.value) {
        const phoneRegex = /^[\+]?[\d\s\-\(\)]+$/;
        if (!phoneRegex.test(input.value) || input.value.replace(/\D/g, '').length < 10) {
            isValid = false;
            message = 'Please enter a valid phone number (at least 10 digits)';
        }
    }
    
    // Update validation state
    updateInputValidation(input, isValid, message);
}

function clearValidationError(e) {
    const input = e.target;
    if (input.classList.contains('is-invalid')) {
        input.classList.remove('is-invalid');
        const feedback = input.nextElementSibling;
        if (feedback && feedback.classList.contains('invalid-feedback')) {
            feedback.textContent = '';
        }
    }
}

function updateInputValidation(input, isValid, message) {
    const feedback = input.nextElementSibling;
    
    if (isValid) {
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
        if (feedback && feedback.classList.contains('invalid-feedback')) {
            feedback.textContent = '';
        }
    } else {
        input.classList.remove('is-valid');
        input.classList.add('is-invalid');
        if (feedback && feedback.classList.contains('invalid-feedback')) {
            feedback.textContent = message;
        }
    }
}

function handleFormSubmit(e) {
    const form = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    
    // Validate all required inputs
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    let allValid = true;
    
    inputs.forEach(input => {
        validateInput({ target: input });
        if (input.classList.contains('is-invalid')) {
            allValid = false;
        }
    });
    
    // Check specific validations (like checkbox agreement)
    const agreeTerms = form.querySelector('#agree-terms');
    if (agreeTerms && !agreeTerms.checked) {
        agreeTerms.classList.add('is-invalid');
        const feedback = agreeTerms.parentNode.querySelector('.invalid-feedback');
        if (feedback) {
            feedback.textContent = 'You must agree to the terms and conditions';
        }
        allValid = false;
    }
    
    if (!allValid) {
        e.preventDefault();
        
        // Focus first invalid input with smooth scroll
        const firstInvalid = form.querySelector('.is-invalid');
        if (firstInvalid) {
            firstInvalid.focus();
            firstInvalid.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'center',
                inline: 'nearest'
            });
        }
        
        // Show toast notification
        showToast('Please correct the errors in the form', 'error');
        return;
    }
    
    // Show loading state
    if (submitBtn) {
        showButtonLoading(submitBtn);
    }
    
    // Show success message (since this is a demo)
    setTimeout(() => {
        if (submitBtn) {
            hideButtonLoading(submitBtn);
        }
        showToast('Form submitted successfully! We\'ll contact you soon.', 'success');
        
        // Reset form after successful submission
        setTimeout(() => {
            form.reset();
            // Clear validation states
            form.querySelectorAll('.is-valid, .is-invalid').forEach(el => {
                el.classList.remove('is-valid', 'is-invalid');
            });
        }, 2000);
    }, 2000);
    
    e.preventDefault(); // Prevent actual form submission for demo
}

function showButtonLoading(button) {
    const spinner = button.querySelector('.spinner-border-sm');
    const text = button.querySelector('span');
    
    button.classList.add('loading');
    button.disabled = true;
    
    if (spinner) spinner.style.display = 'inline-block';
    if (text) text.style.opacity = '0.7';
}

function hideButtonLoading(button) {
    const spinner = button.querySelector('.spinner-border-sm');
    const text = button.querySelector('span');
    
    button.classList.remove('loading');
    button.disabled = false;
    
    if (spinner) spinner.style.display = 'none';
    if (text) text.style.opacity = '1';
}

// Toast Notification System
function showToast(message, type = 'info') {
    // Create toast container if it doesn't exist
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
        toastContainer.style.zIndex = '1100';
        document.body.appendChild(toastContainer);
    }
    
    // Create toast element
    const toastId = 'toast-' + Date.now();
    const toastHTML = `
        <div id="${toastId}" class="toast align-items-center text-bg-${type === 'error' ? 'danger' : type}" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${getToastIcon(type)} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHTML);
    
    // Initialize and show toast
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, {
        autohide: true,
        delay: type === 'error' ? 5000 : 3000
    });
    
    toast.show();
    
    // Remove toast element after it's hidden
    toastElement.addEventListener('hidden.bs.toast', function() {
        this.remove();
    });
}

function getToastIcon(type) {
    switch(type) {
        case 'success': return 'check-circle';
        case 'error': return 'exclamation-circle';
        case 'warning': return 'exclamation-triangle';
        case 'info': return 'info-circle';
        default: return 'info-circle';
    }
}

// Animation Functions
function initAnimations() {
    // Intersection Observer for scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('slide-up');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe cards and sections
    document.querySelectorAll('.card, .alert, .accordion-item').forEach(el => {
        observer.observe(el);
    });
    
    // Counter animation for stats
    animateCounters();
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

function animateCounters() {
    const counters = document.querySelectorAll('[data-count]');
    
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-count'));
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        
        const timer = setInterval(() => {
            current += step;
            counter.textContent = Math.floor(current);
            
            if (current >= target) {
                counter.textContent = target;
                clearInterval(timer);
            }
        }, 16);
    });
}

// Accessibility Functions
function initAccessibility() {
    // Enhance keyboard navigation
    document.addEventListener('keydown', function(e) {
        // ESC key handling
        if (e.key === 'Escape') {
            // Close any open modals or dropdowns
            const openModals = document.querySelectorAll('.modal.show');
            openModals.forEach(modal => {
                const modalInstance = bootstrap.Modal.getInstance(modal);
                if (modalInstance) modalInstance.hide();
            });
            
            const openDropdowns = document.querySelectorAll('.dropdown-menu.show');
            openDropdowns.forEach(dropdown => {
                const dropdownInstance = bootstrap.Dropdown.getInstance(dropdown.previousElementSibling);
                if (dropdownInstance) dropdownInstance.hide();
            });
        }
        
        // Tab navigation enhancement
        if (e.key === 'Tab') {
            document.body.classList.add('user-is-tabbing');
        }
    });
    
    // Remove tab indicators on mouse use
    document.addEventListener('mousedown', function() {
        document.body.classList.remove('user-is-tabbing');
    });
    
    // Announce dynamic content changes to screen readers
    const announcer = document.createElement('div');
    announcer.setAttribute('aria-live', 'polite');
    announcer.setAttribute('aria-atomic', 'true');
    announcer.className = 'sr-only';
    document.body.appendChild(announcer);
    
    window.announceToScreenReader = function(message) {
        announcer.textContent = '';
        setTimeout(() => {
            announcer.textContent = message;
        }, 100);
    };
    
    // Enhanced focus management
    document.querySelectorAll('.btn, .form-control, .form-select, .nav-link').forEach(element => {
        element.addEventListener('focus', function() {
            this.setAttribute('data-focused', 'true');
        });
        
        element.addEventListener('blur', function() {
            this.removeAttribute('data-focused');
        });
    });
}

// Lazy Loading Functions
function initLazyLoading() {
    // Lazy load images
    const images = document.querySelectorAll('img[data-src]');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.getAttribute('data-src');
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        images.forEach(img => imageObserver.observe(img));
    } else {
        // Fallback for older browsers
        images.forEach(img => {
            img.src = img.getAttribute('data-src');
            img.classList.remove('lazy');
        });
    }
}

// Favorite Functions
function initFavorites() {
    const favoriteButtons = document.querySelectorAll('.favorite-btn');
    
    favoriteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            toggleFavorite(this);
        });
    });
}

function toggleFavorite(button) {
    const icon = button.querySelector('i');
    const petName = button.closest('.card')?.querySelector('.card-title')?.textContent || 'this pet';
    
    if (button.classList.contains('active')) {
        button.classList.remove('active');
        if (icon) {
            icon.classList.remove('fas');
            icon.classList.add('far');
        }
        showToast(`Removed ${petName} from favorites`, 'info');
        announceToScreenReader(`${petName} removed from favorites`);
    } else {
        button.classList.add('active');
        if (icon) {
            icon.classList.remove('far');
            icon.classList.add('fas');
        }
        showToast(`Added ${petName} to favorites`, 'success');
        announceToScreenReader(`${petName} added to favorites`);
    }
    
    // Add visual feedback
    button.style.transform = 'scale(0.9)';
    setTimeout(() => {
        button.style.transform = 'scale(1)';
    }, 150);
}

// Utility Functions
function debounce(func, wait, immediate) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            timeout = null;
            if (!immediate) func.apply(this, args);
        };
        const callNow = immediate && !timeout;
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
        if (callNow) func.apply(this, args);
    };
}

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

// Performance monitoring
function measurePerformance() {
    if ('performance' in window) {
        window.addEventListener('load', function() {
            setTimeout(function() {
                const perfData = performance.getEntriesByType('navigation')[0];
                console.log('Page Load Time:', perfData.loadEventEnd - perfData.loadEventStart, 'ms');
            }, 0);
        });
    }
}

// Initialize performance monitoring
measurePerformance();

// Export functions for global use
window.searchPets = searchPets;
window.clearSearch = clearSearch;
window.showToast = showToast;
window.toggleFavorite = toggleFavorite;

// Service Worker registration for PWA capabilities (optional enhancement)
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        // Uncomment if you want to add PWA capabilities
        // navigator.serviceWorker.register('/sw.js')
        //     .then(registration => console.log('SW registered'))
        //     .catch(registrationError => console.log('SW registration failed'));
    });
}
