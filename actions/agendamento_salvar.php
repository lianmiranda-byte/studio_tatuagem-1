<?php
require_once '../config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Verifica conflito de sala no mesmo horário
        $check = $pdo->prepare("SELECT COUNT(*) FROM agendamento WHERE sala_atendimento = ? AND data_hora = ? AND status_agendamento != 'Cancelado'");
        $check->execute([$_POST['sala_atendimento'], $_POST['data_hora']]);
        if ($check->fetchColumn() > 0) {
            throw new Exception("A {$_POST['sala_atendimento']} já está ocupada neste horário!");
        }

        $sql = "INSERT INTO agendamento (id_cliente, id_profissional, id_pagamento, data_hora, sala_atendimento, procedimento, valor_sessao)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['id_cliente'],
            $_POST['id_profissional'],
            !empty($_POST['id_pagamento']) ? $_POST['id_pagamento'] : null,
            $_POST['data_hora'],
            $_POST['sala_atendimento'],
            $_POST['procedimento'],
            $_POST['valor_sessao']
        ]);
        setFlash('success', 'Agendamento criado com sucesso!');
    } catch (Exception $e) {
        setFlash('danger', $e->getMessage());
    }
}
header('Location: ../pages/agendamentos.php');
exit;