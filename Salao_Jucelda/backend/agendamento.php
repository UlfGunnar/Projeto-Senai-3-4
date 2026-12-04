<?php

date_default_timezone_set('America/Sao_Paulo');

require_once __DIR__ . "/Functions/Tratamento_erros/validacoes.php";
require_once __DIR__ . "/classes.php";
require_once __DIR__ . "/agendamento_auxiliar.php";
require_once __DIR__ . "/../API/conexao.php";
require_once __DIR__ . "/../PDO/agendamento/salvar.php";
require_once __DIR__ . "/../PDO/agendamento/listar.php";
require_once __DIR__ . "/../PDO/agendamento/atualizar.php";

function querRespostaJson(): bool {
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    $xRequested = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';

    return str_contains($accept, 'application/json')
        || str_contains($contentType, 'application/json')
        || strtolower($xRequested) === 'xmlhttprequest'
        || ($_GET['formato'] ?? '') === 'json';
}

function responder(bool $sucesso, array $dados = [], int $statusHttp = 200): void {
    if (querRespostaJson() || $_SERVER['REQUEST_METHOD'] === 'GET') {
        http_response_code($statusHttp);
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode(array_merge(['sucesso' => $sucesso], $dados), JSON_UNESCAPED_UNICODE);
        exit;
    }

    $query = 'sucesso=' . ($sucesso ? '1' : '0');
    if (!$sucesso && !empty($dados['erro'])) {
        $query .= '&erro=' . urlencode((string) $dados['erro']);
    }

    $destino = '../FrontEnd/php/agendamento.php';
    if (!empty($_SERVER['HTTP_REFERER'])) {
        $caminho = parse_url($_SERVER['HTTP_REFERER'], PHP_URL_PATH) ?? '';
        if (
            str_starts_with($caminho, '/')
            && !str_starts_with($caminho, '//')
            && preg_match('/\.(html|php)$/i', $caminho)
        ) {
            $destino = $caminho;
        }
    }

    header('Location: ' . $destino . '?' . $query);
    exit;
}

function existeConflitoHorario(
    PDO $pdo,
    string $dataSql,
    string $horaCurta,
    ?int $ignorarPk = null
): bool {
    $partesHora = explode(':', $horaCurta);
    $hora = (int) ($partesHora[0] ?? 0);
    $minuto = (int) ($partesHora[1] ?? 0);

    $sql = "SELECT pk_agendamento
            FROM agendamento
            WHERE DATE(data_marcada) = ?
              AND HOUR(hora_marcada) = ?
              AND MINUTE(hora_marcada) = ?
              AND (status IS NULL OR status <> 'Cancelado')";
    $params = [$dataSql, $hora, $minuto];

    if ($ignorarPk !== null) {
        $sql .= " AND pk_agendamento <> ?";
        $params[] = $ignorarPk;
    }

    $sql .= " LIMIT 1 FOR UPDATE";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return (bool) $stmt->fetchColumn();
}

$input = $_POST;
if (empty($input) && str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
    $jsonBody = json_decode(file_get_contents('php://input'), true);
    if (is_array($jsonBody)) {
        $input = $jsonBody;
    }
}

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$acao = strtolower(trim((string) ($input['acao'] ?? $_GET['acao'] ?? '')));

if ($metodo === 'GET') {
    try {
        $agendamentos = listarDAO($pdo);

        foreach ($agendamentos as &$item) {
            $item['data_formatada'] = !empty($item['data_marcada'])
                ? (new DateTime($item['data_marcada']))->format('d/m/Y')
                : '';
            $item['hora_formatada'] = !empty($item['hora_marcada'])
                ? substr($item['hora_marcada'], 0, 5)
                : '';
        }
        unset($item);

        responder(true, ['agendamentos' => $agendamentos], 200);
    } catch (Throwable $e) {
        file_put_contents(
            __DIR__ . '/debug_agendamento.log',
            date('c') . " | EXCECAO READ: " . $e->getMessage() . PHP_EOL,
            FILE_APPEND
        );
        responder(false, ['erro' => 'Erro ao listar agendamentos.'], 500);
    }
}

if ($metodo === 'DELETE' || $acao === 'deletar' || $acao === 'excluir') {
    $pk = $input['pk_agendamento'] ?? $input['id'] ?? $_GET['id'] ?? '';

    if (!pk_validada($pk)) {
        responder(false, ['erro' => 'ID de agendamento inválido.'], 400);
    }

    try {
        $pdo->beginTransaction();
        $deletado = deletarAgendamentoSeguro($pdo, (int) $pk);
        $pdo->commit();

        responder(
            $deletado,
            ['mensagem' => $deletado ? 'Agendamento removido.' : 'Agendamento não encontrado.'],
            $deletado ? 200 : 404
        );
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        file_put_contents(
            __DIR__ . '/debug_agendamento.log',
            date('c') . " | EXCECAO DELETE: " . $e->getMessage() . PHP_EOL,
            FILE_APPEND
        );
        responder(false, ['erro' => 'Erro ao deletar agendamento.'], 500);
    }
}

