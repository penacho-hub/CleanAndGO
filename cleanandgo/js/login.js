// login.js - JavaScript específico para el login
document.addEventListener('DOMContentLoaded', function() {
    console.log('Login script loaded');
    
    // Mejorar el formulario de login
    const form = document.querySelector('form');
    const emailInput = document.querySelector('input[type="email"]');
    const passwordInput = document.querySelector('input[type="password"]');
    const tipoSelect = document.querySelector('select[name="tipo_login"]');
    const submitBtn = document.querySelector('button[type="submit"]');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validar campos
            if (!validarEmail(emailInput.value)) {
                mostrarError('Por favor ingresa un email válido');
                return;
            }
            
            if (passwordInput.value.length < 6) {
                mostrarError('La contraseña debe tener al menos 6 caracteres');
                return;
            }
            
            // Mostrar loading
            submitBtn.innerHTML = '⏳ Iniciando sesión...';
            submitBtn.disabled = true;
            
            // Enviar formulario
            this.submit();
        });
    }
    
    // Validación en tiempo real
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            if (this.value && !validarEmail(this.value)) {
                this.style.borderColor = '#dc3545';
            } else {
                this.style.borderColor = '#28a745';
            }
        });
    }
    
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            if (this.value.length >= 6) {
                this.style.borderColor = '#28a745';
            } else {
                this.style.borderColor = '#dc3545';
            }
        });
    }
    
    // Función de validación de email
    function validarEmail(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }
    
    // Función para mostrar errores
    function mostrarError(mensaje) {
        // Eliminar error anterior
        const errorAnterior = document.querySelector('.error-login');
        if (errorAnterior) errorAnterior.remove();
        
        // Crear nuevo error
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-login';
        errorDiv.style.cssText = `
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            border: 1px solid #f5c6cb;
        `;
        errorDiv.textContent = mensaje;
        
        form.insertBefore(errorDiv, form.firstChild);
        
        // Auto-eliminar después de 5 segundos
        setTimeout(() => {
            errorDiv.remove();
        }, 5000);
    }
    
    // Demo credentials filler (solo para desarrollo)
    if (window.location.hostname === 'localhost') {
        const demoBtn = document.createElement('button');
        demoBtn.type = 'button';
        demoBtn.textContent = 'Rellenar Demo';
        demoBtn.style.cssText = `
            background: #6c757d;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            margin-top: 10px;
            cursor: pointer;
            font-size: 0.9rem;
        `;
        demoBtn.onclick = function() {
            emailInput.value = 'admin@cleanandgo.com';
            passwordInput.value = 'password';
            tipoSelect.value = 'admin';
        };
        
        form.appendChild(demoBtn);
    }
});