    <?php
    require_once 'models/Usuario.php';
  


    /**
     * Controller de Autenticação
     */
    class AuthController {
        private $usuario;
        
        public function __construct() {
            $this->usuario = new Usuario();
            
            // Iniciar sessão segura
            if (session_status() === PHP_SESSION_NONE) {
                $this->iniciarSessaoSegura();
            }
        }
        
        /**
         * Iniciar sessão com configurações de segurança
         */
        private function iniciarSessaoSegura() {
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_only_cookies', 1);
            ini_set('session.cookie_secure', 0); // Mude para 1 se usar HTTPS
            ini_set('session.cookie_samesite', 'Strict');
            
            session_start();
            
            // Regenerar ID da sessão periodicamente
            if (!isset($_SESSION['criada'])) {
                $_SESSION['criada'] = time();
            } else if (time() - $_SESSION['criada'] > 1800) {
                session_regenerate_id(true);
                $_SESSION['criada'] = time();
            }
        }
        
        /**
         * Registrar novo usuário
         */
        public function registrar($dados) {
            try {
                // Validações
                $erros = $this->validarDadosRegistro($dados);
                if (!empty($erros)) {
                    return ['sucesso' => false, 'erros' => $erros];
                }
                
                // Verificar se email já existe
                if ($this->usuario->emailExiste($dados['email'])) {
                    return ['sucesso' => false, 'erros' => ['Email já cadastrado']];
                }
                
                // Criar usuário
                $this->usuario->nome = $dados['nome'];
                $this->usuario->email = $dados['email'];
                $this->usuario->senha = $dados['senha'];
                $this->usuario->tipo_usuario = 'usuario'; // Padrão
                
                if ($this->usuario->criar()) {
                    $this->registrarLog(null, $dados['email'], 'cadastro');
                    return ['sucesso' => true, 'mensagem' => 'Usuário cadastrado com sucesso!'];
                }
                
                return ['sucesso' => false, 'erros' => ['Erro ao criar usuário']];
                
            } catch (Exception $e) {
                error_log("Erro no registro: " . $e->getMessage());
                return ['sucesso' => false, 'erros' => ['Erro ao processar cadastro']];
            }
        }
        
        /**
         * Fazer login
         */
        public function login($email, $senha) {
            try {
                // Proteção contra brute force
                if ($this->verificarTentativasExcessivas($email)) {
                    return ['sucesso' => false, 'erro' => 'Muitas tentativas. Aguarde 15 minutos.'];
                }
                
                // Buscar usuário
                $usuario = $this->usuario->buscarPorEmail($email);
                
                if (!$usuario) {
                    $this->registrarLog(null, $email, 'login_falha');
                    return ['sucesso' => false, 'erro' => 'Email ou senha incorretos'];
                }
                
                // Verificar senha
                if (!password_verify($senha, $usuario['senha'])) {
                    $this->registrarLog($usuario['id'], $email, 'login_falha');
                    return ['sucesso' => false, 'erro' => 'Email ou senha incorretos'];
                }
                
                // Login bem-sucedido
                $this->criarSessao($usuario);
                $this->usuario->atualizarUltimoAcesso($usuario['id']);
                $this->registrarLog($usuario['id'], $email, 'login_sucesso');
                
                return [
                    'sucesso' => true, 
                    'tipo_usuario' => $usuario['tipo_usuario'],
                    'redirect' => $usuario['tipo_usuario'] === 'admin' ? 'admin/dashboard.php' : 'index.php'
                ];
                
            } catch (Exception $e) {
                error_log("Erro no login: " . $e->getMessage());
                return ['sucesso' => false, 'erro' => 'Erro ao processar login'];
            }
        }
        
        /**
         * Fazer logout
         */
        public function logout() {
            if (isset($_SESSION['usuario_id'])) {
                $this->registrarLog($_SESSION['usuario_id'], $_SESSION['email'], 'logout');
            }
            
            $_SESSION = array();
            
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }
            
            session_destroy();
            header('Location: login.php');
            exit();
        }
        
        /**
         * Verificar se usuário está autenticado
         */
        public function verificarAutenticacao() {
            if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['token'])) {
                return false;
            }
            
            // Verificar se token ainda é válido
            $tokenEsperado = hash('sha256', $_SESSION['usuario_id'] . $_SERVER['HTTP_USER_AGENT']);
            if ($_SESSION['token'] !== $tokenEsperado) {
                $this->logout();
                return false;
            }
            
            return true;
        }
        
        /**
         * Verificar se é admin
         */
        public function verificarAdmin() {
            return $this->verificarAutenticacao() && $_SESSION['tipo_usuario'] === 'admin';
        }
        
        /**
         * Criar sessão de usuário
         */
        private function criarSessao($usuario) {
            session_regenerate_id(true);
            
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nome'] = $usuario['nome'];
            $_SESSION['email'] = $usuario['email'];
            $_SESSION['tipo_usuario'] = $usuario['tipo_usuario'];
            $_SESSION['token'] = hash('sha256', $usuario['id'] . $_SERVER['HTTP_USER_AGENT']);
            $_SESSION['criada'] = time();
        }
        
        /**
         * Validar dados de registro
         */
        private function validarDadosRegistro($dados) {
            $erros = [];
            
            // Validar nome
            if (empty($dados['nome']) || strlen($dados['nome']) < 3) {
                $erros[] = 'Nome deve ter no mínimo 3 caracteres';
            }
            
            // Validar email
            if (empty($dados['email']) || !filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
                $erros[] = 'Email inválido';
            }
            
            // Validar senha
            if (empty($dados['senha']) || strlen($dados['senha']) < 6) {
                $erros[] = 'Senha deve ter no mínimo 6 caracteres';
            }
            
            // Validar confirmação de senha
            if ($dados['senha'] !== $dados['confirmar_senha']) {
                $erros[] = 'As senhas não coincidem';
            }
            
            // Validar força da senha
            if (!$this->validarForcaSenha($dados['senha'])) {
                $erros[] = 'Senha deve conter letras maiúsculas, minúsculas e números';
            }
            
            return $erros;
        }
        
        /**
         * Validar força da senha
         */
        private function validarForcaSenha($senha) {
            return preg_match('/[A-Z]/', $senha) && 
                preg_match('/[a-z]/', $senha) && 
                preg_match('/[0-9]/', $senha);
        }
        
        /**
         * Verificar tentativas excessivas de login
         */
        private function verificarTentativasExcessivas($email) {
            $database = Database::getInstance();
            $conn = $database->getConnection();
            
            $query = "SELECT COUNT(*) as tentativas 
                    FROM logs_acesso 
                    WHERE email_tentativa = :email 
                    AND acao = 'login_falha' 
                    AND data_hora > DATE_SUB(NOW(), INTERVAL 15 MINUTE)";
            
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado['tentativas'] >= 5;
        }
        
        /**
         * Registrar log de acesso
         */
        private function registrarLog($usuario_id, $email, $acao) {
            try {
                $database = Database::getInstance();
                $conn = $database->getConnection();
                
                $query = "INSERT INTO logs_acesso 
                        (usuario_id, email_tentativa, acao, ip_address, user_agent) 
                        VALUES (:usuario_id, :email, :acao, :ip, :user_agent)";
                
                $stmt = $conn->prepare($query);
                
                $ip = $_SERVER['REMOTE_ADDR'];
                $user_agent = $_SERVER['HTTP_USER_AGENT'];
                
                $stmt->bindParam(':usuario_id', $usuario_id);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':acao', $acao);
                $stmt->bindParam(':ip', $ip);
                $stmt->bindParam(':user_agent', $user_agent);
                
                $stmt->execute();
            } catch (Exception $e) {
                error_log("Erro ao registrar log: " . $e->getMessage());
            }
        }
    }
    ?>  