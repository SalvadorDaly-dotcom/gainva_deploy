// Navigation Enhancement Script
document.addEventListener('DOMContentLoaded', function() {
    // Mejorar la experiencia de navegación con Livewire
    document.addEventListener('livewire:navigating', function() {
        // Agregar clase de transición al contenido principal
        const mainContent = document.querySelector('main');
        if (mainContent) {
            mainContent.classList.add('page-transition', 'loading');
        }
        
        // Deshabilitar enlaces durante la navegación
        const links = document.querySelectorAll('a[wire\\:navigate]');
        links.forEach(link => {
            link.style.pointerEvents = 'none';
            link.style.opacity = '0.6';
        });
    });
    
    document.addEventListener('livewire:navigated', function() {
        // Remover clases de transición
        const mainContent = document.querySelector('main');
        if (mainContent) {
            setTimeout(() => {
                mainContent.classList.remove('page-transition', 'loading');
            }, 100);
        }
        
        // Rehabilitar enlaces
        const links = document.querySelectorAll('a[wire\\:navigate]');
        links.forEach(link => {
            link.style.pointerEvents = 'auto';
            link.style.opacity = '1';
        });
    });
    
    // Agregar efecto hover mejorado a los enlaces del sidebar
    const sidebarLinks = document.querySelectorAll('aside a[wire\\:navigate]');
    sidebarLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(4px)';
        });
        
        link.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });
    
    // Agregar transición suave al contenido principal
    const style = document.createElement('style');
    style.textContent = `
        main {
            transition: all 0.3s ease-in-out;
        }
        
        aside a[wire\\:navigate] {
            transition: all 0.2s ease-in-out;
        }
        
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(4px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    `;
    document.head.appendChild(style);
});
