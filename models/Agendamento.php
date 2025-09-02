<?php
class Agendamento {
    private $conn;
    private $table_name = "agendamentos";

    
    public Usuario $usuario;
    public Padre $padre;
    private string $tipo_atendimento;
    private DateTime $data_preferencial;
    private DateTime $horario_preferencial;
    private string $alternativa;
    private string $motivo;
    private string $urgencia;
    

    public function __construct(PDO $db, string $motivo, string $padre, string $tipo_atendimento,
                                DateTime $data_preferencial, DateTime $horario_preferencial,
                                string $alternativa, string $urgencia, ) {
        $this->conn = $db;
        $this->motivo = $motivo;
       
        $this->tipo_atendimento = $tipo_atendimento;
        $this->data_preferencial = $data_preferencial;
        $this->horario_preferencial = $horario_preferencial;
        $this->alternativa = $alternativa;
        $this->urgencia = $urgencia;
        
        

    }

    public function salvar() {
        $query = "INSERT INTO " . $this->table_name . "
            (nome, telefone, email, padre, tipo_atendimento, data_preferencial,
             horario_preferencial, alternativa, motivo, urgencia)
            VALUES
            (:nome, :telefone, :email, :padre, :tipo_atendimento, :data_preferencial,
             :horario_preferencial, :alternativa, :motivo, :urgencia)";
        
        $stmt = $this->conn->prepare($query);
    
        // Usa as propriedades do objeto Usuario
        $stmt->bindValue(":nome", $this->usuario->getNome());
        $stmt->bindValue(":telefone", $this->usuario->getTelefone());
        $stmt->bindValue(":email", $this->usuario->getEmail());
        
        // Usa as propriedades do objeto Padre
        $stmt->bindValue(":padre", $this->padre->getNome());

    
        $stmt->bindParam(":tipo_atendimento", $this->tipo_atendimento);
        $stmt->bindValue(":data_preferencial", $this->data_preferencial->format('Y-m-d'));
$stmt->bindValue(":horario_preferencial", $this->horario_preferencial->format('H:i:s'));

        $stmt->bindParam(":alternativa", $this->alternativa);
        $stmt->bindParam(":motivo", $this->motivo);
        $stmt->bindParam(":urgencia", $this->urgencia);
    
 
    
        return $stmt->execute();
    }
}    