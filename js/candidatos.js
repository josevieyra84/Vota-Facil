        document.addEventListener('DOMContentLoaded', function() {
            // Funcionalidad de búsqueda de candidatos
            const buscarInput = document.getElementById('buscarCandidato');
            const candidatoCards = document.querySelectorAll('.candidato-card');
            const alianzaSections = document.querySelectorAll('.alianza-section');
            
            buscarInput.addEventListener('keyup', function() {
                const termino = this.value.toLowerCase();
                
                // Reiniciar visibilidad de todas las secciones
                alianzaSections.forEach(section => {
                    section.style.display = 'block';
                });
                
                // Filtrar candidatos
                candidatoCards.forEach(card => {
                    const nombre = card.querySelector('h3').textContent.toLowerCase();
                    const propuesta = card.querySelector('.candidato-propuesta p').textContent.toLowerCase();
                    const partido = card.querySelector('.partido-nombre').textContent.toLowerCase();
                    
                    if (nombre.includes(termino) || propuesta.includes(termino) || partido.includes(termino)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
                
                // Ocultar secciones de alianza sin candidatos visibles
                alianzaSections.forEach(section => {
                    const cardsVisibles = section.querySelectorAll('.candidato-card[style="display: block"]').length;
                    if (cardsVisibles === 0) {
                        section.style.display = 'none';
                    }
                });
            });
            
            // Mostrar modal con más información del candidato
            document.querySelectorAll('.btn-ver-mas').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const curp = this.getAttribute('data-curp');
                    alert('Información detallada del candidato con CURP: ' + curp);
                });
            });
            
            // Animación al hacer scroll
            function animateOnScroll() {
                const elements = document.querySelectorAll('.candidato-card');
                
                elements.forEach(element => {
                    const elementPosition = element.getBoundingClientRect().top;
                    const screenPosition = window.innerHeight / 1.3;
                    
                    if (elementPosition < screenPosition) {
                        element.classList.add('animate');
                    }
                });
            }
            
            window.addEventListener('scroll', animateOnScroll);
            animateOnScroll();
        });
