<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Agendamento.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Padre.php';

class AgendamentoController
{
    public function salvarAgendamento($dados)
    {
      
        $database = new Database();
        $db = $database->getConnection();

        $agendamento = new Agendamento(
            db: $db,
            motivo: $dados['motivo'],
            padre: $dados['padre'],
            tipo_atendimento: $dados['tipo-atendimento'],
            data_preferencial: new DateTime($dados['data-preferencial']),
            horario_preferencial: new DateTime($dados['horario-preferencial']),
            alternativa: $dados['alternativa'],
            urgencia: $dados['urgencia'],
           
          

        );
      // Cria o objeto Usuario corretamente
$usuario = new Usuario(
    db: $db,
    nome: $dados['nome'],
    email: $dados['email'],
    telefone: $dados['telefone']
);


// Cria o objeto Padre
$padre = new Padre(
    db: $db,
    nome: $dados['padre'],
    foto: null,
    telefone: $dados['telefone']
);

$agendamento->usuario = $usuario;  // Aqui está a correção principal
$agendamento->padre = $padre;

// Associa o objeto Usuario ao Agendamento (corretamente)
$agendamento->usuario = $usuario;

// Agora salva o agendamento
if ($agendamento->salvar()) {
    return "✅ Agendamento realizado com sucesso!";
} else {
    return "❌ Erro ao salvar agendamento.";
}
    }
}