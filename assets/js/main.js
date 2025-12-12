/**
 * TopCorner Cuts - Main JavaScript
 * Lightweight vanilla JS for interactions
 */

(function() {
    'use strict';

    // DOM Ready
    document.addEventListener('DOMContentLoaded', init);

    function init() {
        initMobileMenu();
        initStickyHeader();
        initBackToTop();
        initFaqAccordion();
        initVideoPlayer();
        initPortfolioFilter();
        initScrollReveal();
        initSmoothScroll();
        initFormValidation();
    }

    /**
     * Mobile Menu Toggle
     */
    function initMobileMenu() {
        const menuToggle = document.getElementById('mobile-menu-toggle');
        const mobileNav = document.getElementById('mobile-nav-overlay');
        const body = document.body;

        if (!menuToggle || !mobileNav) return;

        menuToggle.addEventListener('click', function() {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';

            this.setAttribute('aria-expanded', !isExpanded);
            mobileNav.classList.toggle('active');
            body.style.overflow = isExpanded ? '' : 'hidden';
        });

        // Close menu on link click
        mobileNav.querySelectorAll('a').forEach(function(link) {
            link.addEventListener('click', function() {
                menuToggle.setAttribute('aria-expanded', 'false');
                mobileNav.classList.remove('active');
                body.style.overflow = '';
            });
        });

        // Close menu on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && mobileNav.classList.contains('active')) {
                menuToggle.setAttribute('aria-expanded', 'false');
                mobileNav.classList.remove('active');
                body.style.overflow = '';
            }
        });
    }

    /**
     * Sticky Header on Scroll
     */
    function initStickyHeader() {
        const header = document.getElementById('site-header');
        if (!header) return;

        let lastScroll = 0;
        const scrollThreshold = 100;

        function handleScroll() {
            const currentScroll = window.pageYOffset;

            // Add scrolled class when scrolled past threshold
            if (currentScroll > scrollThreshold) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }

            lastScroll = currentScroll;
        }

        // Throttle scroll event
        let ticking = false;
        window.addEventListener('scroll', function() {
            if (!ticking) {
                window.requestAnimationFrame(function() {
                    handleScroll();
                    ticking = false;
                });
                ticking = true;
            }
        });
    }

    /**
     * Back to Top Button
     */
    function initBackToTop() {
        const backToTop = document.getElementById('back-to-top');
        if (!backToTop) return;

        function toggleButton() {
            if (window.pageYOffset > 500) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        }

        // Throttle scroll event
        let ticking = false;
        window.addEventListener('scroll', function() {
            if (!ticking) {
                window.requestAnimationFrame(function() {
                    toggleButton();
                    ticking = false;
                });
                ticking = true;
            }
        });

        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    /**
     * FAQ Accordion
     */
    function initFaqAccordion() {
        const faqItems = document.querySelectorAll('.faq-item');
        if (!faqItems.length) return;

        faqItems.forEach(function(item) {
            const question = item.querySelector('.faq-question');
            const answer = item.querySelector('.faq-answer');

            if (!question || !answer) return;

            question.addEventListener('click', function() {
                const isActive = item.classList.contains('active');

                // Close all other items
                faqItems.forEach(function(otherItem) {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                    }
                });

                // Toggle current item
                item.classList.toggle('active');

                // Update aria attributes
                question.setAttribute('aria-expanded', !isActive);
            });
        });
    }

    /**
     * Video Player (YouTube Lazy Load)
     */
    function initVideoPlayer() {
        const videoThumbnails = document.querySelectorAll('.video-thumbnail[data-video-id]');
        const videoOverlay = document.getElementById('video-overlay');
        const videoContainer = document.getElementById('video-container');
        const videoClose = document.getElementById('video-close');

        if (!videoThumbnails.length) return;

        videoThumbnails.forEach(function(thumbnail) {
            thumbnail.addEventListener('click', function() {
                const videoId = this.dataset.videoId;
                if (!videoId || !videoOverlay || !videoContainer) return;

                // Create iframe
                const iframe = document.createElement('iframe');
                iframe.src = 'https://www.youtube.com/embed/' + videoId + '?autoplay=1&rel=0';
                iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
                iframe.allowFullscreen = true;

                // Clear and add iframe
                videoContainer.innerHTML = '';
                videoContainer.appendChild(iframe);

                // Show overlay
                videoOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        });

        // Close video
        function closeVideo() {
            if (!videoOverlay || !videoContainer) return;

            videoOverlay.classList.remove('active');
            videoContainer.innerHTML = '';
            document.body.style.overflow = '';
        }

        if (videoClose) {
            videoClose.addEventListener('click', closeVideo);
        }

        if (videoOverlay) {
            videoOverlay.addEventListener('click', function(e) {
                if (e.target === videoOverlay) {
                    closeVideo();
                }
            });
        }

        // Close on escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && videoOverlay && videoOverlay.classList.contains('active')) {
                closeVideo();
            }
        });
    }

    /**
     * Portfolio Filter
     */
    function initPortfolioFilter() {
        const filterBtns = document.querySelectorAll('.filter-btn');
        const portfolioItems = document.querySelectorAll('.portfolio-item');

        if (!filterBtns.length || !portfolioItems.length) return;

        filterBtns.forEach(function(btn) {
            btn.addEventListener('click', function() {
                const filter = this.dataset.filter;

                // Update active button
                filterBtns.forEach(function(b) {
                    b.classList.remove('active');
                });
                this.classList.add('active');

                // Filter items
                portfolioItems.forEach(function(item) {
                    const category = item.dataset.category;

                    if (filter === 'all' || category === filter) {
                        item.style.display = '';
                        setTimeout(function() {
                            item.style.opacity = '1';
                            item.style.transform = 'scale(1)';
                        }, 50);
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.95)';
                        setTimeout(function() {
                            item.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });
    }

    /**
     * Scroll Reveal Animation
     */
    function initScrollReveal() {
        const revealElements = document.querySelectorAll('.reveal');
        if (!revealElements.length) return;

        function reveal() {
            revealElements.forEach(function(element) {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;

                if (elementTop < window.innerHeight - elementVisible) {
                    element.classList.add('visible');
                }
            });
        }

        // Initial check
        reveal();

        // Throttle scroll event
        let ticking = false;
        window.addEventListener('scroll', function() {
            if (!ticking) {
                window.requestAnimationFrame(function() {
                    reveal();
                    ticking = false;
                });
                ticking = true;
            }
        });
    }

    /**
     * Smooth Scroll for Anchor Links
     */
    function initSmoothScroll() {
        const anchorLinks = document.querySelectorAll('a[href^="#"]');

        anchorLinks.forEach(function(link) {
            link.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const target = document.querySelector(targetId);
                if (!target) return;

                e.preventDefault();

                const headerHeight = document.getElementById('site-header')?.offsetHeight || 80;
                const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            });
        });
    }

    /**
     * Form Validation
     */
    function initFormValidation() {
        const forms = document.querySelectorAll('.contact-form form');

        forms.forEach(function(form) {
            form.addEventListener('submit', function(e) {
                let isValid = true;
                const requiredFields = form.querySelectorAll('[required]');

                // Remove existing error messages
                form.querySelectorAll('.form-error').forEach(function(error) {
                    error.remove();
                });

                // Validate each required field
                requiredFields.forEach(function(field) {
                    field.classList.remove('error');

                    if (!field.value.trim()) {
                        isValid = false;
                        showError(field, 'This field is required');
                    } else if (field.type === 'email' && !isValidEmail(field.value)) {
                        isValid = false;
                        showError(field, 'Please enter a valid email address');
                    } else if (field.type === 'tel' && !isValidPhone(field.value)) {
                        isValid = false;
                        showError(field, 'Please enter a valid phone number');
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                }
            });
        });

        function showError(field, message) {
            field.classList.add('error');
            const errorDiv = document.createElement('div');
            errorDiv.className = 'form-error';
            errorDiv.textContent = message;
            field.parentNode.appendChild(errorDiv);
        }

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function isValidPhone(phone) {
            return /^[+]?[\d\s-]{10,}$/.test(phone);
        }
    }

    /**
     * Testimonials Slider (Simple)
     */
    window.initTestimonialsSlider = function() {
        const track = document.querySelector('.testimonials-track');
        const prevBtn = document.querySelector('.slider-btn.prev');
        const nextBtn = document.querySelector('.slider-btn.next');

        if (!track || !prevBtn || !nextBtn) return;

        const slides = track.querySelectorAll('.testimonial-card');
        let currentIndex = 0;
        const slidesToShow = window.innerWidth >= 992 ? 3 : window.innerWidth >= 768 ? 2 : 1;

        function updateSlider() {
            const slideWidth = slides[0].offsetWidth + 24; // gap
            track.style.transform = 'translateX(-' + (currentIndex * slideWidth) + 'px)';
        }

        prevBtn.addEventListener('click', function() {
            if (currentIndex > 0) {
                currentIndex--;
                updateSlider();
            }
        });

        nextBtn.addEventListener('click', function() {
            if (currentIndex < slides.length - slidesToShow) {
                currentIndex++;
                updateSlider();
            }
        });

        // Handle resize
        window.addEventListener('resize', updateSlider);
    };

    /**
     * Counter Animation
     */
    window.animateCounters = function() {
        const counters = document.querySelectorAll('.stat-number[data-count]');

        counters.forEach(function(counter) {
            const target = parseInt(counter.dataset.count, 10);
            const duration = 2000;
            const increment = target / (duration / 16);
            let current = 0;

            function updateCounter() {
                current += increment;
                if (current < target) {
                    counter.textContent = Math.floor(current) + '+';
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target + '+';
                }
            }

            // Start when element is visible
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        updateCounter();
                        observer.unobserve(counter);
                    }
                });
            }, { threshold: 0.5 });

            observer.observe(counter);
        });
    };

})();
