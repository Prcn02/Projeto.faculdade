<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="avaliacao_formadora_1.php">
    <style>

    .container{
        background-color: lightgray;
    }

    .navbar-custom{
        align-content: center;
        text-align: center;
        background-color: orange;
    }

    .navbar-brand{
        font-family: verdana;
        font-size: 50px;
    }
    
    .nav-item{
        font-family: verdana;
        text-align: center ;
        font-size: 30px;
    }

    
    </style>
    <title>Avaliação formadora 1</title>
</head>



<body>
<nav class="navbar navbar-expand-lg navbar-custom">
    <a class="navbar-brand" href="perfil.php">Unisuam</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item active">
          <a class="nav-link" href="exercicio1.php">Exercicio 1</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="exercicio2.php">Exercicio 2</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="exercicio3.php">Exercicio 3</a>
        </li>
      </ul>
    </div>
  </nav>
    
    <div class="container">
        <h2 style="text-align: center; padding-top: 20px;">Preencha o formulário</h2>

        <form method="post" action="">
            <label for="nome">Nome:</label><br>
            <input type="text" name="nome" required><br><br>

            <label for="sobrenome">Sobrenome:</label><br>
            <input type="text" name="sobrenome" required><br><br>

            <label for="repeticoes">Número de repetições:</label><br>
            <input type="nb" name="repeticao" min="1" required><br><br>

            <input type="submit" style="background: lightgreen;" value="Enviar">
            <input type="reset" style="background: rgb(255, 1, 1);" value="Limpar">
        </form>
    
    
        <a style="text-align: center; padding-top: 20px;">
          <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nome = ($_POST['nome']);
            $sobrenome = ($_POST['sobrenome']);
            $repeticao = ($_POST['repeticao']);

            echo "<h3>Dados cadastrados:</h3>";
            echo "Nome: " . $nome . "<br>";
            echo "Sobrenome: " . $sobrenome . "<br><br>";

            for ($i = 0; $i < $repeticao; $i++){
                if ($i % 2 == 0) {
                    echo ($i + 1) . ". $nome<br>";
                } else {
                    echo ($i + 1) . ". $sobrenome<br>";
                }
            }
        }
        ?>
        </a>

  </div>
</body>
</html>




