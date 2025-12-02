document.addEventListener('DOMContentLoaded', function() {
    // Initialize
    initScrollProgress();
    initMobileMenu();
    initHeaderScroll();
    initNewsletterForm();
    initScrollAnimations();
    initSmoothScroll();
});

function initScrollProgress() {
    const scrollProgress = document.getElementById('scrollProgress');
    if (!scrollProgress) return;

    window.addEventListener('scroll', function() {
        const windowHeight = document.documentElement.scrollHeight - window.innerHeight;
        const scrolled = (window.scrollY / windowHeight);
        scrollProgress.style.transform = `scaleX(${scrolled})`;
    });
}

function initMobileMenu() {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    
    if (!mobileMenuBtn || !mobileMenu) return;

    mobileMenuBtn.addEventListener('click', function() {
        mobileMenu.classList.toggle('hidden');
        
        // Toggle icon
        const icon = this.querySelector('[data-lucide]');
        if (icon) {
            const isMenu = icon.getAttribute('data-lucide') === 'menu';
            icon.setAttribute('data-lucide', isMenu ? 'x' : 'menu');
            lucide.createIcons();
        }
    });

    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (!mobileMenuBtn.contains(e.target) && !mobileMenu.contains(e.target)) {
            mobileMenu.classList.add('hidden');
            const icon = mobileMenuBtn.querySelector('[data-lucide]');
            if (icon) {
                icon.setAttribute('data-lucide', 'menu');
                lucide.createIcons();
            }
        }
    });
}

function initHeaderScroll() {
    const header = document.getElementById('mainHeader');
    if (!header) return;

    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            header.classList.add('header-scrolled');
        } else {
            header.classList.remove('header-scrolled');
        }
    });
}

function initNewsletterForm() {
    const form = document.getElementById('newsletterForm');
    const message = document.getElementById('newsletterMessage');
    const emailInput = document.getElementById('newsletterEmail');
    
    if (!form) return;

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (message) {
            message.classList.remove('hidden');
            
            setTimeout(() => {
                message.classList.add('hidden');
                if (emailInput) emailInput.value = '';
            }, 3000);
        }
    });
}

function toggleMobileDropdown() {
    const dropdown = document.getElementById('mobileDropdown');
    const icon = document.getElementById('mobileDropdownIcon');
    
    if (dropdown && icon) {
        dropdown.classList.toggle('hidden');
        icon.style.transform = dropdown.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
    }
}

function initScrollAnimations() {
    const animatedElements = document.querySelectorAll('.fade-in-up, .fade-in-left, .fade-in-right, .scale-in');
    
    if (!animatedElements.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.animation = entry.target.classList.contains('fade-in-up') ? 'fadeInUp 0.6s ease-out forwards' :
                                              entry.target.classList.contains('fade-in-left') ? 'fadeInLeft 0.6s ease-out forwards' :
                                              entry.target.classList.contains('fade-in-right') ? 'fadeInRight 0.6s ease-out forwards' :
                                              entry.target.classList.contains('scale-in') ? 'scaleIn 0.5s ease-out forwards' : '';
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    animatedElements.forEach(el => {
        el.style.opacity = '0';
        observer.observe(el);
    });
}

// ============================================
// Smooth Scroll for Anchor Links
// ============================================
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                const headerOffset = 80;
                const elementPosition = target.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });

                // Close mobile menu if open
                const mobileMenu = document.getElementById('mobileMenu');
                if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                    mobileMenu.classList.add('hidden');
                }
            }
        });
    });
}

// ============================================
// Password Toggle (for login/register pages)
// ============================================
function togglePassword(buttonElement) {
    const input = buttonElement.previousElementSibling;
    const icon = buttonElement.querySelector('[data-lucide]');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.setAttribute('data-lucide', 'eye-off');
    } else {
        input.type = 'password';
        icon.setAttribute('data-lucide', 'eye');
    }
    
    lucide.createIcons();
}

// ============================================
// Modal Functions
// ============================================
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
}

// ============================================
// Form Validation
// ============================================
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    const re = /^[0-9]{10,13}$/;
    return re.test(phone);
}

function showError(inputElement, message) {
    const errorElement = inputElement.nextElementSibling;
    if (errorElement && errorElement.classList.contains('error-message')) {
        errorElement.textContent = message;
        errorElement.classList.remove('hidden');
    } else {
        const error = document.createElement('p');
        error.className = 'error-message text-red-500 text-sm mt-1';
        error.textContent = message;
        inputElement.parentNode.insertBefore(error, inputElement.nextSibling);
    }
    inputElement.classList.add('border-red-500');
}

