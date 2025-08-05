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
        <h2 style="text-align: center; padding-top: 20px;">Calcule a Massa</h2>

        <form method="post" action="">
            <label for="massa">Massa:</label><br>
            <input type="number" name="massa" required><br><br>

            <label for="volume">Volume:</label><br>
            <input type="number" name="volume" required><br><br>
            
            <input type="submit" style="background: lightgreen;" value="Enviar">
        </form>
    

    <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
          $massa = floatval($_POST["massa"]);
          $volume = floatval($_POST["volume"]);

          if ($volume != 0) {
              $densidade = $massa / $volume;
              echo "<h3>Resultado:</h3>";
              echo "Densidade = " . round($densidade, 2) . " g/cm³";
          } else {
              echo "<h3 style='color: red;'>Erro: volume não pode ser zero.</h3>";
          }
      }
    ?>

  </div>

</body>
</html>