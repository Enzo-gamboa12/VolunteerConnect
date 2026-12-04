
<?php
require_once __DIR__ . "/init.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: oportunidades.php");
    exit;
}

// Verifica se o usuário está conectado como voluntário
if (
    ($_SESSION['tipo_conta'] ?? '') !== 'voluntario' ||
    empty($_SESSION['id_voluntario'])
) {
    header("Location: login.php");
    exit;
}

// Recebe os dados
$id_campanha = (int)($_POST['id_campanha'] ?? 0);
$id_voluntario = (int)$_SESSION['id_voluntario'];
$confirmacao = $_POST['confirmacao'] ?? '';

// Valida os campos
if ($id_campanha <= 0 || $confirmacao !== '1') {
    header("Location: detalhes-oportunidade.php?id={$id_campanha}&status=invalido");
    exit;
}

try {

    // Verifica se a campanha existe
    $campanha = read(
        $pdo,
        "campanhas",
        "id = ?",
        [$id_campanha]
    );

    if (!$campanha) {
        header("Location: oportunidades.php");
        exit;
    }

    // Verifica se está ativa
    if (strtolower(trim($campanha['status'])) !== 'ativa') {
        header("Location: detalhes-oportunidade.php?id={$id_campanha}&status=erro");
        exit;
    }

    // Verifica se já existe inscrição
    $inscricaoExistente = read(
        $pdo,
        "inscricoes",
        "id_campanha = ? AND id_voluntario = ?",
        [$id_campanha, $id_voluntario]
    );

    if ($inscricaoExistente) {
        header("Location: detalhes-oportunidade.php?id={$id_campanha}&status=ja_inscrito");
        exit;
    }

    // Insere a inscrição
    $objInscricao = [
        'id_campanha' => $id_campanha,
        'id_voluntario' => $id_voluntario,
        'status' => 'aguardando',
        'horas' => 0
    ];

    create($pdo, "inscricoes", $objInscricao);

    // Redireciona após salvar
    header("Location: detalhes-oportunidade.php?id={$id_campanha}&status=sucesso");
    exit;

} catch (Throwable $e) {

    error_log("Erro na inscrição: " . $e->getMessage());

    header("Location: detalhes-oportunidade.php?id={$id_campanha}&status=erro");
    exit;
}
