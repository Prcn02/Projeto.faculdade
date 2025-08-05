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
  <h1 style="text-align: center;">Audi R8 Spyder</h1>
  <br>
  <h3 style="color: red; text-align: center;">R$ 1.549.000</h3>
  <br>
  <div id="meuCarrossel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#meuCarrossel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#meuCarrossel" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#meuCarrossel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="https://forbes.com.br/wp-content/uploads/2022/09/4_Life_Audi-R8-Spyder-V10.jpg" class="d-block w-100" alt="Primeiro slide">
        <div class="carousel-caption d-none d-md-block">
        </div>
      </div>
      <div class="carousel-item">
        <img src="https://directimports.com.br/wp-content/uploads/2023/05/audi-r8-spyder-v10-performance-2023-12.webp" class="d-block w-100" alt="Segundo slide">
        <div class="carousel-caption d-none d-md-block">
        </div>
      </div>
    
      <div class="carousel-item">
        <img src="https://media.wired.com/photos/59268000cfe0d93c474306d1/master/pass/AUDI_R8-spyder-TA.jpg" class="d-block w-100" alt="Terceiro slide">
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
  <div class="car-text">O Audi R8 Spyder 2022 é um conversível esportivo de alta performance, equipado com motor V10 e tração integral Quattro, proporcionando uma experiência de direção poderosa e responsiva. Ele oferece até 602 cv, acelera de 0 a 100 km/h em cerca de 3,3 segundos e possui um design elegante e aerodinâmico com linhas marcantes. O interior é luxuoso e centrado no motorista, com tecnologia avançada, como o painel Audi Virtual Cockpit. A capota retrátil é acionada eletricamente, permitindo uma transição suave entre o estilo coupé e o roadster.
  <br>
  <br>
  </div>
</div>

<footer class="bg-light text-center p-3 border-top">
      <p class="mb-0">&copy; 2025 Legendary Motorsport. Todos os direitos reservados.</p>
    </footer>

</body>
</html>

