<?php
    function pagarDespesa(PDO $pdo, int $pk_despesa): bool {
        try {
            $sql = "UPDATE despesa
                    SET pago = TRUE,
                        data_pagamento = CURDATE()
                    WHERE pk_despesa = ?
                    AND pago = FALSE";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([$pk_despesa]);

            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("EXCECAO: " . $e->getMessage() . " em " . $e->getFile() . ":" . $e->getLine());
            throw new RuntimeException("Erro ao pagar despesa.");
        }
    }
?>