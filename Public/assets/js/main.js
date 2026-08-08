// JavaScript principal pour VOCA
document.addEventListener('DOMContentLoaded', function() {
    // ==================== Barre de progression de lecture (+ parallaxe article) ====================
    const readingProgress = document.getElementById('readingProgress');
    const articleHero = document.querySelector('.hero.hero--article');
    const articleHeroBackground = articleHero ? articleHero.querySelector('.hero__background') : null;

    if (readingProgress) {
        const updateReadingProgress = () => {
            const scrollTop = window.scrollY || window.pageYOffset;
            const docHeight = document.documentElement.scrollHeight;
            const winHeight = window.innerHeight;
            const scrollable = docHeight - winHeight;

            const progress = scrollable > 0 ? (scrollTop / scrollable) * 100 : 0;
            readingProgress.style.width = progress + '%';

            // Effet parallaxe léger sur le hero d'article
            if (articleHeroBackground) {
                const factor = Math.min(scrollTop / 400, 1);
                articleHeroBackground.style.backgroundPosition = `center ${factor * -30}px`;
            }
        };

        window.addEventListener('scroll', updateReadingProgress);
        window.addEventListener('resize', updateReadingProgress);
        updateReadingProgress();
    }

    // ==================== Hero carousel ====================
    const heroCarousel = document.querySelector('[data-hero-carousel]');
    if (heroCarousel) {
        const slides = Array.from(heroCarousel.querySelectorAll('.hero-carousel__slide'));
        const dots = Array.from(heroCarousel.querySelectorAll('[data-carousel-dot]'));
        const prevBtn = heroCarousel.querySelector('[data-carousel-prev]');
        const nextBtn = heroCarousel.querySelector('[data-carousel-next]');
        let current = slides.findIndex(slide => slide.classList.contains('is-active'));
        if (current < 0) current = 0;
        let timer = null;
        const intervalMs = 5500;

        const goTo = (index) => {
            if (!slides.length) return;
            current = (index + slides.length) % slides.length;

            slides.forEach((slide, i) => {
                const active = i === current;
                slide.classList.toggle('is-active', active);
                slide.setAttribute('aria-hidden', active ? 'false' : 'true');
            });

            dots.forEach((dot, i) => {
                const active = i === current;
                dot.classList.toggle('is-active', active);
                dot.setAttribute('aria-selected', active ? 'true' : 'false');
            });
        };

        const startAutoplay = () => {
            stopAutoplay();
            timer = window.setInterval(() => goTo(current + 1), intervalMs);
        };

        const stopAutoplay = () => {
            if (timer) {
                window.clearInterval(timer);
                timer = null;
            }
        };

        if (prevBtn) prevBtn.addEventListener('click', () => { goTo(current - 1); startAutoplay(); });
        if (nextBtn) nextBtn.addEventListener('click', () => { goTo(current + 1); startAutoplay(); });

        dots.forEach(dot => {
            dot.addEventListener('click', () => {
                const index = Number(dot.getAttribute('data-carousel-dot'));
                goTo(index);
                startAutoplay();
            });
        });

        heroCarousel.addEventListener('mouseenter', stopAutoplay);
        heroCarousel.addEventListener('mouseleave', startAutoplay);
        heroCarousel.addEventListener('focusin', stopAutoplay);
        heroCarousel.addEventListener('focusout', startAutoplay);

        document.addEventListener('keydown', (event) => {
            if (!heroCarousel.matches(':hover') && document.activeElement !== document.body) return;
            if (event.key === 'ArrowLeft') {
                goTo(current - 1);
                startAutoplay();
            }
            if (event.key === 'ArrowRight') {
                goTo(current + 1);
                startAutoplay();
            }
        });

        goTo(current);
        startAutoplay();
    }

    // Navigation mobile
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            
            // Animation du bouton hamburger
            const spans = navToggle.querySelectorAll('span');
            spans.forEach((span, index) => {
                if (navMenu.classList.contains('active')) {
                    if (index === 0) span.style.transform = 'rotate(45deg) translateY(8px)';
                    if (index === 1) span.style.opacity = '0';
                    if (index === 2) span.style.transform = 'rotate(-45deg) translateY(-8px)';
                } else {
                    span.style.transform = '';
                    span.style.opacity = '';
                }
            });
        });
    }
    
    // Fermer le menu mobile au clic sur un lien
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (navMenu.classList.contains('active')) {
                navMenu.classList.remove('active');
                const spans = navToggle.querySelectorAll('span');
                spans.forEach(span => {
                    span.style.transform = '';
                    span.style.opacity = '';
                });
            }
        });
    });
    
    // Smooth scroll pour les ancres
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                const headerHeight = document.querySelector('.header').offsetHeight;
                const targetPosition = targetElement.offsetTop - headerHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Formulaire de don
    const donationAmounts = document.querySelectorAll('.donation-amount');
    const donationCustom = document.querySelector('.donation-custom');
    const donationBtn = document.querySelector('.donation-btn');
    
    if (donationAmounts.length > 0 && donationBtn) {
        donationAmounts.forEach(button => {
            button.addEventListener('click', function() {
                // Retirer la classe active de tous les boutons
                donationAmounts.forEach(btn => btn.classList.remove('active'));
                donationCustom.value = '';
                
                // Ajouter la classe active au bouton cliqué
                this.classList.add('active');
                
                // Mettre à jour le texte du bouton de don
                const amount = this.getAttribute('data-amount');
                donationBtn.textContent = `Je fais un don de ${amount}€`;
            });
        });
        
        // Gestion du montant personnalisé
        if (donationCustom) {
            donationCustom.addEventListener('input', function() {
                donationAmounts.forEach(btn => btn.classList.remove('active'));
                
                if (this.value) {
                    donationBtn.textContent = `Je fais un don de ${this.value}€`;
                } else {
                    donationBtn.textContent = 'Je fais un don';
                }
            });
        }
        
        // Action du bouton de don
        donationBtn.addEventListener('click', function() {
            let amount = 0;
            
            // Récupérer le montant sélectionné
            const activeAmount = document.querySelector('.donation-amount.active');
            if (activeAmount) {
                amount = activeAmount.getAttribute('data-amount');
            } else if (donationCustom && donationCustom.value) {
                amount = donationCustom.value;
            }
            
            if (amount > 0) {
                // Rediriger vers la page de don (à implémenter)
                // window.location.href = `/donate?amount=${amount}`;
                alert(`Redirection vers la page de paiement pour un montant de ${amount}€`);
            } else {
                alert('Veuillez sélectionner un montant');
            }
        });
    }
    
    // FAQ Accordion
    const faqQuestions = document.querySelectorAll('.faq-question');
    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const faqItem = this.parentElement;
            const isActive = faqItem.classList.contains('active');
            
            // Fermer tous les autres items
            document.querySelectorAll('.faq-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Ouvrir/Fermer l'item cliqué
            if (!isActive) {
                faqItem.classList.add('active');
            }
        });
    });
    
    // Validation des formulaires
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('error');
                    
                    // Afficher un message d'erreur
                    let errorMsg = field.nextElementSibling;
                    if (!errorMsg || !errorMsg.classList.contains('form-error')) {
                        errorMsg = document.createElement('span');
                        errorMsg.className = 'form-error';
                        errorMsg.textContent = 'Ce champ est requis';
                        field.parentNode.insertBefore(errorMsg, field.nextSibling);
                    }
                } else {
                    field.classList.remove('error');
                    const errorMsg = field.nextElementSibling;
                    if (errorMsg && errorMsg.classList.contains('form-error')) {
                        errorMsg.remove();
                    }
                }
                
                // Validation email
                if (field.type === 'email' && field.value) {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(field.value)) {
                        isValid = false;
                        field.classList.add('error');
                        
                        let errorMsg = field.nextElementSibling;
                        if (!errorMsg || !errorMsg.classList.contains('form-error')) {
                            errorMsg = document.createElement('span');
                            errorMsg.className = 'form-error';
                            errorMsg.textContent = 'Veuillez entrer une adresse email valide';
                            field.parentNode.insertBefore(errorMsg, field.nextSibling);
                        }
                    }
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                
                // Faire défiler vers la première erreur
                const firstError = form.querySelector('.error');
                if (firstError) {
                    firstError.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            }
        });
    });
    
    // Animation au scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
            }
        });
    }, observerOptions);
    
    // Observer les éléments à animer
    const animateElements = document.querySelectorAll('.mission__card, .news-card, .team-member, .stat');
    animateElements.forEach(el => {
        observer.observe(el);
    });
    
    // Header scroll effect
    let lastScrollTop = 0;
    const header = document.querySelector('.header');
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > 100) {
            header.style.background = 'rgba(255, 255, 255, 0.95)';
            header.style.backdropFilter = 'blur(10px)';
        } else {
            header.style.background = '';
            header.style.backdropFilter = '';
        }
        
        lastScrollTop = scrollTop;
    });
    
    // Auto-hide flash messages
    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(message => {
        setTimeout(() => {
            message.style.opacity = '0';
            setTimeout(() => {
                message.remove();
            }, 300);
        }, 5000);
    });
    
    // Lazy loading pour les images
    const images = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                imageObserver.unobserve(img);
            }
        });
    });
    
    images.forEach(img => {
        imageObserver.observe(img);
    });
});

// Styles pour les animations
const style = document.createElement('style');
style.textContent = `
    .mission__card,
    .news-card,
    .team-member,
    .stat {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.6s ease, transform 0.6s ease;
    }
    
    .mission__card.animate-in,
    .news-card.animate-in,
    .team-member.animate-in,
    .stat.animate-in {
        opacity: 1;
        transform: translateY(0);
    }
    
    .form-control.error {
        border-color: var(--error-color);
    }
    
    .flash-message {
        transition: opacity 0.3s ease;
    }
`;
document.head.appendChild(style);
