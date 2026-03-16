<?php

require_once __DIR__ . '/../config/Database.php';

/**
 * Model de Usuário
 */
class Usuario {
    private $conn;
    private $table = 'usuarios';
    
    public $id;
    public $nome;
    public $email;
    public $senha;
    public $tipo_usuario;
    public $ativo;
    
    public function __construct() {
        $database = Database::getInstance();
        $this->conn = $database->getConnection();
    }
    
    /**
     * Criar novo usuário
     */
    public function criar() {
        $query = "INSERT INTO " . $this->table . " 
                  SET nome = :nome, 
                      email = :email, 
                      senha = :senha, 
                      tipo_usuario = :tipo_usuario";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitizar dados
        $this->nome = htmlspecialchars(strip_tags($this->nome));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->senha = password_hash($this->senha, PASSWORD_DEFAULT);
        $this->tipo_usuario = htmlspecialchars(strip_tags($this->tipo_usuario));
        
        // Bind dos parâmetros
        $stmt->bindParam(':nome', $this->nome);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':senha', $this->senha);
        $stmt->bindParam(':tipo_usuario', $this->tipo_usuario);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    
    /**
     * Buscar usuário por email
     */
    public function buscarPorEmail($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email AND ativo = 1 LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Buscar usuário por ID
     */
    public function buscarPorId($id) {
        $query = "SELECT id, nome, email, tipo_usuario, ativo, data_criacao 
                  FROM " . $this->table . " 
                  WHERE id = :id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Verificar se email já existe
     */
    public function emailExiste($email) {
        $query = "SELECT id FROM " . $this->table . " WHERE email = :email LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    /**
     * Atualizar último acesso
     */
    public function atualizarUltimoAcesso($id) {
        $query = "UPDATE " . $this->table . " 
                  SET ultima_atualizacao = CURRENT_TIMESTAMP 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
    
    /**
     * Listar todos os usuários (para admin)
     */
    public function listarTodos() {
        $query = "SELECT id, nome, email, tipo_usuario, ativo, data_criacao 
                  FROM " . $this->table . " 
                  ORDER BY data_criacao DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Desativar usuário
     */
    public function desativar($id) {
        $query = "UPDATE " . $this->table . " SET ativo = 0 WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
}
?>