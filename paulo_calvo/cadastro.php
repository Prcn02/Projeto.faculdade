<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = trim($_POST['login']);
    $senha = trim($_POST['senha']);

    if (!empty($login) && !empty($senha)) {
        $linha = $login . ',' . $senha . "\n";
        file_put_contents("usuarios.sql", $linha, FILE_APPEND);

        echo "<h3>Usuário cadastrado com sucesso!</h3>";
        echo "<a href='exercicio2.php'>Voltar</a>";
    } else {
        echo "<h3>Erro: Todos os campos são obrigatórios.</h3>";
    }
}
?>