<?php
  include("header.html");
?>
<!DOCTYPE html>
<html lang="pt-Br">
  <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Legendary Motorsport</title>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
      <link rel="stylesheet" href="carros.css">
  </head>
<body>
<div class="container">
  <br>
  <h1 style="text-align: center;">Mercedes-AMG ONE</h1>
  <br>
  <h3 style="color: red; text-align: center;">R$17.000.000</h3>
  <br>
  <div id="meuCarrossel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#meuCarrossel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#meuCarrossel" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#meuCarrossel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="https://p.turbosquid.com/ts-thumb/kC/KQTAwI/Zv/mercedesbenz_amg_one_2023_0000/jpg/1658737280/600x600/fit_q87/81c4a5b2cab0aad84554df189019e36605e4ff03/mercedesbenz_amg_one_2023_0000.jpg" class="d-block w-100" alt="Primeiro slide">
        <div class="carousel-caption d-none d-md-block">
        </div>
      </div>
      <div class="carousel-item">
        <img src="https://cdn.motor1.com/images/mgl/pbbepW/s1/mercedes-amg-one-production.webp" class="d-block w-100" alt="Segundo slide">
        <div class="carousel-caption d-none d-md-block">
        </div>
      </div>
    
      <div class="carousel-item">
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/3b/Mercedes-AMG_One_at_the_2022_Goodwood_Festival_of_Speed.jpg/800px-Mercedes-AMG_One_at_the_2022_Goodwood_Festival_of_Speed.jpg" class="d-block w-100" alt="Terceiro slide">
        <div class="carousel-caption d-none d-md-block">
        </div>
      </div>
    </div>
    
    <button class="carousel-control-prev" type="button" data-bs-target="#meuCarrossel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#meuCarrossel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden"></span>
    </button>  
  </div>
  <br>
  <a class="btn btn-success d-flex justify-content-center" style="font-size: 50px; background-color:darkred">Reservar</a>
  <br>
  <h1 style="padding: 20px;">Descrição</h1>
  <div class="car-text">
    O Mercedes-AMG ONE é um hipercarro híbrido de produção limitada, inspirado na tecnologia de Fórmula 1. Ele combina um motor V6 turbo de 1.6L com quatro motores elétricos, gerando mais de 1.000 cv e alcançando uma velocidade máxima de 350 km/h. Com aceleração de 0 a 100 km/h em cerca de 2,7 segundos, oferece desempenho extremo e aerodinâmica avançada. O interior é minimalista e focado no motorista, incorporando elementos de corrida. Essa máquina exclusiva traz tecnologia de ponta e engenharia de precisão, proporcionando uma experiência de direção única.
  <br>
  <br>
  </div>
</div>

<footer class="bg-light text-center p-3 border-top">
      <p class="mb-0">&copy; 2025 Legendary Motorsport. Todos os direitos reservados.</p>
    </footer>

</body>
</html>

