<?php

require_once __DIR__ . '/../../API/conexao.php';

function salvarAgendamentoDAO(PDO $pdo, array $dados): bool
{
    $sql = "INSERT INTO agendamento (
                data_marcada,
                fk_cliente,
                fk_servico,
                pagamento,
                observacao,
                status,
                hora_marcada,
                fk_funcionario
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        $dados['data_marcada'],
        $dados['fk_cliente'],
        $dados['fk_servico'], 
        $dados['pagamento'],
        $dados['observacao'] ?? null,
        $dados['status'] ?? 'Agendado',
        $dados['hora_marcada'],
        $dados['fk_funcionario']
    ]);
}