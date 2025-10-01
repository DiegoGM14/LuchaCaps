// Mantener todo el código JavaScript existente y añadir las siguientes funciones

// Esperar a que el DOM esté completamente cargado
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar todas las funciones de mejora visual
    initCarouselEnhancements();
    initAnimations();
    initProductHoverEffects();
    initButtonEffects();
    initNotifications();
    initCartAnimations();
    initImageZoom();
    initScrollEffects();
    initMobileMenu();
    
    // Nuevas funciones para las páginas específicas
    initCartPage();
    initAuthPages();
    initProfilePage();
});

// Variables globales para el carrusel
let slideActual = 0;
const slides = document.querySelectorAll('.carousel-slide');
const indicadores = document.querySelectorAll('.carousel-indicator');
const totalSlides = slides.length;

// Función para mostrar un slide específico con animación mejorada
function mostrarSlide(n) {
    // Ocultar todos los slides con fade out
    slides.forEach(slide => {
        slide.style.opacity = '0';
        slide.style.transform = 'translateX(20px)';
        setTimeout(() => {
            slide.classList.remove('active');
        }, 300);
    });
    
    // Quitar active de todos los indicadores
    indicadores.forEach(indicator => {
        indicator.classList.remove('active');
    });
    
    // Mostrar el slide actual con fade in
    setTimeout(() => {
        slides[n].classList.add('active');
        slides[n].style.opacity = '1';
        slides[n].style.transform = 'translateX(0)';
        indicadores[n].classList.add('active');
    }, 300);
}

// Función para cambiar al siguiente/anterior slide
function cambiarSlide(direccion) {
    slideActual += direccion;
    
    if (slideActual >= totalSlides) {
        slideActual = 0;
    } else if (slideActual < 0) {
        slideActual = totalSlides - 1;
    }
    
    mostrarSlide(slideActual);
}

// Función para ir a un slide específico
function irASlide(n) {
    slideActual = n;
    mostrarSlide(slideActual);
}

// Mejoras para el carrusel
function initCarouselEnhancements() {
    if (slides.length === 0) return;
    
    // Configurar los botones del carrusel
    const prevBtn = document.querySelector('.carousel-prev');
    const nextBtn = document.querySelector('.carousel-next');
    
    if (prevBtn && nextBtn) {
        prevBtn.addEventListener('click', () => cambiarSlide(-1));
        nextBtn.addEventListener('click', () => cambiarSlide(1));
    }
    
    // Configurar los indicadores
    indicadores.forEach((indicator, index) => {
        indicator.addEventListener('click', () => irASlide(index));
    });
    
    // Cambio automático de slides
    let carouselInterval = setInterval(() => {
        cambiarSlide(1);
    }, 5000);
    
    // Pausar el carrusel al pasar el mouse
    const carouselContainer = document.querySelector('.carousel-container');
    if (carouselContainer) {
        carouselContainer.addEventListener('mouseenter', () => {
            clearInterval(carouselInterval);
        });
        
        carouselContainer.addEventListener('mouseleave', () => {
            carouselInterval = setInterval(() => {
                cambiarSlide(1);
            }, 5000);
        });
    }
    
    // Inicializar el primer slide con animación
    slides.forEach(slide => {
        slide.style.opacity = '0';
        slide.style.transform = 'translateX(20px)';
        slide.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    });
    
    setTimeout(() => {
        slides[0].style.opacity = '1';
        slides[0].style.transform = 'translateX(0)';
    }, 300);
}

// Animaciones de entrada para elementos al cargar la página
function initAnimations() {
    // Animar elementos principales con efecto de aparición
    const elementsToAnimate = [
        '.header', '.brands-grid', 
        '.products-grid', '.shipping-grid',
        '.social-links', '.footer-content'
    ];
    
    elementsToAnimate.forEach((selector, index) => {
        const elements = document.querySelectorAll(selector);
        elements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            
            setTimeout(() => {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            }, 100 + (index * 150));
        });
    });
    
    // Animar el logo con un efecto especial
    const logo = document.querySelector('.logo');
    if (logo) {
        logo.style.opacity = '0';
        logo.style.transform = 'scale(0.8)';
        logo.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
        
        setTimeout(() => {
            logo.style.opacity = '1';
            logo.style.transform = 'scale(1)';
        }, 200);
    }
    
    // Animar títulos de secciones
    const sectionTitles = document.querySelectorAll('.section-title');
    sectionTitles.forEach((title, index) => {
        title.style.opacity = '0';
        title.style.transform = 'translateY(20px)';
        title.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        
        setTimeout(() => {
            title.style.opacity = '1';
            title.style.transform = 'translateY(0)';
        }, 300 + (index * 150));
    });
}