if ($acao === 'atualizar_status' || $acao === 'status') {
    $pk = $input['pk_agendamento'] ?? $input['id'] ?? '';
    $status = trim((string) ($input['status'] ?? ''));

    if (!pk_validada($pk) || !status_validado($status, true)) {
        responder(false, ['erro' => 'ID ou status inválido.'], 400);
    }

    try {
        $pdo->beginTransaction();

        if ($status !== 'Cancelado') {
            $stmtAtual = $pdo->prepare(
                "SELECT data_marcada, hora_marcada
                 FROM agendamento
                 WHERE pk_agendamento = ?
                 LIMIT 1 FOR UPDATE"
            );
            $stmtAtual->execute([(int) $pk]);
            $atual = $stmtAtual->fetch(PDO::FETCH_ASSOC);

            if (!$atual) {
                $pdo->rollBack();
                responder(false, ['erro' => 'Agendamento não encontrado.'], 404);
            }

            $dataAtual = substr((string) $atual['data_marcada'], 0, 10);
            $horaAtualObj = new DateTime((string) $atual['hora_marcada']);
            $horaInt = (int) $horaAtualObj->format('H');
            $minutoInt = (int) $horaAtualObj->format('i');

            if (existeConflitoHorario($pdo, $dataAtual, $horaInt, $minutoInt, (int) $pk)) {
                $pdo->rollBack();
                responder(false, [
                    'erro' => 'Já existe outro agendamento ativo nesta data e horário.',
                ], 409);
            }
        }

        $atualizado = atualizarStatusSeguro($pdo, (int) $pk, $status);
        $pdo->commit();

        responder($atualizado, ['mensagem' => 'Status atualizado.'], $atualizado ? 200 : 404);
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        file_put_contents(
            __DIR__ . '/debug_agendamento.log',
            date('c') . " | EXCECAO STATUS: " . $e->getMessage() . PHP_EOL,
            FILE_APPEND
        );
        responder(false, ['erro' => 'Erro ao atualizar status.'], 500);
    }
}

$pk_agendamento   = trim((string) ($input['pk_agendamento'] ?? $input['id'] ?? ''));
$nome_cliente     = trim((string) ($input['nome-cliente'] ?? $input['nome_cliente'] ?? ''));
$nome_servico     = trim((string) ($input['servico'] ?? $input['nome_servico'] ?? ''));
$nome_funcionario = trim((string) ($input['funcionario'] ?? $input['nome_funcionario'] ?? ''));
$data_marcada     = trim((string) ($input['data-agendamento'] ?? $input['data_marcada'] ?? ''));
$hora_marcada     = trim((string) ($input['horario'] ?? $input['hora_marcada'] ?? ''));
$pagamento_raw    = trim((string) ($input['forma-pagamento'] ?? $input['pagamento'] ?? ''));
$status           = trim((string) ($input['status'] ?? ''));
$observacao       = trim((string) ($input['observacao'] ?? ''));

$ehUpdate = ($metodo === 'PUT' || $acao === 'atualizar' || $pk_agendamento !== '');

$res_cliente     = nome_cliente_validado($nome_cliente);
$res_servico     = nome_servico_validado($nome_servico);
$res_funcionario = nome_funcionario_validado($nome_funcionario);
$res_data        = data_validada($data_marcada, !$ehUpdate);
$res_hora        = hora_validada($hora_marcada);
$res_pagamento   = pagamento_validado($pagamento_raw);
$res_status      = status_validado($status, false);
$res_observacao  = observacao_validada($observacao);
$res_pk          = !$ehUpdate || pk_validada($pk_agendamento);

$agendamento_valido = $res_cliente
    && $res_servico
    && $res_funcionario
    && $res_data
    && $res_hora
    && $res_pagamento
    && $res_status
    && $res_observacao
    && $res_pk;

file_put_contents(
    __DIR__ . '/debug_agendamento.log',
    date('c') . " | VALIDACAO: " . json_encode([
        'modo'        => $ehUpdate ? 'UPDATE' : 'CREATE',
        'cliente'     => $res_cliente,
        'servico'     => $res_servico,
        'funcionario' => $res_funcionario,
        'data'        => $res_data,
        'hora'        => $res_hora,
        'pagamento'   => $res_pagamento,
        'status'      => $res_status,
        'observacao'  => $res_observacao,
        'pk'          => $res_pk,
        'recebido'    => $input,
    ], JSON_UNESCAPED_UNICODE) . PHP_EOL,
    FILE_APPEND
);

