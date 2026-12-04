<?php

function buscarOuCriarCliente(PDO $pdo, string $nomeCliente): int { //verifica se registra o novo funcionário ou reutiliza a pk
    $nomeLimpo = trim($nomeCliente);

    $stmtBusca = $pdo->prepare(
        "SELECT pk_cliente FROM cliente WHERE LOWER(TRIM(nome_cliente)) = LOWER(:nome) LIMIT 1"
    );
    $stmtBusca->execute([':nome' => $nomeLimpo]);
    $existente = $stmtBusca->fetch();

    if ($existente && isset($existente['pk_cliente'])) {
        return (int) $existente['pk_cliente'];
    }

    $stmtInsert = $pdo->prepare("INSERT INTO cliente (nome_cliente) VALUES (:nome)");
    $stmtInsert->execute([':nome' => $nomeLimpo]);

    return (int) $pdo->lastInsertId();
}

function validarReferenciasBanco(PDO $pdo, int $fkServico, int $fkFuncionario): void { //checa se o funcionário e serviço realmente existe no banco
    $stmtServico = $pdo->prepare("SELECT 1 FROM servico WHERE pk_servico = :id LIMIT 1");
    $stmtServico->execute([':id' => $fkServico]);
    if (!$stmtServico->fetchColumn()) {
        throw new RuntimeException("Serviço ID {$fkServico} não existe na tabela 'servico'.");
    }

    $stmtFunc = $pdo->prepare("SELECT 1 FROM funcionario WHERE pk_funcionario = :id LIMIT 1");
    $stmtFunc->execute([':id' => $fkFuncionario]);
    if (!$stmtFunc->fetchColumn()) {
        throw new RuntimeException("Funcionário ID {$fkFuncionario} não existe na tabela 'funcionario'.");
    }
}

function sincronizarVinculosAgendamento(PDO $pdo, int $idAgendamento, int $fkServico, int $fkFuncionario): void { //atualiza os relacionaento de serviço e agendamento
    $pdo->prepare("DELETE FROM servico_agendamento WHERE fk_agendamento = :ag")
        ->execute([':ag' => $idAgendamento]);
    $pdo->prepare("INSERT INTO servico_agendamento (fk_agendamento, fk_servico) VALUES (:ag, :serv)")
        ->execute([':ag' => $idAgendamento, ':serv' => $fkServico]);

    $pdo->prepare("DELETE FROM funcionario_agendamento WHERE fk_agendamento = :ag")
        ->execute([':ag' => $idAgendamento]);
    $pdo->prepare("INSERT INTO funcionario_agendamento (fk_agendamento, fk_funcionario) VALUES (:ag, :func)")
        ->execute([':ag' => $idAgendamento, ':func' => $fkFuncionario]);
}

function atualizarStatusSeguro(PDO $pdo, int $pkAgendamento, string $status): bool { //muda o status do agendamento
    $stmt = $pdo->prepare("UPDATE agendamento SET status = :status WHERE pk_agendamento = :pk");
    $stmt->execute([
        ':status' => $status,
        ':pk'     => $pkAgendamento,
    ]);
    return $stmt->rowCount() > 0;
}

function deletarAgendamentoSeguro(PDO $pdo, int $pkAgendamento): bool { //deleta o agendamento
    $pdo->prepare("DELETE FROM funcionario_agendamento WHERE fk_agendamento = :id")
        ->execute([':id' => $pkAgendamento]);

    $pdo->prepare("DELETE FROM servico_agendamento WHERE fk_agendamento = :id")
        ->execute([':id' => $pkAgendamento]);

    $stmt = $pdo->prepare("DELETE FROM agendamento WHERE pk_agendamento = :id");
    $stmt->execute([':id' => $pkAgendamento]);

    return $stmt->rowCount() > 0;
}