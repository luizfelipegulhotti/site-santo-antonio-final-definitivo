<?php
/**
 * Arquivo para verificar autenticação
 * Incluir no início das páginas que requerem login
 */
require_once __DIR__ . '/../controllers/AuthController.php';

$auth = new AuthController();

// Verificar se está autenticado
if (!$auth->verificarAutenticacao()) {
    header('Location: login.php');
    exit();
}

// Definir variáveis globais do usuário
$usuario_logado = [
    'id' => $_SESSION['usuario_id'],
    'nome' => $_SESSION['nome'],
    'email' => $_SESSION['email'],
    'tipo' => $_SESSION['tipo_usuario']
];
?> 