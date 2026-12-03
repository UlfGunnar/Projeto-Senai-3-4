<?php
    require __DIR__ . "/../Functions/Tratamento_erros/tratamento_servico.php";
    require __DIR__ . "/../classes.php";
    require __DIR__ . "/../../PDO/servico/salvar.php";
    require __DIR__ . "/../../API/conexao.php";

    $nome_servico   = $_POST['nome_servico']   ?? "";
    $tempo_estimado = $_POST['tempo_estimado'] ?? "";
    $valor          = $_POST['valor']          ?? "";

    $res_nome_servico   = tratamento_nome_servico($nome_servico);
    $res_tempo_estimado = tratamento_tempo_estimado($tempo_estimado);
    $res_valor_servico  = tratamento_valor_servico($valor);

    $servico_valido = $res_nome_servico && $res_tempo_estimado && $res_valor_servico;

    $sucesso = false;

    file_put_contents(
        __DIR__ . '/debug_servico.log',
        date('c') . " | VALIDACAO: " . json_encode([
            'nome'  => $res_nome_servico,
            'tempo' => $res_tempo_estimado,
            'valor' => $res_valor_servico,
            'post'  => $_POST,
        ], JSON_UNESCAPED_UNICODE) . PHP_EOL,
        FILE_APPEND
    );

    if ($servico_valido) {
        try {
            $pdo->beginTransaction();

            $servico = new servico();
            $servico->nome_servico   = trim($nome_servico);
            $servico->tempo_estimado = trim($tempo_estimado); 
            $servico->valor          = (float) str_replace(',', '.', $valor);

            salvarServicoDAO($pdo, $servico);

            $pdo->commit();
            $sucesso = true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $mensagem = "EXCECAO: " . $e->getMessage() . " em " . $e->getFile() . ":" . $e->getLine();
            file_put_contents(
                __DIR__ . '/debug_servico.log',
                date('c') . " | " . $mensagem . PHP_EOL,
                FILE_APPEND
            );
        }
    }

    header('Location: ../../FrontEnd/html/criar_servico.html?sucesso=' . ($sucesso ? '1' : '0'));
    exit;