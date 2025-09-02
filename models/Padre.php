<?php
class Padre
{
    private $conn;
    private $table_name = "padre";

    private int $id;
    private string $nome;
    private null $foto;
  
    private string $telefone;

    public function __construct(
        PDO $db,
        string $nome,
        null $foto,
        string $telefone
    ) 

    {
        $this->nome = $nome;
        $this->foto = $foto;
        $this->conn = $db;
        $this->telefone = $telefone;
    }
public function getConn() {return $this->conn;}

	public function getId(): int {return $this->id;}

	public function getNome(): string {return $this->nome;}

	public function getFoto(): null {return $this->foto;}

	public function getTelefone(): string {return $this->telefone;}

	public function setConn( $conn): void {$this->conn = $conn;}

	public function setId(int $id): void {$this->id = $id;}

	public function setNome(string $nome): void {$this->nome = $nome;}

	public function setFoto(null $foto): void {$this->foto = $foto;}

	public function setTelefone(string $telefone): void {$this->telefone = $telefone;}

	
    // Buscar todos os padres
    public function listarTodos()
    {
        $query = "SELECT id, nome, especialidade, telefone FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar um padre específico
    public function buscarPorId($id)
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
