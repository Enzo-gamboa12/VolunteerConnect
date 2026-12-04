
<?php

require_once __DIR__ . "/init.php";

// Ativa a exibição de erros temporariamente para diagnóstico
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Verifica o método de envio
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: oportunidades.php");
    exit;
}

// Verifica a sessão
if (
    ($_SESSION['tipo_conta'] ?? '') !== 'voluntario' ||
    empty($_SESSION['id_voluntario'])
) {
    header("Location: login.php");
    exit;
}

$id_campanha = (int)($_POST['id_campanha'] ?? 0);
$id_voluntario = (int)$_SESSION['id_voluntario'];
$confirmacao = $_POST['confirmacao'] ?? '';

if ($id_campanha <= 0 || $confirmacao !== '1') {
    die("Erro: ID da campanha ou confirmação inválidos.");
}

try {

    // Verifica campanha
    $campanha = read(
        $pdo,
        "campanhas",
        "id = ?",
        [$id_campanha]
    );

    if (!$campanha) {
        die("Erro: campanha não encontrada.");
    }

    if (strtolower(trim($campanha['status'])) !== 'ativa') {
        die("Erro: campanha não está ativa.");
    }

    // Verifica inscrição existente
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

    // Salva inscrição
    $objInscricao = [
        'id_campanha' => $id_campanha,
        'id_voluntario' => $id_voluntario,
        'status' => 'aguardando',
        'horas' => 0
    ];

    $resultado = create($pdo, "inscricoes", $objInscricao);

    if ($resultado === false) {
        die("Erro: não foi possível salvar a inscrição.");
    }

    header("Location: detalhes-oportunidade.php?id={$id_campanha}&status=sucesso");
    exit;

} catch (Throwable $e) {

    echo "<h2>Erro ao realizar inscrição</h2>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";

}
