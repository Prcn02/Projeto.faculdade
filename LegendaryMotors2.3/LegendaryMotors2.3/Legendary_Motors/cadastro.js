// JavaScript para a página de cadastro - Legendary Motorsport

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('cadastroForm');
    const inputs = form.querySelectorAll('input, select');
    
    // Máscaras para campos
    setupMasks();
    
    // Validação em tempo real
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                validateField(this);
            }
        });
    });
    
    // Validação do formulário
    form.addEventListener('submit', function(e) {
        let isValid = true;
        
        inputs.forEach(input => {
            if (!validateField(input)) {
                isValid = false;
            }
        });
        
        if (!isValid) {
            e.preventDefault();
        } else {
            // Mostrar loading
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Cadastrando...';
        }
    });
    
    // Configurar máscaras
    function setupMasks() {
        // Máscara para CPF
        const cpfInput = document.getElementById('cpf');
        if (cpfInput) {
            cpfInput.addEventListener('input', function() {
                let value = this.value.replace(/\D/g, '');
                if (value.length <= 11) {
                    value = value.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
                    this.value = value;
                }
            });
        }
        
        // Máscara para telefone
        const telInput = document.getElementById('tel_cel');
        if (telInput) {
            telInput.addEventListener('input', function() {
                let value = this.value.replace(/\D/g, '');
                if (value.length <= 11) {
                    value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
                    this.value = value;
                }
            });
        }
        
        // Máscara para CEP
        const cepInput = document.getElementById('cep');
        if (cepInput) {
            cepInput.addEventListener('input', function() {
                let value = this.value.replace(/\D/g, '');
                if (value.length <= 8) {
                    value = value.replace(/(\d{5})(\d{3})/, '$1-$2');
                    this.value = value;
                }
            });
            
            // Buscar endereço pelo CEP
            cepInput.addEventListener('blur', function() {
                const cep = this.value.replace(/\D/g, '');
                if (cep.length === 8) {
                    buscarCep(cep);
                }
            });
        }
    }
    
    // Validar campo individual
    function validateField(field) {
        const value = field.value.trim();
        const fieldName = field.name;
        
        // Remover erros anteriores
        removeError(field);
        
        // Validações específicas por campo
        switch (fieldName) {
            case 'nome':
                if (!value) {
                    showError(field, 'Nome é obrigatório');
                    return false;
                }
                if (value.length < 3) {
                    showError(field, 'Nome deve ter pelo menos 3 caracteres');
                    return false;
                }
                break;
                
            case 'email':
                if (!value) {
                    showError(field, 'Email é obrigatório');
                    return false;
                }
                if (!isValidEmail(value)) {
                    showError(field, 'Email inválido');
                    return false;
                }
                break;
                
            case 'cpf':
                if (!value) {
                    showError(field, 'CPF é obrigatório');
                    return false;
                }
                if (!isValidCPF(value)) {
                    showError(field, 'CPF inválido');
                    return false;
                }
                break;
                
            case 'tel_cel':
                if (!value) {
                    showError(field, 'Telefone é obrigatório');
                    return false;
                }
                if (value.replace(/\D/g, '').length < 10) {
                    showError(field, 'Telefone inválido');
                    return false;
                }
                break;
                
            case 'cep':
                if (!value) {
                    showError(field, 'CEP é obrigatório');
                    return false;
                }
                if (value.replace(/\D/g, '').length !== 8) {
                    showError(field, 'CEP inválido');
                    return false;
                }
                break;
                
            case 'rua':
            case 'bairro':
            case 'cidade':
            case 'estado':
                if (!value) {
                    showError(field, 'Campo obrigatório');
                    return false;
                }
                break;
                
            case 'senha':
                if (!value) {
                    showError(field, 'Senha é obrigatória');
                    return false;
                }
                if (value.length < 6) {
                    showError(field, 'Senha deve ter pelo menos 6 caracteres');
                    return false;
                }
                break;
                
            case 'confirmar_senha':
                const senha = document.getElementById('senha').value;
                if (!value) {
                    showError(field, 'Confirme sua senha');
                    return false;
                }
                if (value !== senha) {
                    showError(field, 'Senhas não coincidem');
                    return false;
                }
                break;
        }
        
        return true;
    }
    
    // Funções auxiliares
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    function isValidCPF(cpf) {
        cpf = cpf.replace(/\D/g, '');
        if (cpf.length !== 11) return false;
        
        // Verificar se todos os dígitos são iguais
        if (/^(\d)\1{10}$/.test(cpf)) return false;
        
        // Validar primeiro dígito verificador
        let sum = 0;
        for (let i = 0; i < 9; i++) {
            sum += parseInt(cpf.charAt(i)) * (10 - i);
        }
        let remainder = (sum * 10) % 11;
        if (remainder === 10 || remainder === 11) remainder = 0;
        if (remainder !== parseInt(cpf.charAt(9))) return false;
        
        // Validar segundo dígito verificador
        sum = 0;
        for (let i = 0; i < 10; i++) {
            sum += parseInt(cpf.charAt(i)) * (11 - i);
        }
        remainder = (sum * 10) % 11;
        if (remainder === 10 || remainder === 11) remainder = 0;
        if (remainder !== parseInt(cpf.charAt(10))) return false;
        
        return true;
    }
    
    function showError(field, message) {
        field.classList.add('is-invalid');
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback';
        errorDiv.textContent = message;
        field.parentNode.appendChild(errorDiv);
    }
    
    function removeError(field) {
        field.classList.remove('is-invalid');
        const errorDiv = field.parentNode.querySelector('.invalid-feedback');
        if (errorDiv) {
            errorDiv.remove();
        }
    }
    
    // Buscar CEP
    function buscarCep(cep) {
        const loadingDiv = document.createElement('div');
        loadingDiv.className = 'text-muted small';
        loadingDiv.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Buscando CEP...';
        
        const cepField = document.getElementById('cep').parentNode;
        cepField.appendChild(loadingDiv);
        
        fetch(`https://viacep.com.br/ws/${cep}/json/`)
            .then(response => response.json())
            .then(data => {
                loadingDiv.remove();
                
                if (!data.erro) {
                    document.getElementById('rua').value = data.logradouro;
                    document.getElementById('bairro').value = data.bairro;
                    document.getElementById('cidade').value = data.localidade;
                    document.getElementById('estado').value = data.uf;
                }
            })
            .catch(error => {
                loadingDiv.remove();
                console.error('Erro ao buscar CEP:', error);
            });
    }
    
    // Mostrar/ocultar senha
    const senhaInputs = document.querySelectorAll('input[type="password"]');
    senhaInputs.forEach(input => {
        const toggleBtn = document.createElement('button');
        toggleBtn.type = 'button';
        toggleBtn.className = 'btn btn-outline-secondary position-absolute';
        toggleBtn.style.cssText = 'right: 10px; top: 50%; transform: translateY(-50%); z-index: 10;';
        toggleBtn.innerHTML = '<i class="fas fa-eye"></i>';
        
        const container = input.parentNode;
        container.style.position = 'relative';
        container.appendChild(toggleBtn);
        
        toggleBtn.addEventListener('click', function() {
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    });
}); 