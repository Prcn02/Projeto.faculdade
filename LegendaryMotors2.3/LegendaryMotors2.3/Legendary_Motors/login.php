<?php
include("header.html");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include("database.php");
    include("auth.php");

    $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
    $senha = filter_input(INPUT_POST, "senha", FILTER_SANITIZE_SPECIAL_CHARS);

    $stmt = $conn->prepare("SELECT id, nome, senha, tipo, cpf FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $nome, $senha_hash, $tipo, $cpf);
        $stmt->fetch();

        if (password_verify($senha, $senha_hash)) {
            $_SESSION["id"] = $id;
            $_SESSION["nome"] = $nome;
            $_SESSION["email"] = $email;
            $_SESSION["tipo"] = $tipo;
            $_SESSION["cpf"] = $cpf;

            // Registrar log de login bem-sucedido
            registrarLogAutenticacao($id, $nome, $cpf, 'login', 'sucesso');

            // Redirecionar baseado no tipo de usuário
            switch ($tipo) {
                case 'admin':
                    header("Location:admin.php");
                    break;
                case 'cliente':
                default:
                    header("Location:cliente.php");
                    break;
            }
            exit;
        } else {
            // Registrar log de tentativa falha
            registrarLogAutenticacao(0, 'Usuário Desconhecido', 'N/A', 'tentativa_falha', 'falha');
            $erro = "Senha incorreta.";
        }
    } else {
        // Registrar log de tentativa falha
        registrarLogAutenticacao(0, 'Usuário Desconhecido', 'N/A', 'tentativa_falha', 'falha');
        $erro = "Usuário não encontrado.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Legendary Motorsport - Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="login.css">
</head>
<body>
  <div class="container mt-5">
    <div class="card p-4 shadow-sm">
      <h2 class="text-center mb-4">Login</h2>
      <form method="post" action="login.php">
        <div class="form-group mb-3">
          <label for="login">Login</label>
          <input type="text" id="login" name="email" class="form-control" required placeholder="Digite seu Login" minlength="6" maxlength="6">
        </div>
        <div class="form-group mb-3">
          <label for="senha">Senha</label>
          <input type="password" id="senha" name="senha" class="form-control" required placeholder="Digite sua senha" minlength="8" maxlength="8">
        </div>
        <div class="d-flex justify-content-between mb-3">
          <button type="submit" name="login" class="btn btn-primary">Entrar</button>
          <button type="reset" class="btn btn-secondary">Limpar</button>
        </div>

        <?php if (isset($erro)) : ?>
          <div class="alert alert-danger" role="alert">
            <?= $erro ?>
          </div>
        <?php endif; ?>

        <p class="text-center">Não tem uma conta? <a href="cadastro.php">Cadastre-se</a></p>
        <p class="text-center"><a href="esqueci.php">Esqueceu sua senha?</a></p>
      </form>
    </div>
  </div>

  <footer class="bg-light text-center p-3 mt-5 border-top">
    <p class="mb-0">&copy; 2025 Legendary Motorsport. Todos os direitos reservados.</p>
  </footer>
</body>
</html>