function clearError(inputElement) {
    const errorElement = inputElement.nextElementSibling;
    if (errorElement && errorElement.classList.contains('error-message')) {
        errorElement.classList.add('hidden');
    }
    inputElement.classList.remove('border-red-500');
}

// ============================================
// Search Filter (for doctors page)
// ============================================
function filterDoctors() {
    const searchInput = document.getElementById('searchDoctors');
    const specialtyFilter = document.getElementById('specialtyFilter');
    const doctorCards = document.querySelectorAll('.doctor-card');

    if (!searchInput || !doctorCards.length) return;

    const searchTerm = searchInput.value.toLowerCase();
    const selectedSpecialty = specialtyFilter ? specialtyFilter.value : '';

    doctorCards.forEach(card => {
        const name = card.dataset.name?.toLowerCase() || '';
        const specialty = card.dataset.specialty || '';
        
        const matchesSearch = name.includes(searchTerm) || specialty.toLowerCase().includes(searchTerm);
        const matchesSpecialty = !selectedSpecialty || selectedSpecialty === 'all' || specialty === selectedSpecialty;

        if (matchesSearch && matchesSpecialty) {
            card.style.display = 'block';
            card.classList.add('fade-in');
        } else {
            card.style.display = 'none';
        }
    });
}

// ============================================
// Tab Navigation (for profile page)
// ============================================
function switchTab(tabId) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });

    // Remove active class from all tabs
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('bg-[#00c652]', 'text-white');
        button.classList.add('hover:bg-gray-100', 'text-gray-700');
    });

    // Show selected tab content
    const selectedContent = document.getElementById(tabId);
    if (selectedContent) {
        selectedContent.classList.remove('hidden');
    }

    // Add active class to clicked tab
    const clickedButton = document.querySelector(`[onclick="switchTab('${tabId}')"]`);
    if (clickedButton) {
        clickedButton.classList.add('bg-[#00c652]', 'text-white');
        clickedButton.classList.remove('hover:bg-gray-100', 'text-gray-700');
    }
}

function showLoading() {
    const loader = document.createElement('div');
    loader.id = 'loadingSpinner';
    loader.className = 'fixed inset-0 bg-black/50 flex items-center justify-center z-50';
    loader.innerHTML = '<div class="spinner"></div>';
    document.body.appendChild(loader);
}

function hideLoading() {
    const loader = document.getElementById('loadingSpinner');
    if (loader) {
        loader.remove();
    }
}


function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `fixed top-24 right-4 px-6 py-4 rounded-lg shadow-xl z-50 fade-in ${
        type === 'success' ? 'bg-green-500' : 
        type === 'error' ? 'bg-red-500' : 
        type === 'warning' ? 'bg-yellow-500' : 
        'bg-blue-500'
    } text-white`;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// ============================================
// Confirm Modal
// ============================================
function showConfirmModal(title, message, onConfirm) {
    const modal = document.createElement('div');
    modal.id = 'customConfirmModal';
    modal.className = 'fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4';
    modal.innerHTML = `
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8" onclick="event.stopPropagation()">
            <div class="text-center mb-6">
                <i data-lucide="alert-triangle" class="w-16 h-16 text-red-600 mx-auto mb-4"></i>
                <h2 class="text-2xl text-black mb-2">${title}</h2>
                <p class="text-gray-600">${message}</p>
            </div>
            <div class="flex gap-3">
                <button onclick="closeConfirmModal()" class="flex-1 py-3 border-2 border-gray-300 rounded-lg hover:bg-gray-50 transition-colors cursor-pointer">
                    Batal
                </button>
                <button onclick="confirmAction()" class="flex-1 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors cursor-pointer">
                    Ya, Hapus
                </button>
            </div>
        </div>
    `;
    document.body.appendChild(modal);
    if (typeof lucide !== 'undefined') lucide.createIcons();
    
    window.confirmAction = () => {
        closeConfirmModal();
        onConfirm();
    };
    
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeConfirmModal();
    });
}

function closeConfirmModal() {
    const modal = document.getElementById('customConfirmModal');
    if (modal) modal.remove();
}


function animateCounter(element, target, duration = 2000) {
    const start = 0;
    const increment = target / (duration / 16);
    let current = start;

    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = target;
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(current);
        }
    }, 16);
}


function initLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });

    images.forEach(img => imageObserver.observe(img));
}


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

window.togglePassword = togglePassword;
window.openModal = openModal;
window.closeModal = closeModal;
window.filterDoctors = filterDoctors;
window.switchTab = switchTab;
window.showToast = showToast;
window.showLoading = showLoading;
window.hideLoading = hideLoading;
window.showConfirmModal = showConfirmModal;
window.closeConfirmModal = closeConfirmModal;
window.toggleMobileDropdown = toggleMobileDropdown;
