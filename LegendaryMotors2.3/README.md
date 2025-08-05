# 🔑 Credenciais de Acesso - Legendary Motorsport 2.3

## 📋 Informações Gerais

Este documento contém todas as credenciais de acesso para testar o sistema **Legendary Motorsport**.

**URL de Acesso:** `http://localhost/backend/LegendaryMotors2.3/LegendaryMotors2.3/Legendary_Motors/`

---

## 👤 **PERFIS DE CLIENTE**

### **Credenciais dos Clientes:**
Todos os clientes usam a mesma senha: `12345678`

| Nome | Login | Senha | Cidade |
|------|-------|-------|--------|
| João Silva Santos | `Jsilva` | `12345678` | São Paulo, SP |
| Ana Paula Oliveira | `Anaoli` | `12345678` | Rio de Janeiro, RJ |
| Carlos Eduardo Ferreira | `Caredu` | `12345678` | Belo Horizonte, MG |
| Mariana Costa Lima | `Marico` | `12345678` | Curitiba, PR |
| Roberto Almeida Souza | `Robert` | `12345678` | Porto Alegre, RS |

### **Funcionalidades do Cliente:**
- ✅ Visualizar veículos disponíveis
- ✅ Fazer reservas de carros
- ✅ Gerenciar perfil pessoal
- ✅ Alterar dados cadastrais
- ✅ Recuperar senha

---

## 👨‍💼 **PERFIS DE ADMINISTRADOR**

### **Credenciais dos Administradores:**

| Nome | Login | Senha | Função |
|------|-------|-------|--------|
| Administrador Principal | `Adminn` | `admin123` | Administrador Geral |
| Gerente de Vendas | `Gerent` | `gerente1` | Gerente de Vendas |
| Supervisor Técnico | `Supert` | `supertec` | Supervisor Técnico |

### **Funcionalidades do Administrador:**
- ✅ Todas as funcionalidades do cliente
- ✅ Acesso ao painel administrativo
- ✅ Gerenciamento de usuários
- ✅ Visualização de logs de autenticação
- ✅ Configurações do sistema
- ✅ Relatórios e estatísticas

---

## 🚀 **COMO ACESSAR**

### **Passo 1: Configurar o Ambiente**
1. Certifique-se de que o XAMPP está rodando
2. Apache e MySQL devem estar ativos
3. Importe o arquivo `legendary_motors.sql` no phpMyAdmin

### **Passo 2: Acessar o Sistema**
1. Abra o navegador
2. Digite: `http://localhost/backend/LegendaryMotors2.3/LegendaryMotors2.3/Legendary_Motors/`
3. Clique em "Entrar" no menu superior

### **Passo 3: Fazer Login**
1. Digite o login de qualquer usuário da lista acima
2. Digite a senha correspondente
3. Clique em "Entrar"

---

## 🎯 **TESTES RECOMENDADOS**

### **Teste como Cliente:**
1. **Login:** Use `Jsilva` / `12345678`
2. **Navegue** pela página inicial
3. **Visualize** os carros disponíveis
4. **Teste** a funcionalidade de reserva
5. **Acesse** o perfil do cliente

### **Teste como Administrador:**
1. **Login:** Use `Adminn` / `admin123`
2. **Acesse** o painel administrativo
3. **Visualize** as estatísticas
4. **Teste** os logs de autenticação
5. **Explore** as configurações

---

## 🔧 **CONFIGURAÇÃO DO BANCO DE DADOS**

### **Arquivo de Configuração:**
```php
// database.php
$host = "localhost";
$user = "root";
$pass = ""; 
$db   = "legendary_motors";
```

### **Importar Banco:**
1. Acesse: `http://localhost/phpmyadmin`
2. Crie um banco chamado `legendary_motors`
3. Importe o arquivo `legendary_motors.sql`

---

## 📱 **PÁGINAS PRINCIPAIS**

### **Páginas Públicas:**
- **Home:** `index.php` - Página principal com carros
- **Cadastro:** `cadastro.php` - Formulário de registro
- **Login:** `login.php` - Página de autenticação
- **Recuperar Senha:** `esqueci.php` - Recuperação de senha

### **Páginas de Cliente:**
- **Perfil:** `cliente.php` - Área do cliente logado

### **Páginas de Administrador:**
- **Painel Admin:** `admin.php` - Dashboard administrativo
- **Logs:** `admin_logs.php` - Logs de autenticação
- **Configurações:** `setup_logs.php` - Configurações de logs

### **Páginas dos Carros:**
- **Ferrari 488:** `488.php`
- **Porsche 918:** `918.php`
- **McLaren P1:** `p1.php`
- **Bugatti Veyron:** `veyron.php`
- **Lamborghini Huracan:** `huracan.php`
- **Audi R8:** `R8.php`
- **Mercedes-AMG One:** `one.php`
- **Koenigsegg CCXR:** `ccxr.php`
- **Rolls Royce Phantom:** `rolls.php`

---

## ⚠️ **IMPORTANTE**

### **Segurança:**
- Estas são senhas de **TESTE** apenas
- Em produção, use senhas fortes e únicas
- As senhas não estão criptografadas para facilitar os testes

### **Dados de Teste:**
- Todos os dados são fictícios
- CPFs e telefones são apenas para demonstração
- Endereços são exemplos

---

## 🆘 **SUPORTE**

Se encontrar problemas:

1. **Verifique** se o XAMPP está rodando
2. **Confirme** se o banco foi importado corretamente
3. **Teste** a conexão com o banco de dados
4. **Verifique** os logs de erro do PHP

---

**📅 Última atualização:** Janeiro 2025  
**🔧 Versão:** 2.3  
**👨‍💻 Sistema:** Legendary Motorsport 