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
  <h1 style="text-align: center;">Rolls Royce Phantom</h1>
  <br>
  <h3 style="color: red; text-align: center;">R$ 4.099.000</h3>
  <br>
  <div id="meuCarrossel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#meuCarrossel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#meuCarrossel" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#meuCarrossel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="https://images.otf3.pixelmotiondemo.com/sNIva-20240618212258.jpg" class="d-block w-100" alt="Primeiro slide">
        <div class="carousel-caption d-none d-md-block">
        </div>
      </div>
      <div class="carousel-item">
        <img src="https://i.ytimg.com/vi/DvBV6kDN4dI/hq720.jpg?sqp=-oaymwEhCK4FEIIDSFryq4qpAxMIARUAAAAAGAElAADIQj0AgKJD&rs=AOn4CLBcJrDt-_QfnHiphDfoQxJ4iTZheA" class="d-block w-100" alt="Segundo slide">
        <div class="carousel-caption d-none d-md-block">
        </div>
      </div>
    
      <div class="carousel-item">
        <img src="https://quatrorodas.abril.com.br/wp-content/uploads/2017/07/rolls-royce-phantom-17.jpg?crop=1&resize=1212,909" class="d-block w-100" alt="Terceiro slide">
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
  <div class="car-text">O Rolls-Royce Phantom é o ápice do luxo automotivo, projetado para oferecer uma experiência inigualável de conforto, exclusividade e sofisticação. Desde sua introdução em 1925, o Phantom se consolidou como símbolo de prestígio, sendo atualizado ao longo das gerações com tecnologia e design de ponta, sem perder sua essência clássica.

    A versão mais recente do Phantom, lançada em 2017, é construída sobre uma plataforma totalmente nova chamada “Architecture of Luxury”, feita de alumínio para maior leveza e rigidez. Ele é equipado com um motor V12 biturbo de 6.75 litros, que gera 571 cavalos de potência e 900 Nm de torque, proporcionando uma condução incrivelmente suave e silenciosa. Apesar de seu tamanho imponente, o Phantom é conhecido por sua direção refinada e pela capacidade de oferecer uma experiência de viagem quase isolada do mundo exterior, graças ao uso extensivo de materiais de isolamento acústico.
  <br>
  </div>
</div>

<footer class="bg-light text-center p-3 border-top">
      <p class="mb-0">&copy; 2025 Legendary Motorsport. Todos os direitos reservados.</p>
    </footer>

</body>
</html>

