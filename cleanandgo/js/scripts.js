// scripts.js - MEJORAS GENERALES PARA CLEAN AND GO

document.addEventListener('DOMContentLoaded', function() {
    
    // ===== MEJORAS PARA FORMULARIOS =====
    mejorarFormularios();
    
    // ===== MEJORAS PARA TABLAS =====
    mejorarTablas();
    
    // ===== MEJORAS PARA NAVEGACIÓN =====
    mejorarNavegacion();
    
    // ===== MEJORAS PARA DASHBOARD =====
    mejorarDashboard();
    
    // ===== MEJORAS PARA FEEDBACK =====
    mejorarFeedback();
    
    // ===== MEJORAS PARA RESPONSIVE =====
    mejorarResponsive();
});

// ===== FUNCIONES DE MEJORAS =====

function mejorarFormularios() {
    // Validación en tiempo real
    const inputs = document.querySelectorAll('input, select, textarea');
    
    inputs.forEach(input => {
        // Validación al perder foco
        input.addEventListener('blur', function() {
            validarCampo(this);
        });
        
        // Feedback inmediato
        input.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                this.style.borderColor = '#28a745';
            }
        });
        
        // Enter para enviar formularios
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && this.form) {
                e.preventDefault();
                const submitBtn = this.form.querySelector('button[type="submit"], input[type="submit"]');
                if (submitBtn) submitBtn.click();
            }
        });
    });
    
    // Confirmación antes de enviar formularios importantes
    const formsImportantes = document.querySelectorAll('form[action*="eliminar"], form[action*="delete"]');
    formsImportantes.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('¿Estás seguro de que quieres realizar esta acción? Esta acción no se puede deshacer.')) {
                e.preventDefault();
            }
        });
    });
}

function validarCampo(campo) {
    const valor = campo.value.trim();
    
    if (campo.hasAttribute('required') && valor === '') {
        mostrarError(campo, 'Este campo es obligatorio');
        return false;
    }
    
    if (campo.type === 'email' && valor !== '') {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(valor)) {
            mostrarError(campo, 'Por favor ingresa un email válido');
            return false;
        }
    }
    
    if (campo.type === 'tel' && valor !== '') {
        const telefonoRegex = /^[\+]?[0-9\s\-\(\)]{10,}$/;
        if (!telefonoRegex.test(valor)) {
            mostrarError(campo, 'Por favor ingresa un teléfono válido');
            return false;
        }
    }
    
    // Si pasa todas las validaciones
    limpiarError(campo);
    return true;
}

function mostrarError(campo, mensaje) {
    limpiarError(campo);
    campo.style.borderColor = '#dc3545';
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.style.color = '#dc3545';
    errorDiv.style.fontSize = '0.8rem';
    errorDiv.style.marginTop = '5px';
    errorDiv.textContent = mensaje;
    
    campo.parentNode.appendChild(errorDiv);
}

function limpiarError(campo) {
    campo.style.borderColor = '';
    const errorExistente = campo.parentNode.querySelector('.error-message');
    if (errorExistente) {
        errorExistente.remove();
    }
}

function mejorarTablas() {
    const tablas = document.querySelectorAll('table');
    
    tablas.forEach(tabla => {
        // Ordenamiento de columnas
        const headers = tabla.querySelectorAll('th');
        headers.forEach((header, index) => {
            if (header.textContent.trim() !== 'Acciones') {
                header.style.cursor = 'pointer';
                header.title = 'Click para ordenar';
                header.addEventListener('click', () => ordenarTabla(tabla, index));
            }
        });
        
        // Búsqueda en tablas
        const contenedorTabla = tabla.closest('.main-content, .form-section');
        if (contenedorTabla && !contenedorTabla.querySelector('.buscador-tabla')) {
            agregarBuscadorTabla(tabla, contenedorTabla);
        }
        
        // Paginación para tablas grandes
        if (tabla.rows.length > 10) {
            agregarPaginacion(tabla);
        }
    });
}

