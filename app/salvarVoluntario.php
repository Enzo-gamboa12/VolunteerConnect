
<?php
require_once __DIR__ . "/init.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: oportunidades.php");
    exit;
}

// Verifica se existe um voluntário conectado
if (
    ($_SESSION['tipo_conta'] ?? '') !== 'voluntario' ||
    empty($_SESSION['id_voluntario'])
) {
    header("Location: login.php");
    exit;
}

// Recebe os dados enviados pelo formulário
$id_campanha = (int)($_POST['id_campanha'] ?? 0);
$confirmacao = $_POST['confirmacao'] ?? '';

// Recupera o ID do voluntário pela sessão
$id_voluntario = (int)$_SESSION['id_voluntario'];

// Valida os campos obrigatórios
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

    // Verifica se a campanha está ativa
    if (strtolower(trim($campanha['status'])) !== 'ativa') {
        header("Location: detalhes-oportunidade.php?id={$id_campanha}&status=erro");
        exit;
    }

    // Verifica se o voluntário já está inscrito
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

    // Cadastra a inscrição
    $objInscricao = [
        'id_campanha'   => $id_campanha,
        'id_voluntario' => $id_voluntario,
        'status'        => 'aguardando',
        'horas'         => 0
    ];

    create($pdo, "inscricoes", $objInscricao);

    // Redireciona com mensagem de sucesso
    header("Location: detalhes-oportunidade.php?id={$id_campanha}&status=sucesso");
    exit;

} catch (PDOException $e) {

    // Registra o erro para facilitar a identificação
    error_log("Erro ao realizar inscrição: " . $e->getMessage());

    header("Location: detalhes-oportunidade.php?id={$id_campanha}&status=erro");
    exit;
}
