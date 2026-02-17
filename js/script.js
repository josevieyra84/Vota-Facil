
document.addEventListener('DOMContentLoaded', function() {
    // Animación enlaces de anclaje
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId !== '#') {
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });

    // Destacar sección activa en el menú al hacer scroll
    function highlightActiveSection() {
        const sections = document.querySelectorAll('section[id]');
        let scrollPosition = window.scrollY + 100;

        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            const sectionId = section.getAttribute('id');
            
            if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                document.querySelector('nav ul li a[href="#' + sectionId + '"]')?.classList.add('active');
            } else {
                document.querySelector('nav ul li a[href="#' + sectionId + '"]')?.classList.remove('active');
            }
        });
    }

    // Animación en scroll para elementos
    function animateOnScroll() {
        const elements = document.querySelectorAll('.stat-card, .feature-card, .about-content, .about-image, .status-card');
        
        elements.forEach(element => {
            const elementPosition = element.getBoundingClientRect().top;
            const screenPosition = window.innerHeight / 1.3;
            
            if (elementPosition < screenPosition) {
                element.classList.add('animate');
            }
        });
    }

    // Clase para estilos de animación
    const style = document.createElement('style');
    style.innerHTML = `
        .stat-card, .feature-card, .about-content, .about-image, .status-card {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }
        
        .animate {
            opacity: 1;
            transform: translateY(0);
        }
    `;
    document.head.appendChild(style);

    // Animación en carga y scroll
    window.addEventListener('scroll', function() {
        highlightActiveSection();
        animateOnScroll();
    });
    
    // Animación inicialmente
    animateOnScroll();
});
