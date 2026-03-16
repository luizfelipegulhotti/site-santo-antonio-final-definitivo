<?php
require_once 'controllers/AuthController.php';

$auth = new AuthController();

// Se já estiver logado, redirecionar
if ($auth->verificarAutenticacao()) {
    $redirect = $_SESSION['tipo_usuario'] === 'admin' ? 'admin/dashboard.php' : 'index.php';
    header("Location: $redirect");
    exit();
}

$erros = [];
$sucesso = '';

// Processar cadastro
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cadastrar'])) {
    $dados = [
        'nome' => filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
        'email' => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
        'senha' => $_POST['senha'],
        'confirmar_senha' => $_POST['confirmar_senha']
    ];
    
    $resultado = $auth->registrar($dados);
    
    if ($resultado['sucesso']) {
        header("Location: login.php?cadastro=sucesso");
        exit();
    } else {
        $erros = $resultado['erros'];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Paróquia Santo Antonio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px 0;
        }
        .cadastro-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            max-width: 500px;
            width: 100%;
            padding: 50px 40px;
        }
        .cadastro-title {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
            text-align: center;
        }
        .cadastro-subtitle {
            color: #666;
            margin-bottom: 30px;
            text-align: center;
        }
        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-cadastrar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: transform 0.3s;
        }
        .btn-cadastrar:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
        .password-strength {
            height: 5px;
            border-radius: 5px;
            margin-top: 5px;
            background: #e0e0e0;
            transition: all 0.3s;
        }
        .password-strength.weak { background: #dc3545; width: 33%; }
        .password-strength.medium { background: #ffc107; width: 66%; }
        .password-strength.strong { background: #28a745; width: 100%; }
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="cadastro-container">
        <h2 class="cadastro-title">Criar Conta</h2>
        <p class="cadastro-subtitle">Junte-se à nossa comunidade</p>
        
        <?php if (!empty($erros)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                <ul class="mb-0">
                    <?php foreach ($erros as $erro): ?>
                        <li><?php echo htmlspecialchars($erro); ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" id="formCadastro">
            <div class="mb-3">
                <label class="form-label">Nome Completo</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" name="nome" required 
                           placeholder="João da Silva" minlength="3"
                           value="<?php echo isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : ''; ?>">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" name="email" required 
                           placeholder="seu@email.com"
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
            </div>
            
            <div class="mb-3 position-relative">
                <label class="form-label">Senha</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" name="senha" id="senha" required 
                           placeholder="Mínimo 6 caracteres" minlength="6"
                           oninput="checkPasswordStrength()">
                    <span class="password-toggle" onclick="togglePassword('senha', 'toggleIcon1')">
                        <i class="bi bi-eye" id="toggleIcon1"></i>
                    </span>
                </div>
                <div class="password-strength" id="passwordStrength"></div>
                <small class="text-muted">Use letras maiúsculas, minúsculas e números</small>
            </div>
            
            <div class="mb-3 position-relative">
                <label class="form-label">Confirmar Senha</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" class="form-control" name="confirmar_senha" id="confirmar_senha" required 
                           placeholder="Digite a senha novamente"
                           oninput="checkPasswordMatch()">
                    <span class="password-toggle" onclick="togglePassword('confirmar_senha', 'toggleIcon2')">
                        <i class="bi bi-eye" id="toggleIcon2"></i>
                    </span>
                </div>
                <small id="passwordMatch" class="text-danger d-none">As senhas não coincidem</small>
            </div>
            
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="termos" required>
                <label class="form-check-label" for="termos">
                    Aceito os termos de uso e política de privacidade
                </label>
            </div>
            
            <button type="submit" name="cadastrar" class="btn btn-cadastrar">
                <i class="bi bi-person-plus me-2"></i>Criar Conta
            </button>
            
            <div class="text-center mt-4">
                <p class="mb-0">Já tem uma conta? 
                    <a href="login.php" class="text-decoration-none fw-bold" style="color: #667eea;">
                        Faça Login
                    </a>
                </p>
            </div>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }
        
        function checkPasswordStrength() {
            const senha = document.getElementById('senha').value;
            const strengthBar = document.getElementById('passwordStrength');
            
            let strength = 0;
            if (senha.length >= 6) strength++;
            if (/[A-Z]/.test(senha)) strength++;
            if (/[a-z]/.test(senha)) strength++;
            if (/[0-9]/.test(senha)) strength++;
            
            strengthBar.className = 'password-strength';
            if (strength <= 2) {
                strengthBar.classList.add('weak');
            } else if (strength === 3) {
                strengthBar.classList.add('medium');
            } else {
                strengthBar.classList.add('strong');
            }
        }
        
        function checkPasswordMatch() {
            const senha = document.getElementById('senha').value;
            const confirmar = document.getElementById('confirmar_senha').value;
            const matchMsg = document.getElementById('passwordMatch');
            
            if (confirmar.length > 0) {
                if (senha !== confirmar) {
                    matchMsg.classList.remove('d-none');
                } else {
                    matchMsg.classList.add('d-none');
                }
            }
        }
    </script>
</body>
</html>