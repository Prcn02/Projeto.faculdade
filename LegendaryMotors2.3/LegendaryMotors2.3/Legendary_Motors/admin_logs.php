<?php
session_start();

// Verificar se o usuário está logado e é admin
if (!isset($_SESSION["id"]) || $_SESSION["tipo"] !== "admin") {
    header("Location: login.php");
    exit;
}

// Incluir conexão com banco de dados
include 'database.php';

// Processar filtros
$filtro_nome = isset($_GET['filtro_nome']) ? trim($_GET['filtro_nome']) : '';
$filtro_cpf = isset($_GET['filtro_cpf']) ? trim($_GET['filtro_cpf']) : '';
$filtro_acao = isset($_GET['filtro_acao']) ? $_GET['filtro_acao'] : '';
$filtro_data_inicio = isset($_GET['data_inicio']) ? $_GET['data_inicio'] : '';
$filtro_data_fim = isset($_GET['data_fim']) ? $_GET['data_fim'] : '';

// Construir query com filtros
$where_conditions = [];
$params = [];
$param_types = '';

if (!empty($filtro_nome)) {
    $where_conditions[] = "nome_usuario LIKE ?";
    $params[] = "%$filtro_nome%";
    $param_types .= 's';
}

if (!empty($filtro_cpf)) {
    $where_conditions[] = "cpf_usuario LIKE ?";
    $params[] = "%$filtro_cpf%";
    $param_types .= 's';
}

if (!empty($filtro_acao)) {
    $where_conditions[] = "acao = ?";
    $params[] = $filtro_acao;
    $param_types .= 's';
}

if (!empty($filtro_data_inicio)) {
    $where_conditions[] = "DATE(data_hora) >= ?";
    $params[] = $filtro_data_inicio;
    $param_types .= 's';
}

if (!empty($filtro_data_fim)) {
    $where_conditions[] = "DATE(data_hora) <= ?";
    $params[] = $filtro_data_fim;
    $param_types .= 's';
}

$where_clause = '';
if (!empty($where_conditions)) {
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
}

