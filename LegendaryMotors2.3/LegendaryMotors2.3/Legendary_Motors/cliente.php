<?php
session_start();

if (!isset($_SESSION["id"]) || $_SESSION["tipo"] !== "cliente") {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Área do Cliente - Legendary Motorsport</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
      <a class="navbar-brand" href="#">
        <i class="fas fa-car"></i> Legendary Motorsport
      </a>
      <div class="navbar-nav ms-auto">
        <a href="index.php" class="nav-link me-3">
          <i class="fas fa-home"></i> Página Inicial
        </a>
        <span class="navbar-text me-3">
          <i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION["nome"]) ?>
        </span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">
          <i class="fas fa-sign-out-alt"></i> Sair
        </a>
      </div>
    </div>
  </nav>

  <div class="container mt-4">
    <!-- Breadcrumb Navigation -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="index.php" class="text-decoration-none">
                    <i class="fas fa-home"></i> Página Inicial
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                <i class="fas fa-user"></i> Área do Cliente
            </li>
        </ol>
    </nav>

    <div class="row">
      <div class="col-12">
        <h1 class="mb-4">
          <i class="fas fa-user"></i> Bem-vindo, <?= htmlspecialchars($_SESSION["nome"]) ?>!
        </h1>
      </div>
    </div>

    <div class="row">
      <!-- Informações do Cliente -->
      <div class="col-md-4 mb-4">
        <div class="card">
          <div class="card-header">
            <h5><i class="fas fa-user-circle"></i> Meu Perfil</h5>
          </div>
          <div class="card-body">
            <p><strong>Nome:</strong> <?= htmlspecialchars($_SESSION["nome"]) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($_SESSION["email"]) ?></p>
            <p><strong>Tipo:</strong> Cliente</p>
            <a href="#" class="btn btn-primary btn-sm">
              <i class="fas fa-edit"></i> Editar Perfil
            </a>
          </div>
        </div>
      </div>

      <!-- Estatísticas do Cliente -->
      <div class="col-md-8 mb-4">
        <div class="row">
          <div class="col-md-4 mb-3">
            <div class="card bg-primary text-white">
              <div class="card-body text-center">
                <i class="fas fa-car fa-2x mb-2"></i>
                <h4>0</h4>
                <p class="mb-0">Veículos Comprados</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="card bg-success text-white">
              <div class="card-body text-center">
                <i class="fas fa-eye fa-2x mb-2"></i>
                <h4>5</h4>
                <p class="mb-0">Veículos Visualizados</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="card bg-info text-white">
              <div class="card-body text-center">
                <i class="fas fa-heart fa-2x mb-2"></i>
                <h4>3</h4>
                <p class="mb-0">Favoritos</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <!-- Ações do Cliente -->
      <div class="col-md-6 mb-4">
        <div class="card">
          <div class="card-header">
            <h5><i class="fas fa-car"></i> Explorar Veículos</h5>
          </div>
          <div class="card-body">
            <div class="list-group">
              <a href="index.php" class="list-group-item list-group-item-action">
                <i class="fas fa-home"></i> Página Inicial
              </a>
              <a href="#" class="list-group-item list-group-item-action">
                <i class="fas fa-search"></i> Buscar Veículos
              </a>
              <a href="#" class="list-group-item list-group-item-action">
                <i class="fas fa-heart"></i> Meus Favoritos
              </a>
              <a href="#" class="list-group-item list-group-item-action">
                <i class="fas fa-history"></i> Histórico de Visualizações
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 mb-4">
        <div class="card">
          <div class="card-header">
            <h5><i class="fas fa-cog"></i> Minha Conta</h5>
          </div>
          <div class="card-body">
            <div class="list-group">
              <a href="#" class="list-group-item list-group-item-action">
                <i class="fas fa-user-edit"></i> Editar Dados Pessoais
              </a>
              <a href="#" class="list-group-item list-group-item-action">
                <i class="fas fa-lock"></i> Alterar Senha
              </a>
              <a href="#" class="list-group-item list-group-item-action">
                <i class="fas fa-bell"></i> Notificações
              </a>
              <a href="#" class="list-group-item list-group-item-action">
                <i class="fas fa-question-circle"></i> Suporte
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Veículos em Destaque -->
    <div class="row">
      <div class="col-12 mb-4">
        <div class="card">
          <div class="card-header">
            <h5><i class="fas fa-star"></i> Veículos em Destaque</h5>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-4 mb-3">
                <div class="card h-100">
                  <img src="images/logo.jpg" class="card-img-top" alt="Ferrari 488">
                  <div class="card-body">
                    <h6 class="card-title">Ferrari 488</h6>
                    <p class="card-text">Superesportivo italiano com design deslumbrante.</p>
                    <a href="488.php" class="btn btn-primary btn-sm">Ver Detalhes</a>
                  </div>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="card h-100">
                  <img src="images/logo.jpg" class="card-img-top" alt="Porsche 918">
                  <div class="card-body">
                    <h6 class="card-title">Porsche 918</h6>
                    <p class="card-text">Híbrido de alta performance alemão.</p>
                    <a href="918.php" class="btn btn-primary btn-sm">Ver Detalhes</a>
                  </div>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="card h-100">
                  <img src="images/logo.jpg" class="card-img-top" alt="Lamborghini Huracan">
                  <div class="card-body">
                    <h6 class="card-title">Lamborghini Huracan</h6>
                    <p class="card-text">Esportivo italiano com motor V10.</p>
                    <a href="huracan.php" class="btn btn-primary btn-sm">Ver Detalhes</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Atividades Recentes -->
    <div class="row">
      <div class="col-12 mb-4">
        <div class="card">
          <div class="card-header">
            <h5><i class="fas fa-clock"></i> Atividades Recentes</h5>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>Data</th>
                    <th>Atividade</th>
                    <th>Veículo</th>
                    <th>Ação</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>15/01/2025</td>
                    <td>Visualizou</td>
                    <td>Ferrari 488</td>
                    <td><a href="488.php" class="btn btn-sm btn-outline-primary">Ver Novamente</a></td>
                  </tr>
                  <tr>
                    <td>14/01/2025</td>
                    <td>Adicionou aos Favoritos</td>
                    <td>Porsche 918</td>
                    <td><a href="918.php" class="btn btn-sm btn-outline-primary">Ver Detalhes</a></td>
                  </tr>
                  <tr>
                    <td>13/01/2025</td>
                    <td>Visualizou</td>
                    <td>Lamborghini Huracan</td>
                    <td><a href="huracan.php" class="btn btn-sm btn-outline-primary">Ver Novamente</a></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <footer class="bg-success text-white text-center p-3 mt-5">
    <p class="mb-0">&copy; 2025 Legendary Motorsport. Área do Cliente.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
