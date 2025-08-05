<?php
session_start();
include("database.php");

$errors = [];
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome = filter_input(INPUT_POST, "nome", FILTER_SANITIZE_SPECIAL_CHARS);
    $data_nasci = filter_input(INPUT_POST, "data_nasci", FILTER_SANITIZE_SPECIAL_CHARS);
    $sexo = filter_input(INPUT_POST, "sexo", FILTER_SANITIZE_SPECIAL_CHARS);
    $nome_materno = filter_input(INPUT_POST, "nome_materno", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $cpf = filter_input(INPUT_POST, "cpf", FILTER_SANITIZE_SPECIAL_CHARS);
    $tel_cel = filter_input(INPUT_POST, "tel_cel", FILTER_SANITIZE_SPECIAL_CHARS);
    $tel_fixo = filter_input(INPUT_POST, "tel_fixo", FILTER_SANITIZE_SPECIAL_CHARS);
    $cep = filter_input(INPUT_POST, "cep", FILTER_SANITIZE_SPECIAL_CHARS);
    $rua = filter_input(INPUT_POST, "rua", FILTER_SANITIZE_SPECIAL_CHARS);
    $casa_num = filter_input(INPUT_POST, "casa_num", FILTER_SANITIZE_SPECIAL_CHARS);
    $bairro = filter_input(INPUT_POST, "bairro", FILTER_SANITIZE_SPECIAL_CHARS);
    $cidade = filter_input(INPUT_POST, "cidade", FILTER_SANITIZE_SPECIAL_CHARS);
    $estado = filter_input(INPUT_POST, "estado", FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
    $senha = filter_input(INPUT_POST, "senha", FILTER_SANITIZE_SPECIAL_CHARS);
    $confirma_senha = filter_input(INPUT_POST, "confirma_senha", FILTER_SANITIZE_SPECIAL_CHARS);

    
    if (empty($nome)) $errors[] = "O campo Nome Completo é obrigatório.";
    
    
    if (empty($data_nasci)) {
        $errors[] = "O campo Data de Nascimento é obrigatório.";
    } else {
        try {
            $data_nascimento_dt = new DateTime($data_nasci);
            $hoje_dt = new DateTime();
            
            if ($data_nascimento_dt > $hoje_dt) {
                $errors[] = "A Data de Nascimento não pode ser uma data futura.";
            } else {
                $idade = $hoje_dt->diff($data_nascimento_dt)->y;

                if ($idade < 18) {
                    $errors[] = "Você precisa ter no mínimo 18 anos para se cadastrar.";
                } elseif ($idade > 100) {
                    $errors[] = "A idade máxima para cadastro é 100 anos.";
                }
            }
        } catch (Exception $e) {
            $errors[] = "O formato da Data de Nascimento é inválido.";
        }
    }

    if (empty($sexo)) $errors[] = "O campo Sexo é obrigatório.";
    if (empty($cpf)) $errors[] = "O campo CPF é obrigatório.";
    if (empty($email)) {
        $errors[] = "O campo E-mail é obrigatório.";
    } 
    
    if (empty($senha)) {
        $errors[] = "O campo Senha é obrigatório.";
    }
    if ($senha !== $confirma_senha) {
        $errors[] = "As senhas não coincidem.";
    }

    
    if (empty($errors) && !empty($email)) {
        $stmt_check = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $stmt_check->store_result();
        if ($stmt_check->num_rows > 0) {
            $errors[] = "Este e-mail já está cadastrado.";
        }
        $stmt_check->close();
    }
    
    
    if (empty($errors)) {
        $hash_senha = password_hash($senha, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO usuarios (nome, data_nasci, sexo, nome_materno, cpf, tel_cel, tel_fixo, cep, rua, casa_num, bairro, cidade, estado, email, senha) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssssssssss", $nome, $data_nasci, $sexo, $nome_materno, $cpf, $tel_cel, $tel_fixo, $cep, $rua, $casa_num, $bairro, $cidade, $estado, $email, $hash_senha);
        
        if ($stmt->execute()) {
            $success_message = "Cadastro realizado com sucesso! Você será redirecionado para a página de login em 5 segundos.";
        } else {
            $errors[] = "Erro ao cadastrar. Por favor, tente novamente.";
        }
        $stmt->close();
    }
}
include("header.html");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legendary Motorsport - Cadastro</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="cadastro.css">
</head>

<body>

    <div class="container">

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger mt-4" role="alert">
                <strong>Ocorreram os seguintes erros:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success mt-4" role="alert">
                <?= htmlspecialchars($success_message) ?>
            </div>
            <script>setTimeout(function(){ window.location.href = 'login.php'; }, 5000);</script>
        <?php endif; ?>

        <?php if (empty($success_message)): ?>
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                <div class="card">
                    <h2 class="text-center mb-4">Cadastro de Novo Usuário</h2>
                    <label>Nome Completo</label>
                    <input type="text" id="nome" name="nome" class="form-control"
                        placeholder="Digite seu nome completo" required>
                    <br>
                    <label>Data de Nascimento</label>
                    <input type="date" id="data_nasci" name="data_nasci" class="form-control" required>
                    <br>
                    <label>Sexo</label>
                    <select name="sexo" class="form-control" required>
                        <option value="">Selecione</option>
                        <option value="masculino">Masculino</option>
                        <option value="feminino">Feminino</option>
                        <option value="outro">Outro</option>
                    </select>
                    <br>
                    <label >Nome materno</label>
                    <input type="text" id="nome_materno" size="100%" name="nome_materno" class="form-control" placeholder="Nome da mãe"
                    required>
                    <br>
                    <label >CPF</label>
                    <input type="text" id="cpf" size="100%" name="cpf" class="form-control" placeholder="Digite seu CPF"
                        onblur="validarCPF()" required>
                    <br>
                    <label>Telefone Celular</label>
                    <input type="text" id="telefoneCelular" size="100%" name="tel_cel" class="form-control"
                        placeholder="(XX)XXXXXXXXX" oninput="mascaraTelefone(this)" maxlength="13">
                    <br>
                    <label>Telefone Fixo</label>
                    <input type="text" id="tel_fixo" size="100%" name="tel_fixo" class="form-control"
                        placeholder="(XX)XXXXXXXX" oninput="mascaraTelefone(this)" maxlength="12">
                    <br>
                    <label>CEP</label>
                    <input name="cep" type="text" id="cep" value="" class="form-control" placeholder="Digite o CEP"
                        size="100%" maxlength="9" onblur="pesquisacep(this.value);"/>
                    <br>
                    <label>Rua </label>
                    <input name="rua" type="text" id="rua" size="100%" class="form-control"
                        placeholder="Digite a Rua"/>
                    <br>
                    <label>Número</label>
                    <input name="casa_num" type="text" id="numero" size="100%" class="form-control"
                        placeholder="Digite o número da casa"/>
                    <br>
                    <label>Bairro</label>
                    <input name="bairro" type="text" id="bairro" size="100%" class="form-control"
                        placeholder="Digite o Bairro" />
                    <br>
                    <label>Cidade</label>
                    <input name="cidade" type="text" id="cidade" size="100%" class="form-control"
                        placeholder="Digite a Cidade" />
                    <br>    
                    <label>Estado</label>
                    <input name="estado" type="text" id="estado" size="100%" class="form-control"
                        placeholder="Digite o estado"/>
                    <br>
                    <label for="email">Login</label>
                    <input type="text" id="email" name="email" size="100%"class="form-control" 
                        placeholder="Digite seu e-mail" minlength="6" maxlength="6">
                    <br>
                    <label>Senha</label>
                    <input type="password" id="senha" name="senha"  size="100%" class="form-control" 
                        placeholder="Digite sua senha (mínimo 8 caracteres)" minlength="8" maxlength="8">
                    <br>
                    <label>Confirme sua Senha</label>
                    <input type="password" id="confirma_senha" name="confirma_senha" size="100%" class="form-control" 
                        placeholder="Confirme sua senha" minlength="8" maxlength="8">
                    <br>
                    <br>    
                    <div class="d-flex justify-content-between" >
                        <button type="submit" class="btn btn-success" value="enviar">Enviar</button>
                        <button type="reset" class="btn btn-secondary">Limpar</button>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>    
      <footer class="bg-light text-center p-3 mt-5 border-top">
    <p class="mb-0">&copy; 2025 Legendary Motorsport. Todos os direitos reservados.</p>
  </footer>
</body>
</html>

<?php      
mysqli_close($conn);
?>