// JavaScript para a página de login - Legendary Motorsport

document.addEventListener('DOMContentLoaded', function() {
    // Focar no primeiro campo
    const emailField = document.getElementById('login');
    if (emailField) {
        emailField.focus();
    }
    
    // Validação em tempo real
    const form = document.querySelector('form');
    const emailInput = document.getElementById('login');
    const senhaInput = document.getElementById('senha');
    
    // Validar email
    emailInput.addEventListener('blur', function() {
        const email = this.value.trim();
        if (email && !isValidEmail(email)) {
            showError(this, 'Por favor, insira um email válido');
        } else {
            removeError(this);
        }
    });
    
    // Validar senha
    senhaInput.addEventListener('blur', function() {
        const senha = this.value;
        if (senha && senha.length < 6) {
            showError(this, 'A senha deve ter pelo menos 6 caracteres');
        } else {
            removeError(this);
        }
    });
    
    // Validação do formulário
    form.addEventListener('submit', function(e) {
        let isValid = true;
        
        // Validar email
        const email = emailInput.value.trim();
        if (!email) {
            showError(emailInput, 'Email é obrigatório');
            isValid = false;
        } else if (!isValidEmail(email)) {
            showError(emailInput, 'Por favor, insira um email válido');
            isValid = false;
        }
        
        // Validar senha
        const senha = senhaInput.value;
        if (!senha) {
            showError(senhaInput, 'Senha é obrigatória');
            isValid = false;
        } else if (senha.length < 6) {
            showError(senhaInput, 'A senha deve ter pelo menos 6 caracteres');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
        } else {
            // Mostrar loading
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Entrando...';
        }
    });
    
    // Função para validar email
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    // Função para mostrar erro
    function showError(input, message) {
        removeError(input);
        input.classList.add('is-invalid');
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback';
        errorDiv.textContent = message;
        input.parentNode.appendChild(errorDiv);
    }
    
    // Função para remover erro
    function removeError(input) {
        input.classList.remove('is-invalid');
        const errorDiv = input.parentNode.querySelector('.invalid-feedback');
        if (errorDiv) {
            errorDiv.remove();
        }
    }
    
    // Mostrar/ocultar senha
    const togglePassword = document.createElement('button');
    togglePassword.type = 'button';
    togglePassword.className = 'btn btn-outline-secondary position-absolute';
    togglePassword.style.cssText = 'right: 10px; top: 50%; transform: translateY(-50%); z-index: 10;';
    togglePassword.innerHTML = '<i class="fas fa-eye"></i>';
    
    const senhaContainer = senhaInput.parentNode;
    senhaContainer.style.position = 'relative';
    senhaContainer.appendChild(togglePassword);
    
    togglePassword.addEventListener('click', function() {
        const type = senhaInput.getAttribute('type') === 'password' ? 'text' : 'password';
        senhaInput.setAttribute('type', type);
        this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
    });
    
    // Animações de entrada
    const card = document.querySelector('.card');
    if (card) {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100);
    }
}); 