// Efectos hover mejorados para productos
function initProductHoverEffects() {
    const productCards = document.querySelectorAll('.product-card');
    
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px) scale(1.02)';
            this.style.boxShadow = '0 12px 30px rgba(0, 0, 0, 0.15)';
            
            // Animar el botón dentro de la tarjeta
            const button = this.querySelector('.btn-add-cart');
            if (button) {
                button.style.backgroundColor = '#b91c1c';
                button.style.transform = 'translateY(-2px)';
            }
            
            // Animar la etiqueta
            const badge = this.querySelector('.product-badge');
            if (badge) {
                badge.style.transform = 'scale(1.1) rotate(3deg)';
            }
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
            
            // Restaurar el botón
            const button = this.querySelector('.btn-add-cart');
            if (button) {
                button.style.backgroundColor = '';
                button.style.transform = '';
            }
            
            // Restaurar la etiqueta
            const badge = this.querySelector('.product-badge');
            if (badge) {
                badge.style.transform = '';
            }
        });
    });
    
    // Efecto de zoom suave en imágenes de productos
    const productImages = document.querySelectorAll('.product-image img');
    productImages.forEach(img => {
        img.style.transition = 'transform 0.5s ease';
        
        img.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.1)';
        });
        
        img.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
    
    // Efecto para tarjetas de marcas
    const brandCards = document.querySelectorAll('.brand-card');
    brandCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 8px 20px rgba(0, 0, 0, 0.1)';
            
            // Animar el logo
            const logo = this.querySelector('.brand-logo');
            if (logo) {
                logo.style.transform = 'scale(1.1) rotate(5deg)';
            }
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
            
            // Restaurar el logo
            const logo = this.querySelector('.brand-logo');
            if (logo) {
                logo.style.transform = '';
            }
        });
    });
}

// Efectos mejorados para botones
function initButtonEffects() {
    const buttons = document.querySelectorAll('.btn-primary, .btn-ghost, .btn-hero-primary, .btn-hero-secondary, .btn-add-cart, .auth-btn, .btn-checkout, .btn-continue, .order-btn');
    
    buttons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 4px 8px rgba(0, 0, 0, 0.2)';
        });
        
        button.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
        });
        
        button.addEventListener('mousedown', function() {
            this.style.transform = 'translateY(1px)';
            this.style.boxShadow = '0 2px 4px rgba(0, 0, 0, 0.2)';
        });
        
        button.addEventListener('mouseup', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 4px 8px rgba(0, 0, 0, 0.2)';
        });
    });
    
    // Efectos para botones del carrusel
    const carouselButtons = document.querySelectorAll('.carousel-btn');
    carouselButtons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.1)';
            this.style.backgroundColor = 'rgba(220, 38, 38, 0.9)';
        });
        
        button.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.backgroundColor = '';
        });
    });
    
    // Efectos para indicadores del carrusel
    const carouselIndicators = document.querySelectorAll('.carousel-indicator');
    carouselIndicators.forEach(indicator => {
        indicator.addEventListener('mouseenter', function() {
            if (!this.classList.contains('active')) {
                this.style.transform = 'scale(1.2)';
                this.style.backgroundColor = 'rgba(220, 38, 38, 0.8)';
            }
        });
        
        indicator.addEventListener('mouseleave', function() {
            if (!this.classList.contains('active')) {
                this.style.transform = '';
                this.style.backgroundColor = '';
            }
        });
    });
}

