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
  <h1 style="text-align: center;">Lamborghini Huracan</h1>
  <br>
  <h3 style="color: red; text-align: center;">R$ 4.300.000</h3>
  <br>
  <div id="meuCarrossel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#meuCarrossel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#meuCarrossel" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#meuCarrossel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="https://www.motortrend.com/uploads/sites/5/2020/05/2021-Lamborghini-Huracan-Evo-RWD-Spyder-7.jpg" class="d-block w-100" alt="Primeiro slide">
        <div class="carousel-caption d-none d-md-block">
        </div>
      </div>
      <div class="carousel-item">
        <img src="https://res.cloudinary.com/unix-center/image/upload/c_limit,dpr_3.0,f_auto,fl_progressive,g_center,h_580,q_75,w_906/mhkkhz8qe34ruhsi4xgq.jpg" class="d-block w-100" alt="Segundo slide">
        <div class="carousel-caption d-none d-md-block">
        </div>
      </div>
    
      <div class="carousel-item">
        <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEinNWET-Fk5xkZsNhlCZ9wCtohmHxJsHxSWQLynoRPdjBRbqa7nvBgT6HD_OiaIxQhXrLZxFMoF8jU-T49sjc1TcqyRP_nDPpCDLyeH3ZbJJgM6UgzXKOfpH45mkED-aKV_27e50bKJhDy1/s1600-rw/Lamborghini-Huracan+(7).jpg" class="d-block w-100" alt="Terceiro slide">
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
    A Lamborghini Huracán é um supercarro esportivo de luxo, projetado para alto desempenho e estilo inconfundível. Lançada em 2014 como sucessora do Gallardo, possui design aerodinâmico arrojado, linhas marcantes e uso extensivo de fibra de carbono e alumínio para reduzir peso e aumentar a eficiência.
    Equipada com um motor V10 naturalmente aspirado, disponível em versões que variam entre 610 cv e 640 cv, a Huracán alcança velocidades superiores a 325 km/h e acelera de 0 a 100 km/h em cerca de 3 segundos. Oferece tração integral ou traseira, com suspensão ajustável e modos de condução que maximizam o desempenho em diferentes condições.
  <br>
  </div>
</div>

<footer class="bg-light text-center p-3 border-top">
      <p class="mb-0">&copy; 2025 Legendary Motorsport. Todos os direitos reservados.</p>
    </footer>

</body>
</html>