// Query principal
$query = "SELECT * FROM logs_autenticacao $where_clause ORDER BY data_hora DESC LIMIT 1000";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($param_types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Contar total de registros
$count_query = "SELECT COUNT(*) as total FROM logs_autenticacao $where_clause";
$count_stmt = $conn->prepare($count_query);
if (!empty($params)) {
    $count_stmt->bind_param($param_types, ...$params);
}
$count_stmt->execute();
$total_registros = $count_stmt->get_result()->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Logs de Autenticação - Legendary Motorsport</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="logs.css" rel="stylesheet">
    <style>
        .status-sucesso { color: #28a745; }
        .status-falha { color: #dc3545; }
        .acao-login { background-color: #d4edda; }
        .acao-logout { background-color: #f8d7da; }
        .acao-tentativa_falha { background-color: #fff3cd; }
        .filtro-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .table-responsive {
            max-height: 600px;
            overflow-y: auto;
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="admin.php">
                <i class="fas fa-arrow-left"></i> Voltar ao Painel
            </a>
            <div class="navbar-nav ms-auto">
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
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1><i class="fas fa-history"></i> Logs de Autenticação</h1>
                    <div class="badge bg-primary fs-6">
                        <i class="fas fa-database"></i> <?= number_format($total_registros) ?> registros
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtros -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card filtro-card">
                    <div class="card-header">
                        <h5><i class="fas fa-filter"></i> Filtros de Busca</h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-3">
                                <label for="filtro_nome" class="form-label">Nome do Usuário</label>
                                <input type="text" class="form-control" id="filtro_nome" name="filtro_nome" 
                                       value="<?= htmlspecialchars($filtro_nome) ?>" placeholder="Digite o nome...">
                            </div>
                            <div class="col-md-3">
                                <label for="filtro_cpf" class="form-label">CPF</label>
                                <input type="text" class="form-control" id="filtro_cpf" name="filtro_cpf" 
                                       value="<?= htmlspecialchars($filtro_cpf) ?>" placeholder="Digite o CPF...">
                            </div>
                            <div class="col-md-2">
                                <label for="filtro_acao" class="form-label">Ação</label>
                                <select class="form-select" id="filtro_acao" name="filtro_acao">
                                    <option value="">Todas</option>
                                    <option value="login" <?= $filtro_acao === 'login' ? 'selected' : '' ?>>Login</option>
                                    <option value="logout" <?= $filtro_acao === 'logout' ? 'selected' : '' ?>>Logout</option>
                                    <option value="tentativa_falha" <?= $filtro_acao === 'tentativa_falha' ? 'selected' : '' ?>>Tentativa Falha</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="data_inicio" class="form-label">Data Início</label>
                                <input type="date" class="form-control" id="data_inicio" name="data_inicio" 
                                       value="<?= htmlspecialchars($filtro_data_inicio) ?>">
                            </div>
                            <div class="col-md-2">
                                <label for="data_fim" class="form-label">Data Fim</label>
                                <input type="date" class="form-control" id="data_fim" name="data_fim" 
                                       value="<?= htmlspecialchars($filtro_data_fim) ?>">
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-light me-2">
                                    <i class="fas fa-search"></i> Buscar
                                </button>
                                <a href="admin_logs.php" class="btn btn-outline-light">
                                    <i class="fas fa-times"></i> Limpar Filtros
                                </a>
                                <button type="button" class="btn btn-outline-light float-end" onclick="exportarCSV()">
                                    <i class="fas fa-download"></i> Exportar CSV
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabela de Logs -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-table"></i> Histórico de Autenticação</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tabelaLogs">
                                <thead class="table-dark">
                                    <tr>
                                        <th><i class="fas fa-calendar"></i> Data/Hora</th>
                                        <th><i class="fas fa-user"></i> Nome do Usuário</th>
                                        <th><i class="fas fa-id-card"></i> CPF</th>
                                        <th><i class="fas fa-sign-in-alt"></i> Ação</th>
                                        <th><i class="fas fa-check-circle"></i> Status</th>
                                        <th><i class="fas fa-network-wired"></i> IP</th>
                                        <th><i class="fas fa-info-circle"></i> Detalhes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($result->num_rows > 0): ?>
                                        <?php while ($row = $result->fetch_assoc()): ?>
                                            <tr class="acao-<?= $row['acao'] ?>">
                                                <td>
                                                    <i class="fas fa-clock"></i>
                                                    <?= date('d/m/Y H:i:s', strtotime($row['data_hora'])) ?>
                                                </td>
                                                <td>
                                                    <i class="fas fa-user"></i>
                                                    <?= htmlspecialchars($row['nome_usuario']) ?>
                                                </td>
                                                <td>
                                                    <i class="fas fa-id-card"></i>
                                                    <?= htmlspecialchars($row['cpf_usuario']) ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    $acao_icon = '';
                                                    $acao_text = '';
                                                    switch ($row['acao']) {
                                                        case 'login':
                                                            $acao_icon = 'fas fa-sign-in-alt';
                                                            $acao_text = 'Login';
                                                            break;
                                                        case 'logout':
                                                            $acao_icon = 'fas fa-sign-out-alt';
                                                            $acao_text = 'Logout';
                                                            break;
                                                        case 'tentativa_falha':
                                                            $acao_icon = 'fas fa-exclamation-triangle';
                                                            $acao_text = 'Tentativa Falha';
                                                            break;
                                                    }
                                                    ?>
                                                    <i class="<?= $acao_icon ?>"></i>
                                                    <?= $acao_text ?>
                                                </td>
                                                <td>
                                                    <span class="badge <?= $row['status'] === 'sucesso' ? 'bg-success' : 'bg-danger' ?>">
                                                        <i class="fas <?= $row['status'] === 'sucesso' ? 'fa-check' : 'fa-times' ?>"></i>
                                                        <?= ucfirst($row['status']) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <i class="fas fa-network-wired"></i>
                                                    <?= htmlspecialchars($row['ip_address'] ?? 'N/A') ?>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-outline-info" 
                                                            onclick="mostrarDetalhes(<?= htmlspecialchars(json_encode($row)) ?>)">
                                                        <i class="fas fa-eye"></i> Ver
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">
                                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                                <br>Nenhum log encontrado com os filtros aplicados.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Detalhes -->
    <div class="modal fade" id="modalDetalhes" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-info-circle"></i> Detalhes do Log</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modalDetalhesBody">
                    <!-- Conteúdo será preenchido via JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center p-3 mt-5">
        <p class="mb-0">&copy; 2025 Legendary Motorsport. Sistema de Logs de Autenticação.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Inicializar DataTable
            $('#tabelaLogs').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json'
                },
                pageLength: 25,
                order: [[0, 'desc']],
                responsive: true
            });

            // Máscara para CPF
            $('#filtro_cpf').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');
                if (value.length <= 11) {
                    value = value.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
                    $(this).val(value);
                }
            });
        });

        function mostrarDetalhes(log) {
            const modalBody = document.getElementById('modalDetalhesBody');
            const dataHora = new Date(log.data_hora).toLocaleString('pt-BR');
            
            modalBody.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fas fa-user"></i> Informações do Usuário</h6>
                        <p><strong>Nome:</strong> ${log.nome_usuario}</p>
                        <p><strong>CPF:</strong> ${log.cpf_usuario}</p>
                        <p><strong>ID do Usuário:</strong> ${log.usuario_id}</p>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fas fa-clock"></i> Informações da Sessão</h6>
                        <p><strong>Data/Hora:</strong> ${dataHora}</p>
                        <p><strong>Ação:</strong> ${log.acao}</p>
                        <p><strong>Status:</strong> <span class="badge ${log.status === 'sucesso' ? 'bg-success' : 'bg-danger'}">${log.status}</span></p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-12">
                        <h6><i class="fas fa-network-wired"></i> Informações Técnicas</h6>
                        <p><strong>Endereço IP:</strong> ${log.ip_address || 'N/A'}</p>
                        <p><strong>User Agent:</strong></p>
                        <div class="bg-light p-2 rounded">
                            <small>${log.user_agent || 'N/A'}</small>
                        </div>
                    </div>
                </div>
            `;
            
            new bootstrap.Modal(document.getElementById('modalDetalhes')).show();
        }

        function exportarCSV() {
            // Implementar exportação CSV
            alert('Funcionalidade de exportação será implementada em breve!');
        }
    </script>
</body>
</html> 