function ordenarTabla(tabla, colIndex) {
    const tbody = tabla.querySelector('tbody');
    const filas = Array.from(tbody.rows);
    const esAscendente = !tabla.classList.contains('asc');
    
    filas.sort((a, b) => {
        const textoA = a.cells[colIndex].textContent.trim();
        const textoB = b.cells[colIndex].textContent.trim();
        
        // Intentar convertir a número si es posible
        const numA = parseFloat(textoA.replace(/[^\d.-]/g, ''));
        const numB = parseFloat(textoB.replace(/[^\d.-]/g, ''));
        
        if (!isNaN(numA) && !isNaN(numB)) {
            return esAscendente ? numA - numB : numB - numA;
        }
        
        return esAscendente ? 
            textoA.localeCompare(textoB) : 
            textoB.localeCompare(textoA);
    });
    
    // Limpiar y reordenar
    while (tbody.firstChild) {
        tbody.removeChild(tbody.firstChild);
    }
    
    filas.forEach(fila => tbody.appendChild(fila));
    tabla.classList.toggle('asc', esAscendente);
}

function agregarBuscadorTabla(tabla, contenedor) {
    const buscador = document.createElement('div');
    buscador.className = 'buscador-tabla';
    buscador.style.marginBottom = '1rem';
    buscador.innerHTML = `
        <input type="text" placeholder="Buscar en la tabla..." 
               style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; width: 100%; max-width: 300px;">
    `;
    
    contenedor.insertBefore(buscador, tabla);
    
    const input = buscador.querySelector('input');
    input.addEventListener('input', function() {
        const busqueda = this.value.toLowerCase();
        const filas = tabla.querySelectorAll('tbody tr');
        
        filas.forEach(fila => {
            const textoFila = fila.textContent.toLowerCase();
            fila.style.display = textoFila.includes(busqueda) ? '' : 'none';
        });
    });
}

function agregarPaginacion(tabla) {
    const filas = tabla.querySelectorAll('tbody tr');
    const filasPorPagina = 10;
    const totalPaginas = Math.ceil(filas.length / filasPorPagina);
    
    let paginaActual = 1;
    
    function mostrarPagina(pagina) {
        const inicio = (pagina - 1) * filasPorPagina;
        const fin = inicio + filasPorPagina;
        
        filas.forEach((fila, index) => {
            fila.style.display = (index >= inicio && index < fin) ? '' : 'none';
        });
    }
    
    // Crear controles de paginación
    const controles = document.createElement('div');
    controles.className = 'controles-paginacion';
    controles.style.marginTop = '1rem';
    controles.style.textAlign = 'center';
    
    function actualizarControles() {
        controles.innerHTML = '';
        
        if (paginaActual > 1) {
            const btnAnterior = document.createElement('button');
            btnAnterior.textContent = '← Anterior';
            btnAnterior.className = 'btn-small';
            btnAnterior.style.margin = '0 5px';
            btnAnterior.onclick = () => {
                paginaActual--;
                mostrarPagina(paginaActual);
                actualizarControles();
            };
            controles.appendChild(btnAnterior);
        }
        
        const info = document.createElement('span');
        info.textContent = ` Página ${paginaActual} de ${totalPaginas} `;
        info.style.margin = '0 10px';
        controles.appendChild(info);
        
        if (paginaActual < totalPaginas) {
            const btnSiguiente = document.createElement('button');
            btnSiguiente.textContent = 'Siguiente →';
            btnSiguiente.className = 'btn-small';
            btnSiguiente.style.margin = '0 5px';
            btnSiguiente.onclick = () => {
                paginaActual++;
                mostrarPagina(paginaActual);
                actualizarControles();
            };
            controles.appendChild(btnSiguiente);
        }
    }
    
    tabla.parentNode.insertBefore(controles, tabla.nextSibling);
    mostrarPagina(1);
    actualizarControles();
}