// Notificaciones mejoradas
function initNotifications() {
    const notification = document.querySelector('.notificacion');
    
    if (notification) {
        // Agregar efecto de entrada
        notification.style.opacity = '0';
        notification.style.transform = 'translateX(50px)';
        
        setTimeout(() => {
            notification.style.opacity = '1';
            notification.style.transform = 'translateX(0)';
        }, 100);
        
        // Auto-ocultar después de 4 segundos
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(50px)';
            
            // Eliminar después de la animación
            setTimeout(() => {
                notification.remove();
            }, 500);
        }, 4000);
    }
    
    // Función para mostrar notificaciones dinámicas
    window.showNotification = function(message, type = 'success') {
        // Eliminar notificaciones existentes
        const existingNotifications = document.querySelectorAll('.notificacion-js');
        existingNotifications.forEach(notif => {
            notif.remove();
        });
        
        // Crear nueva notificación
        const newNotification = document.createElement('div');
        newNotification.className = `notificacion notificacion-js ${type}`;
        newNotification.textContent = message;
        newNotification.style.opacity = '0';
        newNotification.style.transform = 'translateX(50px)';
        newNotification.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
        
        document.body.appendChild(newNotification);
        
        // Mostrar con animación
        setTimeout(() => {
            newNotification.style.opacity = '1';
            newNotification.style.transform = 'translateX(0)';
        }, 10);
        
        // Auto-ocultar
        setTimeout(() => {
            newNotification.style.opacity = '0';
            newNotification.style.transform = 'translateX(50px)';
            
            setTimeout(() => {
                newNotification.remove();
            }, 500);
        }, 4000);
    };
}

// Animaciones para el carrito
function initCartAnimations() {
    // Animación al agregar al carrito
    const addToCartButtons = document.querySelectorAll('.btn-add-cart');
    
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            // Evitar múltiples clics
            if (this.classList.contains('adding')) {
                return;
            }
            
            // Cambiar estado del botón
            this.classList.add('adding');
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Agregando...';
            
            // Crear efecto de "producto volando al carrito"
            const productCard = this.closest('.product-card');
            if (productCard) {
                const productImage = productCard.querySelector('img');
                if (productImage) {
                    const cartIcon = document.querySelector('.cart-btn');
                    
                    if (cartIcon) {
                        // Crear clon de la imagen para la animación
                        const imgClone = document.createElement('img');
                        imgClone.src = productImage.src;
                        imgClone.style.position = 'fixed';
                        imgClone.style.height = '75px';
                        imgClone.style.width = '75px';
                        imgClone.style.objectFit = 'cover';
                        imgClone.style.borderRadius = '50%';
                        imgClone.style.zIndex = '1000';
                        imgClone.style.transition = 'all 0.8s cubic-bezier(0.18, 0.89, 0.32, 1.28)';
                        
                        // Posicionar el clon en la posición de la imagen original
                        const rect = productImage.getBoundingClientRect();
                        imgClone.style.top = rect.top + 'px';
                        imgClone.style.left = rect.left + 'px';
                        imgClone.style.width = rect.width + 'px';
                        imgClone.style.height = rect.height + 'px';
                        
                        document.body.appendChild(imgClone);
                        
                        // Animar hacia el carrito
                        setTimeout(() => {
                            const cartRect = cartIcon.getBoundingClientRect();
                            imgClone.style.top = cartRect.top + 'px';
                            imgClone.style.left = cartRect.left + 'px';
                            imgClone.style.width = '20px';
                            imgClone.style.height = '20px';
                            imgClone.style.opacity = '0.5';
                            
                            // Hacer "bounce" en el icono del carrito
                            cartIcon.style.transform = 'scale(1.2)';
                            setTimeout(() => {
                                cartIcon.style.transform = '';
                            }, 300);
                            
                            // Eliminar el clon después de la animación
                            setTimeout(() => {
                                imgClone.remove();
                            }, 800);
                        }, 10);
                    }
                }
            }
            
            // No restauramos el botón porque el formulario se enviará
        });
    });
    
    // Efecto hover para el botón del carrito
    const cartBtn = document.querySelector('.cart-btn');
    if (cartBtn) {
        cartBtn.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.1)';
        });
        
        cartBtn.addEventListener('mouseleave', function() {
            this.style.transform = '';
        });
    }
}

