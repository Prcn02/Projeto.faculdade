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
  <h1 style="text-align: center;">Bugatti Veyron</h1>
  <br>
  <h3 style="color: red; text-align: center;">R$10.000.000</h3>
  <br>
  <div id="meuCarrossel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#meuCarrossel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#meuCarrossel" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#meuCarrossel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="Imagens/Veyron.jpg" class="d-block w-100" alt="Primeiro slide">
        <div class="carousel-caption d-none d-md-block">
        </div>
      </div>
      <div class="carousel-item">
        <img src="Imagens/Veyron2.jpg" class="d-block w-100" alt="Segundo slide">
        <div class="carousel-caption d-none d-md-block">
        </div>
      </div>
    
      <div class="carousel-item">
        <img src="Imagens/Veyron3.jpg" class="d-block w-100" alt="Terceiro slide">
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
  <div class="car-text">O Bugatti Veyron é um dos supercarros mais icônicos e revolucionários da história automotiva, marcando um novo padrão de desempenho e engenharia desde seu lançamento em 2005. Desenvolvido pela Bugatti (uma subsidiária do Grupo Volkswagen), o Veyron foi projetado para ser o carro de produção mais rápido, potente e avançado tecnologicamente de sua época, combinando luxo extremo com desempenho inigualável.
    O coração do Veyron é seu motor W16 de 8.0 litros com quatro turbocompressores, que produz 1.001 cavalos de potência e 1.250 Nm de torque nas versões iniciais. Isso permite uma aceleração de 0 a 100 km/h em apenas 2,5 segundos e uma velocidade máxima de 407 km/h, tornando-o o primeiro carro de produção a romper a barreira dos 400 km/h. Nas versões atualizadas, como o Veyron Super Sport, a potência foi aumentada para 1.200 cv, com uma velocidade máxima recorde de 431 km/h.
  <br>
  </div>
</div>

<footer class="bg-light text-center p-3 border-top">
      <p class="mb-0">&copy; 2025 Legendary Motorsport. Todos os direitos reservados.</p>
    </footer>

</body>
</html>