function mejorarNavegacion() {
    // Smooth scroll para enlaces internos
    document.querySelectorAll('a[href^="#"]').forEach(enlace => {
        enlace.addEventListener('click', function(e) {
            e.preventDefault();
            const objetivo = document.querySelector(this.getAttribute('href'));
            if (objetivo) {
                objetivo.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
    
    // Highlight de sección activa
    const secciones = document.querySelectorAll('section, .section');
    const navLinks = document.querySelectorAll('nav a');
    
    function highlightSeccion() {
        let seccionActual = '';
        
        secciones.forEach(seccion => {
            const rect = seccion.getBoundingClientRect();
            if (rect.top <= 100 && rect.bottom >= 100) {
                seccionActual = seccion.id;
            }
        });
        
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === `#${seccionActual}`) {
                link.classList.add('active');
            }
        });
    }
    
    window.addEventListener('scroll', highlightSeccion);
}

function mejorarDashboard() {
    // Actualización automática de datos cada 30 segundos
    if (window.location.pathname.includes('dashboard') || 
        window.location.pathname.includes('pedidos') || 
        window.location.pathname.includes('recolecciones')) {
        
        setInterval(() => {
            // Simular actualización de datos
            console.log('Actualizando datos del dashboard...');
            // Aquí podrías agregar llamadas AJAX para actualizar datos en tiempo real
        }, 30000);
    }
    
    // Contadores animados
    const contadores = document.querySelectorAll('.contador');
    contadores.forEach(contador => {
        const objetivo = +contador.getAttribute('data-objetivo');
        const incremento = objetivo / 100;
        let actual = 0;
        
        const timer = setInterval(() => {
            actual += incremento;
            contador.textContent = Math.ceil(actual);
            
            if (actual >= objetivo) {
                contador.textContent = objetivo;
                clearInterval(timer);
            }
        }, 20);
    });
}

function mejorarFeedback() {
    // Notificaciones toast
    window.mostrarNotificacion = function(mensaje, tipo = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${tipo}`;
        toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            background: ${tipo === 'success' ? '#28a745' : tipo === 'error' ? '#dc3545' : '#0077cc'};
            color: white;
            border-radius: 5px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 10000;
            transform: translateX(100%);
            transition: transform 0.3s ease;
        `;
        toast.textContent = mensaje;
        
        document.body.appendChild(toast);
        
        setTimeout(() => toast.style.transform = 'translateX(0)', 100);
        setTimeout(() => {
            toast.style.transform = 'translateX(100%)';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    };
    
    // Loading states para botones
    document.querySelectorAll('button[type="submit"]').forEach(boton => {
        boton.addEventListener('click', function() {
            const textoOriginal = this.textContent;
            this.innerHTML = '<span>⏳ Procesando...</span>';
            this.disabled = true;
            
            // Restaurar después de 3 segundos (simulación)
            setTimeout(() => {
                this.innerHTML = textoOriginal;
                this.disabled = false;
            }, 3000);
        });
    });
}

function mejorarResponsive() {
    // Menú hamburguesa para móviles
    function crearMenuHamburguesa() {
        const header = document.querySelector('header');
        const nav = document.querySelector('nav');
        
        if (window.innerWidth <= 768 && !document.querySelector('.menu-toggle')) {
            const toggle = document.createElement('button');
            toggle.className = 'menu-toggle';
            toggle.innerHTML = '☰';
            toggle.style.cssText = `
                background: none;
                border: none;
                font-size: 1.5rem;
                color: white;
                cursor: pointer;
                display: none;
            `;
            
            header.insertBefore(toggle, nav);
            
            toggle.addEventListener('click', () => {
                nav.style.display = nav.style.display === 'flex' ? 'none' : 'flex';
            });
            
            // Mostrar/ocultar según tamaño de pantalla
            const mediaQuery = window.matchMedia('(max-width: 768px)');
            function manejarResponsive(e) {
                if (e.matches) {
                    nav.style.display = 'none';
                    toggle.style.display = 'block';
                } else {
                    nav.style.display = 'flex';
                    toggle.style.display = 'none';
                }
            }
            
            mediaQuery.addListener(manejarResponsive);
            manejarResponsive(mediaQuery);
        }
    }
    
    crearMenuHamburguesa();
    
    // Redimensionamiento de ventana
    let timeout;
    window.addEventListener('resize', () => {
        clearTimeout(timeout);
        timeout = setTimeout(crearMenuHamburguesa, 250);
    });
}

// ===== FUNCIONES GLOBALES ÚTILES =====

// Formatear fechas
window.formatearFecha = function(fecha) {
    return new Date(fecha).toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

// Formatear moneda
window.formatearMoneda = function(monto) {
    return new Intl.NumberFormat('es-MX', {
        style: 'currency',
        currency: 'MXN'
    }).format(monto);
};

// Copiar al portapapeles
window.copiarAlPortapapeles = function(texto) {
    navigator.clipboard.writeText(texto).then(() => {
        mostrarNotificacion('Copiado al portapapeles', 'success');
    });
};

// Debounce para funciones
window.debounce = function(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
};