// Zoom en imágenes de productos
function initImageZoom() {
    const productImages = document.querySelectorAll('.product-image img');
    
    productImages.forEach(img => {
        img.addEventListener('click', function() {
            // Crear overlay para zoom
            const overlay = document.createElement('div');
            overlay.className = 'image-zoom-overlay';
            overlay.style.position = 'fixed';
            overlay.style.top = '0';
            overlay.style.left = '0';
            overlay.style.width = '100%';
            overlay.style.height = '100%';
            overlay.style.backgroundColor = 'rgba(0, 0, 0, 0.9)';
            overlay.style.zIndex = '1000';
            overlay.style.display = 'flex';
            overlay.style.alignItems = 'center';
            overlay.style.justifyContent = 'center';
            overlay.style.opacity = '0';
            overlay.style.transition = 'opacity 0.3s ease';
            
            // Crear imagen ampliada
            const zoomedImg = document.createElement('img');
            zoomedImg.src = this.src;
            zoomedImg.style.maxWidth = '90%';
            zoomedImg.style.maxHeight = '90%';
            zoomedImg.style.objectFit = 'contain';
            zoomedImg.style.transform = 'scale(0.9)';
            zoomedImg.style.transition = 'transform 0.3s ease';
            
            // Crear botón de cierre
            const closeBtn = document.createElement('button');
            closeBtn.innerHTML = '&times;';
            closeBtn.style.position = 'absolute';
            closeBtn.style.top = '20px';
            closeBtn.style.right = '20px';
            closeBtn.style.background = 'none';
            closeBtn.style.border = 'none';
            closeBtn.style.color = 'white';
            closeBtn.style.fontSize = '30px';
            closeBtn.style.cursor = 'pointer';
            
            // Agregar elementos al DOM
            overlay.appendChild(zoomedImg);
            overlay.appendChild(closeBtn);
            document.body.appendChild(overlay);
            
            // Mostrar con animación
            setTimeout(() => {
                overlay.style.opacity = '1';
                zoomedImg.style.transform = 'scale(1)';
            }, 10);
            
            // Función para cerrar
            const closeZoom = () => {
                overlay.style.opacity = '0';
                zoomedImg.style.transform = 'scale(0.9)';
                
                setTimeout(() => {
                    overlay.remove();
                }, 300);
            };
            
            // Eventos para cerrar
            closeBtn.addEventListener('click', closeZoom);
            overlay.addEventListener('click', function(e) {
                if (e.target === overlay) {
                    closeZoom();
                }
            });
            
            // Cerrar con ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeZoom();
                }
            });
        });
        
        // Cambiar cursor para indicar que es clickeable
        img.style.cursor = 'zoom-in';
    });
}

