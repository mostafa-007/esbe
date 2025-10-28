/**
 * Elite Business School Theme - Main JavaScript
 * 
 * @package Elite_Business_School
 * @version 1.0.0
 */

(function($) {
    'use strict';

    // Mobile Menu Toggle
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mainNavigation = document.getElementById('mainNavigation');
    
    if (mobileMenuToggle && mainNavigation) {
        mobileMenuToggle.addEventListener('click', function() {
            mainNavigation.classList.toggle('active');
            this.classList.toggle('active');
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!mainNavigation.contains(event.target) && !mobileMenuToggle.contains(event.target)) {
                mainNavigation.classList.remove('active');
                mobileMenuToggle.classList.remove('active');
            }
        });

        // Close menu when clicking on a link
        const navLinks = mainNavigation.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                mainNavigation.classList.remove('active');
                mobileMenuToggle.classList.remove('active');
            });
        });
    }

    // Sticky Header on Scroll
    const siteHeader = document.querySelector('.site-header');
    let lastScroll = 0;

    window.addEventListener('scroll', function() {
        const currentScroll = window.pageYOffset;
        
        if (currentScroll > 100) {
            siteHeader.style.boxShadow = '0 4px 16px rgba(0, 0, 0, 0.12)';
        } else {
            siteHeader.style.boxShadow = '0 2px 8px rgba(0, 0, 0, 0.08)';
        }
        
        lastScroll = currentScroll;
    });

    // Smooth Scrolling for Anchor Links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            
            // Skip if href is just "#"
            if (href === '#') return;
            
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Brochure Download Modal
    function createBrochureModal() {
        const modalHTML = `
            <div class="modal-overlay" id="brochureModal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 id="brochureModalTitle">Download Program Brochure</h3>
                        <button type="button" class="modal-close" id="closeBrochureModal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <form id="brochureForm">
                            <div class="form-group">
                                <label class="form-label" for="brochure_name">Full Name *</label>
                                <input type="text" id="brochure_name" name="name" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="brochure_email">Email Address *</label>
                                <input type="email" id="brochure_email" name="email" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="brochure_role">Current Role</label>
                                <input type="text" id="brochure_role" name="role" class="form-control" placeholder="e.g., Senior Manager">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="brochure_company">Company/Organization</label>
                                <input type="text" id="brochure_company" name="company" class="form-control">
                            </div>
                            
                            <div class="checkbox-group">
                                <input type="checkbox" id="brochure_consent" name="consent" required>
                                <label for="brochure_consent">
                                    I agree to receive communications about this program and other offerings. *
                                </label>
                            </div>
                            
                            <input type="hidden" id="brochure_program_id" name="program_id">
                            
                            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem;">
                                Download Brochure
                            </button>
                        </form>
                        
                        <div id="brochureFormMessage" style="display: none; margin-top: 1rem;"></div>
                    </div>
                </div>
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', modalHTML);
    }

    // Create modal on page load
    createBrochureModal();

    const brochureModal = document.getElementById('brochureModal');
    const brochureForm = document.getElementById('brochureForm');
    const brochureFormMessage = document.getElementById('brochureFormMessage');
    const closeBrochureModal = document.getElementById('closeBrochureModal');

    // Handle Download Brochure Button Clicks
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('download-brochure')) {
            e.preventDefault();
            
            const programId = e.target.getAttribute('data-program-id');
            const programTitle = e.target.getAttribute('data-program-title');
            
            document.getElementById('brochure_program_id').value = programId;
            document.getElementById('brochureModalTitle').textContent = `Download ${programTitle} Brochure`;
            
            brochureModal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    });

    // Close Modal
    if (closeBrochureModal) {
        closeBrochureModal.addEventListener('click', function() {
            brochureModal.classList.remove('active');
            document.body.style.overflow = '';
            brochureForm.reset();
            brochureFormMessage.style.display = 'none';
        });
    }

    // Close modal when clicking outside
    if (brochureModal) {
        brochureModal.addEventListener('click', function(e) {
            if (e.target === brochureModal) {
                brochureModal.classList.remove('active');
                document.body.style.overflow = '';
                brochureForm.reset();
                brochureFormMessage.style.display = 'none';
            }
        });
    }

    // Handle Form Submission
    if (brochureForm) {
        brochureForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(brochureForm);
            formData.append('action', 'ebs_brochure_request');
            formData.append('nonce', ebsAjax.nonce);
            
            // Disable submit button
            const submitBtn = brochureForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Processing...';
            
            // Send AJAX request
            fetch(ebsAjax.ajaxurl, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    brochureFormMessage.className = 'form-success';
                    brochureFormMessage.textContent = data.data.message;
                    brochureFormMessage.style.display = 'block';
                    
                    // Trigger download
                    if (data.data.download_url) {
                        setTimeout(() => {
                            window.open(data.data.download_url, '_blank');
                        }, 500);
                    }
                    
                    // Reset and close after 3 seconds
                    setTimeout(() => {
                        brochureModal.classList.remove('active');
                        document.body.style.overflow = '';
                        brochureForm.reset();
                        brochureFormMessage.style.display = 'none';
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalText;
                    }, 3000);
                } else {
                    brochureFormMessage.className = 'form-error';
                    brochureFormMessage.textContent = data.data.message || 'An error occurred. Please try again.';
                    brochureFormMessage.style.display = 'block';
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                brochureFormMessage.className = 'form-error';
                brochureFormMessage.textContent = 'An error occurred. Please try again.';
                brochureFormMessage.style.display = 'block';
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            });
        });
    }

    // Lazy Loading for Images
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.classList.add('loaded');
                        observer.unobserve(img);
                    }
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // Fade-in Animation on Scroll
    const fadeElements = document.querySelectorAll('.fade-in');
    
    if (fadeElements.length > 0 && 'IntersectionObserver' in window) {
        const fadeObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, {
            threshold: 0.1
        });

        fadeElements.forEach(element => {
            element.style.opacity = '0';
            element.style.transform = 'translateY(20px)';
            element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            fadeObserver.observe(element);
        });
    }

    // Form Validation Enhancement
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#dc3545';
                } else {
                    field.style.borderColor = '#e0e0e0';
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });

        // Remove error styling on input
        const inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                this.style.borderColor = '#e0e0e0';
            });
        });
    });

    // FAQ Accordion (if present)
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        if (question) {
            question.addEventListener('click', function() {
                const isActive = item.classList.contains('active');
                
                // Close all other items
                faqItems.forEach(otherItem => {
                    otherItem.classList.remove('active');
                });
                
                // Toggle current item
                if (!isActive) {
                    item.classList.add('active');
                }
            });
        }
    });

    // Back to Top Button
    const backToTopBtn = document.createElement('button');
    backToTopBtn.innerHTML = '↑';
    backToTopBtn.className = 'back-to-top';
    backToTopBtn.setAttribute('aria-label', 'Back to top');
    document.body.appendChild(backToTopBtn);

    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopBtn.classList.add('visible');
        } else {
            backToTopBtn.classList.remove('visible');
        }
    });

    backToTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    // Print styles for back to top button
    const backToTopStyles = `
        .back-to-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 50px;
            height: 50px;
            background-color: var(--color-navy);
            color: var(--color-white);
            border: none;
            border-radius: 50%;
            font-size: 1.5rem;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 999;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        }
        
        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
        }
        
        .back-to-top:hover {
            background-color: var(--color-evergreen);
            transform: translateY(-3px);
        }
    `;

    const styleSheet = document.createElement('style');
    styleSheet.textContent = backToTopStyles;
    document.head.appendChild(styleSheet);

    console.log('Elite Business School Theme initialized successfully.');

})(jQuery);
