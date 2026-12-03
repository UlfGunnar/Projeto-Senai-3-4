<?php
    require __DIR__ . "/../Functions/Tratamento_erros/tratamento_servico.php";
    require __DIR__ . "/../classes.php";
    require __DIR__ . "/../../PDO/servico/editar.php";
    require __DIR__ . "/../../API/conexao.php";

    $pk_servico     = $_POST['pk_servico']     ?? "";
    $nome_servico   = $_POST['nome_servico']   ?? "";
    $tempo_estimado = $_POST['tempo_estimado'] ?? "";
    $valor          = $_POST['valor']          ?? "";

    $servico_valido = tratamento_pk_servico($pk_servico)
        && tratamento_nome_servico($nome_servico)
        && tratamento_tempo_estimado($tempo_estimado)
        && tratamento_valor_servico($valor);

    $sucesso = false;

    if ($servico_valido) {
        try {
            $pdo->beginTransaction();

            $servico = new servico();
            $servico->pk_servico     = (int) $pk_servico;
            $servico->nome_servico   = trim($nome_servico);
            $servico->tempo_estimado = trim($tempo_estimado);
            $servico->valor          = (float) str_replace(',', '.', $valor);

            atualizarServicoDAO($pdo, $servico);

            $pdo->commit();
            $sucesso = true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            file_put_contents(
                __DIR__ . '/debug_servico.log',
                date('c') . " | EXCECAO: " . $e->getMessage() . " em " . $e->getFile() . ":" . $e->getLine() . PHP_EOL,
                FILE_APPEND
            );
        }
    }

    header('Location: ../../FrontEnd/php/listar_servico.php?acao=atualizar&sucesso=' . ($sucesso ? '1' : '0'));
    exit;