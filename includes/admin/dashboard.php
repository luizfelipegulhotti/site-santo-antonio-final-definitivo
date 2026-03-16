<?php
require_once '../includes/admin_check.php';
require_once '../models/Usuario.php';

$usuario = new Usuario();
$usuarios = $usuario->listarTodos();

// Contar estatísticas
$total_usuarios = count($usuarios);
$usuarios_ativos = count(array_filter($usuarios, function($u) { return $u['ativo'] == 1; }));
$admins = count(array_filter($usuarios, function($u) { return $u['tipo_usuario'] == 'admin'; }));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - Paróquia Santo Antonio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
        }
        .sidebar-brand {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid rgba(255,255,255,0.2);
        }
        .sidebar-menu {
            list-style: none;
            padding: 0;
        }
        .sidebar-menu li {
            margin-bottom: 10px;
        }
        .sidebar-menu a {
            color: white;
            text-decoration: none;
            padding: 12px 15px;
            display: block;
            border-radius: 10px;
            transition: all 0.3s;
        }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: rgba(255,255,255,0.2);
        }
        .main-content {
            padding: 30px;
        }
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .stats-card .icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }
        .stats-card h3 {
            font-size: 32px;
            font-weight: 700;
            margin: 10px 0;
        }
        .stats-card p {
            color: #666;
            margin: 0;
        }
        .table-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .badge-admin {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="sidebar-brand">
                    <i class="bi bi-church me-2"></i>Paróquia Admin
                </div>
                <ul class="sidebar-menu">
                    <li>
                        <a href="dashboard.php" class="active">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="usuarios.php">
                            <i class="bi bi-people me-2"></i>Usuários
                        </a>
                    </li>
                    <li>
                        <a href="eventos.php">
                            <i class="bi bi-calendar-event me-2"></i>Eventos
                        </a>
                    </li>
                    <li>
                        <a href="agendamentos.php">
                            <i class="bi bi-clock me-2"></i>Agendamentos
                        </a>
                    </li>
                    <li>
                        <a href="../index.php">
                            <i class="bi bi-house me-2"></i>Ver Site
                        </a>
                    </li>
                    <li>
                        <a href="../logout.php">
                            <i class="bi bi-box-arrow-right me-2"></i>Sair
                        </a>
                    </li>
                </ul>
                
                <div style="position: absolute; bottom: 20px; left: 20px; right: 20px;">
                    <div class="user-avatar"><?php echo strtoupper(substr($admin_logado['nome'], 0, 2)); ?></div>
                    <div class="mt-2">
                        <strong><?php echo htmlspecialchars($admin_logado['nome']); ?></strong>
                        <br>
                        <small><?php echo htmlspecialchars($admin_logado['email']); ?></small>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Dashboard</h2>
                    <div>
                        <span class="text-muted"><?php echo date('d/m/Y H:i'); ?></span>
                    </div>
                </div>
                
                <!-- Statistics Cards -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="stats-card">
                            <div class="icon" style="background: #e3f2fd; color: #2196f3;">
                                <i class="bi bi-people"></i>
                            </div>
                            <h3><?php echo $total_usuarios; ?></h3>
                            <p>Total de Usuários</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card">
                            <div class="icon" style="background: #e8f5e9; color: #4caf50;">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <h3><?php echo $usuarios_ativos; ?></h3>
                            <p>Usuários Ativos</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card">
                            <div class="icon" style="background: #f3e5f5; color: #9c27b0;">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <h3><?php echo $admins; ?></h3>
                            <p>Administradores</p>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Users Table -->
                <div class="table-card">
                    <h4 class="mb-4">Usuários Recentes</h4>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Usuário</th>
                                    <th>Email</th>
                                    <th>Tipo</th>
                                    <th>Status</th>
                                    <th>Data de Cadastro</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($usuarios, 0, 10) as $user): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar me-2">
                                                <?php echo strtoupper(substr($user['nome'], 0, 2)); ?>
                                            </div>
                                            <?php echo htmlspecialchars($user['nome']); ?>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td>
                                        <?php if ($user['tipo_usuario'] === 'admin'): ?>
                                            <span class="badge badge-admin">Admin</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Usuário</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($user['ativo']): ?>
                                            <span class="badge bg-success">Ativo</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Inativo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($user['data_criacao'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>