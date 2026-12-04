<?php

require_once __DIR__ . "/init.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: oportunidades.php");
    exit;
}

if (
    ($_SESSION['tipo_conta'] ?? '') !== 'voluntario' ||
    empty($_SESSION['id_voluntario'])
) {
    header("Location: login.php");
    exit;
}

$id_voluntario = (int) $_SESSION['id_voluntario'];
$id_campanha = (int) ($_POST['id_campanha'] ?? 0);
$confirmacao = $_POST['confirmacao'] ?? '';

if ($id_campanha <= 0 || $confirmacao !== '1') {
    $destino = $id_campanha > 0
        ? "detalhes-oportunidade.php?id=$id_campanha&status=invalido"
        : "oportunidades.php?status=invalido";
    header("Location: $destino");
    exit;
}

try {
    $campanha = read(
        $pdo,
        "campanhas",
        "id = ?",
        [$id_campanha]
    );

    if (!$campanha) {
        header("Location: oportunidades.php?status=erro");
        exit;
    }

    if (trim((string) ($campanha['status'] ?? '')) !== 'Ativa') {
        header("Location: detalhes-oportunidade.php?id=$id_campanha&status=erro");
        exit;
    }

    $existente = read(
        $pdo,
        "inscricoes",
        "id_campanha = ? AND id_voluntario = ?",
        [$id_campanha, $id_voluntario]
    );

    if ($existente) {
        header("Location: detalhes-oportunidade.php?id=$id_campanha&status=ja_inscrito");
        exit;
    }

    $dados = [
        'id_campanha' => $id_campanha,
        'id_voluntario' => $id_voluntario,
        'status' => 'Aguardando',
        'horas' => 0,
    ];

    create($pdo, "inscricoes", $dados);

    header("Location: detalhes-oportunidade.php?id=$id_campanha&status=sucesso");
    exit;
} catch (Throwable $e) {
    error_log("Erro ao salvar inscrição: " . $e->getMessage());
    header("Location: detalhes-oportunidade.php?id=$id_campanha&status=erro");
    exit;
}
