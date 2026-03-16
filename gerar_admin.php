 <?php
/**
 * Script para criar o usuário administrador inicial
 * Execute este arquivo UMA VEZ após criar o banco de dados
 * Depois DELETE este arquivo por segurança
 */

require_once 'config/Database.php';

try {
    $database = Database::getInstance();
    $conn = $database->getConnection();
    
    // Dados do admin
    $nome = "Administrador";
    $email = "admin@paroquia.com";
    $senha = "Admin@2024"; // MUDE ESTA SENHA APÓS O PRIMEIRO LOGIN!
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
    
    // Verificar se admin já existe
    $query = "SELECT id FROM usuarios WHERE email = :email";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        echo "⚠️ Administrador já existe no banco de dados!<br>";
        echo "Email: $email<br>";
    } else {
        // Criar admin
        $query = "INSERT INTO usuarios (nome, email, senha, tipo_usuario) 
                  VALUES (:nome, :email, :senha, 'admin')";
        
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':senha', $senha_hash);
        
        if ($stmt->execute()) {
            echo "✅ Administrador criado com sucesso!<br><br>";
            echo "<strong>Dados de acesso:</strong><br>";
            echo "Email: <strong>$email</strong><br>";
            echo "Senha: <strong>$senha</strong><br><br>";
            echo "<div style='background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin: 20px 0;'>";
            echo "<strong>⚠️ IMPORTANTE:</strong><br>";
            echo "1. Anote estas credenciais em local seguro<br>";
            echo "2. MUDE A SENHA após o primeiro login<br>";
            echo "3. DELETE este arquivo (gerar_admin.php) após executá-lo<br>";
            echo "</div>";
            echo "<br><a href='login.php' style='display: inline-block; background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Ir para o Login</a>";
        } else {
            echo "❌ Erro ao criar administrador!";
        }
    }
    
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Administrador</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- O conteúdo PHP será exibido aqui -->
    </div>
</body>
</html>