// Efectos de scroll
function initScrollEffects() {
    // Revelar elementos al hacer scroll
    const revealElements = document.querySelectorAll('.section-title, .brands-grid, .products-grid, .shipping-grid, .social-links');
    
    const revealOnScroll = () => {
        revealElements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;
            
            if (elementTop < windowHeight - 100) {
                element.classList.add('revealed');
                
                // Aplicar animación si no tiene ya
                if (!element.style.animation) {
                    element.style.opacity = '0';
                    element.style.transform = 'translateY(20px)';
                    element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                    
                    setTimeout(() => {
                        element.style.opacity = '1';
                        element.style.transform = 'translateY(0)';
                    }, 100);
                }
            }
        });
    };
    
    // Ejecutar al cargar y al hacer scroll
    revealOnScroll();
    window.addEventListener('scroll', revealOnScroll);
    
    // Botón para volver arriba
    const createScrollTopButton = () => {
        const scrollBtn = document.createElement('button');
        scrollBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
        scrollBtn.className = 'scroll-top-btn';
        scrollBtn.style.position = 'fixed';
        scrollBtn.style.bottom = '20px';
        scrollBtn.style.right = '20px';
        scrollBtn.style.width = '40px';
        scrollBtn.style.height = '40px';
        scrollBtn.style.borderRadius = '50%';
        scrollBtn.style.backgroundColor = 'var(--red-600)';
        scrollBtn.style.color = 'white';
        scrollBtn.style.border = 'none';
        scrollBtn.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.2)';
        scrollBtn.style.cursor = 'pointer';
        scrollBtn.style.display = 'flex';
        scrollBtn.style.alignItems = 'center';
        scrollBtn.style.justifyContent = 'center';
        scrollBtn.style.opacity = '0';
        scrollBtn.style.transform = 'translateY(20px)';
        scrollBtn.style.transition = 'opacity 0.3s ease, transform 0.3s ease, background-color 0.3s ease';
        scrollBtn.style.zIndex = '99';
        
        document.body.appendChild(scrollBtn);
        
        // Mostrar/ocultar según posición de scroll
        window.addEventListener('scroll', () => {
            if (window.scrollY > 500) {
                scrollBtn.style.opacity = '1';
                scrollBtn.style.transform = 'translateY(0)';
            } else {
                scrollBtn.style.opacity = '0';
                scrollBtn.style.transform = 'translateY(20px)';
            }
        });
        
        // Scroll suave al hacer clic
        scrollBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Efectos hover
        scrollBtn.addEventListener('mouseenter', () => {
            scrollBtn.style.backgroundColor = 'var(--red-700)';
            scrollBtn.style.transform = 'translateY(-3px)';
        });
        
        scrollBtn.addEventListener('mouseleave', () => {
            scrollBtn.style.backgroundColor = 'var(--red-600)';
            scrollBtn.style.transform = 'translateY(0)';
        });
    };
    
    createScrollTopButton();
    
    // Scroll suave para enlaces de anclaje
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            if (href !== '#') {
                e.preventDefault();
                const targetElement = document.querySelector(href);
                
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80, // Ajuste para el header fijo
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
}

