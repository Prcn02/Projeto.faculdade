// JavaScript para a página de recuperação de senha - Legendary Motorsport

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('esqueciForm');
    const emailInput = document.getElementById('email');
    
    // Focar no campo de email
    if (emailInput) {
        emailInput.focus();
    }
    
    // Validação em tempo real
    emailInput.addEventListener('blur', function() {
        validateEmail(this);
    });
    
    emailInput.addEventListener('input', function() {
        if (this.classList.contains('is-invalid')) {
            validateEmail(this);
        }
    });
    
    // Validação do formulário
    form.addEventListener('submit', function(e) {
        if (!validateEmail(emailInput)) {
            e.preventDefault();
        } else {
            // Mostrar loading
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Enviando...';
            
            // Simular envio (remover em produção)
            setTimeout(() => {
                showSuccessMessage();
            }, 2000);
        }
    });
    
    // Validar email
    function validateEmail(field) {
        const email = field.value.trim();
        
        // Remover erros anteriores
        removeError(field);
        
        if (!email) {
            showError(field, 'Email é obrigatório');
            return false;
        }
        
        if (!isValidEmail(email)) {
            showError(field, 'Por favor, insira um email válido');
            return false;
        }
        
        return true;
    }
    
    // Função para validar email
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    // Função para mostrar erro
    function showError(input, message) {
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
    
    // Mostrar mensagem de sucesso
    function showSuccessMessage() {
        const cardBody = document.querySelector('.card-body');
        const form = document.getElementById('esqueciForm');
        
        // Ocultar formulário
        form.style.display = 'none';
        
        // Criar mensagem de sucesso
        const successDiv = document.createElement('div');
        successDiv.className = 'text-center';
        successDiv.innerHTML = `
            <div class="alert alert-success" role="alert">
                <i class="fas fa-check-circle fa-2x mb-3"></i>
                <h4>Email enviado com sucesso!</h4>
                <p>Verifique sua caixa de entrada e siga as instruções para redefinir sua senha.</p>
                <p class="small text-muted">Se não receber o email em alguns minutos, verifique sua pasta de spam.</p>
            </div>
            <a href="login.php" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i> Voltar ao Login
            </a>
        `;
        
        cardBody.appendChild(successDiv);
    }
    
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
    
    // Efeito de hover no card
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-5px)';
        this.style.boxShadow = '0 20px 40px rgba(0,0,0,0.15)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
        this.style.boxShadow = '0 15px 35px rgba(0,0,0,0.1)';
    });
    
    // Validação de força da senha (se implementado)
    const novaSenhaInput = document.getElementById('nova_senha');
    if (novaSenhaInput) {
        novaSenhaInput.addEventListener('input', function() {
            const senha = this.value;
            const strength = checkPasswordStrength(senha);
            updatePasswordStrengthIndicator(strength);
        });
    }
    
    // Verificar força da senha
    function checkPasswordStrength(senha) {
        let score = 0;
        
        if (senha.length >= 8) score++;
        if (/[a-z]/.test(senha)) score++;
        if (/[A-Z]/.test(senha)) score++;
        if (/[0-9]/.test(senha)) score++;
        if (/[^A-Za-z0-9]/.test(senha)) score++;
        
        if (score < 2) return 'fraca';
        if (score < 4) return 'média';
        return 'forte';
    }
    
    // Atualizar indicador de força da senha
    function updatePasswordStrengthIndicator(strength) {
        let strengthDiv = document.getElementById('password-strength');
        if (!strengthDiv) {
            strengthDiv = document.createElement('div');
            strengthDiv.id = 'password-strength';
            strengthDiv.className = 'mt-2';
            novaSenhaInput.parentNode.appendChild(strengthDiv);
        }
        
        const colors = {
            fraca: '#dc3545',
            média: '#ffc107',
            forte: '#28a745'
        };
        
        const labels = {
            fraca: 'Senha fraca',
            média: 'Senha média',
            forte: 'Senha forte'
        };
        
        strengthDiv.innerHTML = `
            <div class="progress" style="height: 5px;">
                <div class="progress-bar" style="width: ${strength === 'fraca' ? '33%' : strength === 'média' ? '66%' : '100%'}; background-color: ${colors[strength]};"></div>
            </div>
            <small class="text-muted">${labels[strength]}</small>
        `;
    }
}); 