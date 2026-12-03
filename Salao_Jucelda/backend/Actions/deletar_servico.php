<?php
    require __DIR__ . "/../Functions/Tratamento_erros/tratamento_servico.php";
    require __DIR__ . "/../../PDO/servico/deletar.php";
    require __DIR__ . "/../../API/conexao.php";

    $pk_servico = $_POST['pk_servico'] ?? "";

    $sucesso = false;
    $motivo  = "";

    if (tratamento_pk_servico($pk_servico)) {
        try {
            excluirServicoDAO($pdo, (int) $pk_servico);
            $sucesso = true;
        } catch (PDOException $e) {
            // 1451 = existe agendamento usando este serviço (chave estrangeira)
            if (($e->errorInfo[1] ?? 0) == 1451) {
                $motivo = "vinculado";
            }
            file_put_contents(
                __DIR__ . '/debug_servico.log',
                date('c') . " | EXCECAO: " . $e->getMessage() . PHP_EOL,
                FILE_APPEND
            );
        }
    }

    $url = '../../FrontEnd/php/listar_servico.php?acao=excluir&sucesso=' . ($sucesso ? '1' : '0');
    if ($motivo !== "") {
        $url .= '&motivo=' . $motivo;
    }
    header('Location: ' . $url);
    exit;