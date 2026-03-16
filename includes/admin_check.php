<?php
/**
 * Arquivo para verificar se usuário é admin
 * Incluir no início das páginas administrativas
 */
require_once __DIR__ . '/../controllers/AuthController.php';

$auth = new AuthController();

// Verificar se está autenticado e é admin
if (!$auth->verificarAdmin()) {
    header('Location: ../login.php');
    exit();
}

// Definir variáveis globais do admin
$admin_logado = [
    'id' => $_SESSION['usuario_id'],
    'nome' => $_SESSION['nome'],
    'email' => $_SESSION['email']
];
?>