if (!$agendamento_valido) {
    $erros = [];
    if (!$res_cliente)     $erros[] = 'nome_cliente';
    if (!$res_servico)     $erros[] = 'servico';
    if (!$res_funcionario) $erros[] = 'funcionario';
    if (!$res_data)        $erros[] = 'data_marcada';
    if (!$res_hora)        $erros[] = 'hora_marcada';
    if (!$res_pagamento)   $erros[] = 'pagamento';
    if (!$res_status)      $erros[] = 'status';
    if (!$res_observacao)  $erros[] = 'observacao';
    if (!$res_pk)          $erros[] = 'pk_agendamento';

    responder(false, [
        'erro'   => 'Dados inválidos: ' . implode(', ', $erros),
        'campos' => $erros,
    ], 400);
}

try {
    $pdo->beginTransaction();

    $fkServico = (int) $nome_servico;
    $fkFuncionario = (int) $nome_funcionario;

    $dataObj = new DateTime($data_marcada);
    $horaObj = new DateTime($hora_marcada);
    $dataSql = $dataObj->format('Y-m-d');
    $horaInt = (int) $horaObj->format('H');
    $minutoInt = (int) $horaObj->format('i');
    $statusFinal = $status !== '' ? $status : 'Agendado';

    if ($statusFinal !== 'Cancelado') {
        $ignorarPk = $ehUpdate ? (int) $pk_agendamento : null;
        $conflito = existeConflitoHorario($pdo, $dataSql, $horaInt, $minutoInt, $ignorarPk);

        file_put_contents(
            __DIR__ . '/debug_agendamento.log',
            date('c') . " | CONFLITO_CHECK: " . json_encode([
                'data'     => $dataSql,
                'hora'     => sprintf('%02d:%02d', $horaInt, $minutoInt),
                'conflito' => $conflito,
            ]) . PHP_EOL,
            FILE_APPEND
        );

        if ($conflito) {
            $pdo->rollBack();
            responder(false, [
                'erro' => 'Já existe um agendamento marcado para esta data e horário.',
            ], 409);
        }
    }

    validarReferenciasBanco($pdo, $fkServico, $fkFuncionario);
    $idCliente = buscarOuCriarCliente($pdo, $nome_cliente);

    $agendamento = new agendamento();
    $agendamento->pk_agendamento = $ehUpdate ? (int) $pk_agendamento : null;
    $agendamento->data_marcada   = $dataObj;
    $agendamento->hora_marcada   = $horaObj;
    $agendamento->fk_cliente     = $idCliente;
    $agendamento->fk_servico     = $fkServico;
    $agendamento->fk_funcionario = $fkFuncionario;
    $agendamento->pagamento      = normalizar_pagamento($pagamento_raw);
    $agendamento->status         = $statusFinal;
    $agendamento->observacao     = $observacao !== '' ? $observacao : null;

    if ($ehUpdate) {
        atualizarDAO($pdo, $agendamento->toArray());
        if ($status !== '') {
            atualizarStatusSeguro($pdo, $agendamento->pk_agendamento, $status);
        }
        $idSalvo = $agendamento->pk_agendamento;
    } else {
        salvarAgendamentoDAO($pdo, $agendamento->toArray());
        $idSalvo = (int) $pdo->lastInsertId();
    }

    $pdo->commit();

    responder(true, [
        'id'       => $idSalvo,
        'mensagem' => $ehUpdate ? 'Agendamento atualizado com sucesso.' : 'Agendamento criado com sucesso.',
    ], $ehUpdate ? 200 : 201);
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if ((string) $e->getCode() === '23000' && str_contains($e->getMessage(), '1062')) {
        responder(false, [
            'erro' => 'Já existe um agendamento marcado para esta data e horário.',
        ], 409);
    }

    $mensagem = "EXCECAO PDO: " . $e->getMessage() . " em " . $e->getFile() . ":" . $e->getLine();
    file_put_contents(
        __DIR__ . '/debug_agendamento.log',
        date('c') . " | " . $mensagem . PHP_EOL,
        FILE_APPEND
    );

    responder(false, ['erro' => 'Erro ao salvar o agendamento no banco de dados.'], 500);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $mensagem = "EXCECAO: " . $e->getMessage() . " em " . $e->getFile() . ":" . $e->getLine();
    file_put_contents(
        __DIR__ . '/debug_agendamento.log',
        date('c') . " | " . $mensagem . PHP_EOL,
        FILE_APPEND
    );

    responder(false, ['erro' => 'Erro ao salvar o agendamento no banco de dados.'], 500);
}