<?php
class Usuario {
    private $conn;
    private $table_name = "usuario";

    private int $id;
    private string $nome;
    private string $email;
    private string $telefone;

    public function __construct(PDO $db, string $nome, string $email, string $telefone) {
        $this->conn = $db;
        $this->nome = $nome;
        $this->email = $email;
        $this->telefone = $telefone;
    }

        public function getConn() {return $this->conn;}

	public function getId(): int {return $this->id;}

	public function getNome(): string {return $this->nome;}

	public function getEmail(): string {return $this->email;}

	public function getTelefone(): string {return $this->telefone;}

	public function setConn( $conn): void {$this->conn = $conn;}

	public function setId(int $id): void {$this->id = $id;}

	public function setNome(string $nome): void {$this->nome = $nome;}

	public function setEmail(string $email): void {$this->email = $email;}

	public function setTelefone(string $telefone): void {$this->telefone = $telefone;}

	
        
    

    // Criar novo usuário
    public function salvar() {
        $query = "INSERT INTO " . $this->table_name . "
            (nome, email, telefone)
            VALUES (:nome, :email, :senha, :telefone)";
        
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":telefone", $this->telefone);

        return $stmt->execute();
    }

    // Buscar usuário por email (útil para login)
    public function buscarPorEmail($email) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        return $stmt;
    }
}