// Menú móvil mejorado
function initMobileMenu() {
    // Verificar si ya existe un botón de menú
    let menuBtn = document.querySelector('.mobile-menu-btn');
    
    // Si no existe, crear uno
    if (!menuBtn) {
        const header = document.querySelector('.header-content');
        
        if (header) {
            menuBtn = document.createElement('button');
            menuBtn.className = 'mobile-menu-btn';
            menuBtn.innerHTML = '<i class="fas fa-bars"></i>';
            menuBtn.style.display = 'none';
            menuBtn.style.background = 'none';
            menuBtn.style.border = 'none';
            menuBtn.style.color = 'white';
            menuBtn.style.fontSize = '24px';
            menuBtn.style.cursor = 'pointer';
            menuBtn.style.padding = '0.5rem';
            
            // Insertar antes del primer hijo
            header.insertBefore(menuBtn, header.firstChild);
            
            // Mostrar en móvil
            const mediaQuery = window.matchMedia('(max-width: 768px)');
            
            const handleMediaChange = (e) => {
                if (e.matches) {
                    menuBtn.style.display = 'block';
                } else {
                    menuBtn.style.display = 'none';
                    
                    // Ocultar menú si está abierto
                    const mobileNav = document.querySelector('.mobile-nav');
                    if (mobileNav) {
                        mobileNav.style.transform = 'translateX(-100%)';
                        setTimeout(() => {
                            mobileNav.remove();
                        }, 300);
                    }
                }
            };
            
            mediaQuery.addListener(handleMediaChange);
            handleMediaChange(mediaQuery);
            
            // Crear menú desplegable
            menuBtn.addEventListener('click', () => {
                let mobileNav = document.querySelector('.mobile-nav');
                
                if (mobileNav) {
                    // Cerrar menú
                    mobileNav.style.transform = 'translateX(-100%)';
                    setTimeout(() => {
                        mobileNav.remove();
                    }, 300);
                } else {
                    // Crear menú
                    mobileNav = document.createElement('div');
                    mobileNav.className = 'mobile-nav';
                    mobileNav.style.position = 'fixed';
                    mobileNav.style.top = '0';
                    mobileNav.style.left = '0';
                    mobileNav.style.width = '80%';
                    mobileNav.style.maxWidth = '300px';
                    mobileNav.style.height = '100%';
                    mobileNav.style.backgroundColor = 'var(--red-800)';
                    mobileNav.style.zIndex = '1000';
                    mobileNav.style.padding = '2rem 1rem';
                    mobileNav.style.boxShadow = '0 0 10px rgba(0, 0, 0, 0.3)';
                    mobileNav.style.transform = 'translateX(-100%)';
                    mobileNav.style.transition = 'transform 0.3s ease';
                    
                    // Overlay para cerrar al hacer clic fuera
                    const overlay = document.createElement('div');
                    overlay.className = 'mobile-nav-overlay';
                    overlay.style.position = 'fixed';
                    overlay.style.top = '0';
                    overlay.style.left = '0';
                    overlay.style.width = '100%';
                    overlay.style.height = '100%';
                    overlay.style.backgroundColor = 'rgba(0, 0, 0, 0.5)';
                    overlay.style.zIndex = '999';
                    overlay.style.opacity = '0';
                    overlay.style.transition = 'opacity 0.3s ease';
                    
                    // Botón de cierre
                    const closeBtn = document.createElement('button');
                    closeBtn.innerHTML = '&times;';
                    closeBtn.style.position = 'absolute';
                    closeBtn.style.top = '10px';
                    closeBtn.style.right = '10px';
                    closeBtn.style.background = 'none';
                    closeBtn.style.border = 'none';
                    closeBtn.style.color = 'white';
                    closeBtn.style.fontSize = '24px';
                    closeBtn.style.cursor = 'pointer';
                    
                    // Logo
                    const logo = document.createElement('div');
                    logo.className = 'mobile-nav-logo';
                    logo.style.display = 'flex';
                    logo.style.alignItems = 'center';
                    logo.style.marginBottom = '2rem';
                    
                    const logoImg = document.createElement('img');
                    logoImg.src = 'img/logo1.jpg';
                    logoImg.alt = 'LuchaCaps Logo';
                    logoImg.style.width = '40px';
                    logoImg.style.height = '40px';
                    logoImg.style.borderRadius = '50%';
                    logoImg.style.marginRight = '10px';
                    
                    const logoText = document.createElement('span');
                    logoText.textContent = 'LuchaCaps';
                    logoText.style.color = 'white';
                    logoText.style.fontWeight = 'bold';
                    
                    logo.appendChild(logoImg);
                    logo.appendChild(logoText);
                    
                    // Enlaces
                    const nav = document.createElement('nav');
                    nav.style.display = 'flex';
                    nav.style.flexDirection = 'column';
                    nav.style.gap = '1rem';
                    
                    const links = [
                        { text: 'Inicio', url: 'index.php' },
                        { text: 'Productos', url: '#productos' },
                        { text: 'Marcas', url: '#marcas' },
                        { text: 'Envíos', url: '#envios' }
                    ];
                    
                    links.forEach(link => {
                        const a = document.createElement('a');
                        a.href = link.url;
                        a.textContent = link.text;
                        a.style.color = 'white';
                        a.style.textDecoration = 'none';
                        a.style.padding = '0.5rem 0';
                        a.style.borderBottom = '1px solid rgba(255, 255, 255, 0.1)';
                        
                        nav.appendChild(a);
                    });
                    
                    // Agregar elementos al menú
                    mobileNav.appendChild(closeBtn);
                    mobileNav.appendChild(logo);
                    mobileNav.appendChild(nav);
                    
                    // Agregar al DOM
                    document.body.appendChild(overlay);
                    document.body.appendChild(mobileNav);
                    
                    // Mostrar con animación
                    setTimeout(() => {
                        mobileNav.style.transform = 'translateX(0)';
                        overlay.style.opacity = '1';
                    }, 10);
                    
                    // Eventos para cerrar
                    const closeMenu = () => {
                        mobileNav.style.transform = 'translateX(-100%)';
                        overlay.style.opacity = '0';
                        
                        setTimeout(() => {
                            mobileNav.remove();
                            overlay.remove();
                        }, 300);
                    };
                    
                    closeBtn.addEventListener('click', closeMenu);
                    overlay.addEventListener('click', closeMenu);
                    
                    // Cerrar al hacer clic en enlaces
                    const menuLinks = mobileNav.querySelectorAll('a');
                    menuLinks.forEach(link => {
                        link.addEventListener('click', () => {
                            // Si es un enlace de anclaje, cerrar el menú
                            if (link.getAttribute('href').startsWith('#')) {
                                closeMenu();
                            }
                        });
                    });
                }
            });
        }
    }
}

