
<?php

// Ativa o diagnóstico ANTES de carregar os outros arquivos
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Evita que saídas acidentais impeçam os redirecionamentos
ob_start();

require_once __DIR__ . "/init.php";

echo "<h2>Iniciando processamento da inscrição...</h2>";

// Verifica o método
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("ERRO: O formulário não enviou os dados por POST.");
}

echo "<p>POST recebido corretamente.</p>";

// Verifica a sessão
if (
    ($_SESSION['tipo_conta'] ?? '') !== 'voluntario' ||
    empty($_SESSION['id_voluntario'])
) {
    exit("ERRO: Voluntário não identificado na sessão.");
}

$id_voluntario = (int) $_SESSION['id_voluntario'];
$id_campanha = (int) ($_POST['id_campanha'] ?? 0);
$confirmacao = $_POST['confirmacao'] ?? '';

echo "<p>ID do voluntário: $id_voluntario</p>";
echo "<p>ID da campanha: $id_campanha</p>";
echo "<p>Confirmação: " . htmlspecialchars($confirmacao) . "</p>";

if ($id_campanha <= 0 || $confirmacao !== '1') {
    exit("ERRO: Os campos obrigatórios não foram recebidos.");
}

try {

    echo "<p>Verificando campanha...</p>";

    $campanha = read(
        $pdo,
        "campanhas",
        "id = ?",
        [$id_campanha]
    );

    if (!$campanha) {
        exit("ERRO: Campanha não encontrada.");
    }

    echo "<p>Campanha encontrada: " .
        htmlspecialchars($campanha['nome']) . "</p>";

    if (strtolower(trim($campanha['status'])) !== 'ativa') {
        exit("ERRO: Campanha não está ativa.");
    }

    echo "<p>Verificando inscrição existente...</p>";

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

    echo "<p>Preparando cadastro...</p>";

    $dados = [
        'id_campanha' => $id_campanha,
        'id_voluntario' => $id_voluntario,
        'status' => 'aguardando',
        'horas' => 0
    ];

    create($pdo, "inscricoes", $dados);

    echo "<p>Inscrição salva no banco!</p>";

    header("Location: detalhes-oportunidade.php?id=$id_campanha&status=sucesso");
    exit;

} catch (Throwable $e) {

    echo "<h3>ERRO ENCONTRADO:</h3>";

    echo "<pre>" .
        htmlspecialchars($e->getMessage()) .
        "</pre>";
}
