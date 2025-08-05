<?php
session_start();

// Verificar se o usuário está logado e é admin
if (!isset($_SESSION["id"]) || $_SESSION["tipo"] !== "admin") {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Administrativo - Legendary Motorsport</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-car"></i> Legendary Motorsport - Admin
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
                    <i class="fas fa-cogs"></i> Painel Administrativo
                </li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">
                    <i class="fas fa-cogs"></i> Painel Administrativo
                </h1>
            </div>
        </div>

        <div class="row">
            <!-- Estatísticas -->
            <div class="col-md-3 mb-4">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="card-title">Usuários</h4>
                                <h2>150</h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="card-title">Vendas</h4>
                                <h2>25</h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-chart-line fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="card-title">Veículos</h4>
                                <h2>45</h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-car fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="card-title">Relatórios</h4>
                                <h2>12</h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-file-alt fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Ações Administrativas -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-user-cog"></i> Gerenciamento de Usuários</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-user-plus"></i> Adicionar Novo Usuário
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-user-edit"></i> Editar Usuários
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-user-shield"></i> Gerenciar Permissões
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-user-times"></i> Remover Usuários
                            </a>
                            <a href="admin_logs.php" class="list-group-item list-group-item-action">
                                <i class="fas fa-history"></i> Logs de Autenticação
                            </a>
                            <a href="setup_logs.php" class="list-group-item list-group-item-action">
                                <i class="fas fa-cog"></i> Configurar Logs
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-car"></i> Gerenciamento de Veículos</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-plus"></i> Adicionar Novo Veículo
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-edit"></i> Editar Veículos
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-images"></i> Gerenciar Imagens
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-trash"></i> Remover Veículos
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Relatórios e Configurações -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-bar"></i> Relatórios</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-chart-pie"></i> Relatório de Vendas
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-users"></i> Relatório de Usuários
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-car"></i> Relatório de Veículos
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-download"></i> Exportar Dados
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-cog"></i> Configurações do Sistema</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-database"></i> Backup do Banco
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-shield-alt"></i> Configurações de Segurança
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-bell"></i> Notificações
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-palette"></i> Personalização
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center p-3 mt-5">
        <p class="mb-0">&copy; 2025 Legendary Motorsport. Painel Administrativo.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 