// Funciones específicas para la página del carrito
function initCartPage() {
    // Verificar si estamos en la página del carrito
    if (window.location.pathname.includes('carrito.php')) {
        // Animar elementos del carrito con entrada escalonada
        const cartElements = [
            '.cart-header',
            '.cart-item',
            '.cart-summary',
            '.cart-actions'
        ];
        
        cartElements.forEach((selector, index) => {
            const elements = document.querySelectorAll(selector);
            elements.forEach(el => {
                el.classList.add('fade-in');
                el.classList.add(`delay-${index + 1}`);
            });
        });
        
        // Funcionalidad para botones de cantidad
        const quantityBtns = document.querySelectorAll('.quantity-btn');
        quantityBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const input = this.parentNode.querySelector('.quantity-input');
                const currentValue = parseInt(input.value);
                
                if (this.classList.contains('quantity-decrease')) {
                    if (currentValue > 1) {
                        input.value = currentValue - 1;
                    }
                } else {
                    input.value = currentValue + 1;
                }
                
                // Simular actualización del carrito
                const updateForm = this.closest('form');
                if (updateForm) {
                    // Mostrar animación de carga
                    const cartItem = this.closest('.cart-item');
                    if (cartItem) {
                        cartItem.style.opacity = '0.7';
                        
                        setTimeout(() => {
                            cartItem.style.opacity = '1';
                            showNotification('Carrito actualizado', 'success');
                        }, 500);
                    }
                }
            });
        });
        
        // Efecto para botón de eliminar
        const removeBtns = document.querySelectorAll('.cart-item-remove');
        removeBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                
                const cartItem = this.closest('.cart-item');
                if (cartItem) {
                    cartItem.style.transform = 'translateX(50px)';
                    cartItem.style.opacity = '0';
                    
                    setTimeout(() => {
                        cartItem.style.height = '0';
                        cartItem.style.padding = '0';
                        cartItem.style.margin = '0';
                        cartItem.style.overflow = 'hidden';
                        
                        setTimeout(() => {
                            cartItem.remove();
                            
                            // Verificar si el carrito está vacío
                            const remainingItems = document.querySelectorAll('.cart-item');
                            if (remainingItems.length === 0) {
                                const cartContainer = document.querySelector('.cart-container');
                                if (cartContainer) {
                                    // Crear mensaje de carrito vacío
                                    const emptyCart = document.createElement('div');
                                    emptyCart.className = 'empty-cart fade-in';
                                    emptyCart.innerHTML = `
                                        <i class="fas fa-shopping-cart"></i>
                                        <h3>Tu carrito está vacío</h3>
                                        <p>¡Agrega algunos productos para comenzar!</p>
                                        <a href="index.php" class="btn-primary">Ver productos</a>
                                    `;
                                    
                                    // Reemplazar contenido
                                    cartContainer.innerHTML = '';
                                    cartContainer.appendChild(emptyCart);
                                }
                            }
                            
                            showNotification('Producto eliminado del carrito', 'success');
                        }, 300);
                    }, 300);
                }
            });
        });
        
        // Efecto para botón de checkout
        const checkoutBtn = document.querySelector('.btn-checkout');
        if (checkoutBtn) {
            checkoutBtn.addEventListener('click', function() {
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
                this.disabled = true;
                
                setTimeout(() => {
                    window.location.href = 'checkout.php';
                }, 1000);
            });
        }
    }
}

