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
        <h2 style="text-align: center; padding-top: 20px;">Faça seu login</h2>


      <form method="POST" action="cadastro.php">
          <label for="login">Login:</label><br>
          <input type="email" name="login" id="login" required><br><br>

          <label for="senha">Senha:</label><br>
          <input type="password" name="senha" id="senha" required><br><br>

              <input type="submit" style="background: lightgreen;" value="Cadastrar">
          </form>

    </div>






</body>
</html>