// Funciones específicas para las páginas de autenticación
function initAuthPages() {
    // Verificar si estamos en la página de login o registro
    if (window.location.pathname.includes('login.php') || window.location.pathname.includes('registro.php')) {
        // Animar elementos con entrada escalonada
        const authElements = [
            '.auth-header',
            '.form-group',
            '.auth-btn',
            '.auth-social',
            '.auth-footer'
        ];
        
        authElements.forEach((selector, index) => {
            const elements = document.querySelectorAll(selector);
            elements.forEach(el => {
                el.classList.add('fade-in');
                el.classList.add(`delay-${index + 1}`);
            });
        });
        
        // Efectos para campos de formulario
        const formControls = document.querySelectorAll('.form-control');
        formControls.forEach(input => {
            // Efecto al enfocar
            input.addEventListener('focus', function() {
                this.parentNode.classList.add('focused');
                const icon = this.parentNode.querySelector('.form-icon');
                if (icon) {
                    icon.style.color = 'var(--red-600)';
                }
            });
            
            // Efecto al quitar el foco
            input.addEventListener('blur', function() {
                this.parentNode.classList.remove('focused');
                const icon = this.parentNode.querySelector('.form-icon');
                if (icon) {
                    icon.style.color = '';
                }
                
                // Validación simple
                if (this.value.trim() !== '') {
                    this.classList.add('valid');
                } else {
                    this.classList.remove('valid');
                }
            });
        });
        
        // Efecto para botón de envío
        const authBtn = document.querySelector('.auth-btn');
        if (authBtn) {
            authBtn.addEventListener('click', function(e) {
                // Solo para demo visual, no prevenir el envío real
                const form = this.closest('form');
                if (form && !form.checkValidity()) {
                    return; // Permitir validación nativa
                }
                
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
                this.disabled = true;
                
                // No prevenir el envío real
            });
        }
        
        // Efectos para botones sociales
        const socialBtns = document.querySelectorAll('.social-btn');
        socialBtns.forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-3px)';
            });
            
            btn.addEventListener('mouseleave', function() {
                this.style.transform = '';
            });
        });
    }
}

// Funciones específicas para la página de perfil
function initProfilePage() {
    // Verificar si estamos en la página de perfil
    if (window.location.pathname.includes('perfil.php')) {
        // Animar elementos con entrada escalonada
        const profileElements = [
            '.profile-header',
            '.profile-nav-item',
            '.profile-section',
            '.order-card'
        ];
        
        profileElements.forEach((selector, index) => {
            const elements = document.querySelectorAll(selector);
            elements.forEach(el => {
                el.classList.add('fade-in');
                el.classList.add(`delay-${index + 1}`);
            });
        });
        
        // Navegación del perfil
        const navItems = document.querySelectorAll('.profile-nav-item');
        navItems.forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remover active de todos
                navItems.forEach(nav => nav.classList.remove('active'));
                
                // Agregar active al actual
                this.classList.add('active');
                
                // Mostrar sección correspondiente
                const targetSection = this.getAttribute('data-section');
                const sections = document.querySelectorAll('.profile-section');
                
                sections.forEach(section => {
                    section.style.display = 'none';
                });
                
                const activeSection = document.querySelector(`[data-section="${targetSection}"]`);
                if (activeSection) {
                    activeSection.style.display = 'block';
                    activeSection.classList.add('fade-in');
                }
            });
        });
        
        // Efectos para tarjetas de pedidos
        const orderCards = document.querySelectorAll('.order-card');
        orderCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px)';
                this.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
            });
            
            card.addEventListener('mouseleave', function() {
                // ========================================
// ========================================
// REGISTRO Y REDIRECCIÓN + SESIÓN
// ========================================
const registerForm = document.getElementById('registerForm');
if (registerForm) {
    registerForm.addEventListener('submit', function(e) {
        e.preventDefault();

        // Mostrar loading si tienes la función
        if (typeof mostrarLoading === 'function') mostrarLoading(registerForm);

        fetch('insertbd.php', {
            method: 'POST',
            body: new FormData(registerForm)
        })
        .then(res => res.json())
        .then(data => {
            if (data.estado === 'ok') {
                // Mostrar notificación exitosa
                if (typeof showNotification === 'function') {
                    showNotification(data.mensajes, 'success');
                } else {
                    alert(data.mensajes);
                }

                // Redirigir al inicio después de 1 segundo
                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 1000);
            } else {
                // Mostrar errores
                const errores = Array.isArray(data.mensajes) ? data.mensajes.join(', ') : data.mensajes;
                if (typeof showNotification === 'function') {
                    showNotification(errores, 'error');
                } else {
                    alert(errores);
                }
            }
        })
        .catch(err => {
            console.error(err);
            if (typeof showNotification === 'function') {
                showNotification('Error en el registro', 'error');
            } else {
                alert('Error en el registro');
            }
        });
    });
}

