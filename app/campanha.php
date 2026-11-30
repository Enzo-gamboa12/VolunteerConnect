

<?php

require_once __DIR__ . '/init.php';

// Inicia a sessão
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica se existe uma instituição logada
$idInstituicao = (int) ($_SESSION['id_instituicao'] ?? 0);

if (
    !isset($_SESSION['tipo']) ||
    $_SESSION['tipo'] !== 'instituicao' ||
    $idInstituicao <= 0
) {
    header('Location: login.php?erro=acesso_negado');
    exit;
}

// Busca a instituição no banco
$instituicao = read(
    $pdo,
    'instituicoes',
    'id = ?',
    [$idInstituicao]
);

// Verifica se encontrou
if (!$instituicao) {
    die('Instituição não encontrada. Faça login novamente.');
}


// Link do painel
$linkMeuPainel = 'painel-instituicao.php';

// Opções iguais às do banco de dados
$disponibilidades = [
    'Manhã',
    'Tarde',
    'Noite',
    'Fim de Semana',
    'Qualquer Horário'
];

$statusCampanha = [
    'Planejada',
    'Ativa',
    'Encerrada',
    'Cancelada'
];

$tiposCampanha = [
    'Saúde',
    'Tecnologia',
    'Educação'
];

// Opções dos campos
function campanhaOpcoes($lista, $selecionado)
{
    $html = '<option value="">Selecione</option>';

    foreach ($lista as $valor) {

        $marcada = ($valor === $selecionado) ? 'selected' : '';

        $html .= '<option value="' . indexEsc($valor) . '" ' . $marcada . '>';
        $html .= indexEsc($valor);
        $html .= '</option>';
    }

    return $html;
}

// Dados do formulário
$d = [
    'nome' => '',
    'descricao' => '',
    'endereco' => '',
    'horario' => '',
    'disponibilidade' => '',
    'status' => 'Planejada',
    'tipo' => '',
    'vagas' => '',
    'vagasTotais' => ''
];

$erros = [];
$sucesso = '';

// Mensagem de sucesso
if (isset($_SESSION['campanha_cadastrada'])) {

    $sucesso = 'Campanha cadastrada com sucesso!';

    unset($_SESSION['campanha_cadastrada']);
}

// Recebe os dados do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($d as $campo => $valor) {

        $recebido = $_POST[$campo] ?? '';

        $d[$campo] = is_string($recebido)
            ? trim($recebido)
            : '';
    }

    // Validação do nome
    if ($d['nome'] === '') {
        $erros[] = 'Informe o nome da campanha.';
    }

    if (strlen($d['nome']) > 100) {
        $erros[] = 'O nome deve ter no máximo 100 caracteres.';
    }

    // Validação da descrição
    if (strlen($d['descricao']) > 65535) {
        $erros[] = 'A descrição está muito grande.';
    }

    // Validação do endereço
    if ($d['endereco'] === '') {
        $erros[] = 'Informe o endereço.';
    }

    if (strlen($d['endereco']) > 200) {
        $erros[] = 'O endereço deve ter no máximo 200 caracteres.';
    }

    // Validação do horário
    $horario = $d['horario'];

    if (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $horario)) {

        $erros[] = 'Informe um horário válido.';

    } else {

        $horario .= ':00';
    }

    // Validação da disponibilidade
    if (!in_array($d['disponibilidade'], $disponibilidades, true)) {
        $erros[] = 'Selecione uma disponibilidade válida.';
    }

    // Validação do status
    if (!in_array($d['status'], $statusCampanha, true)) {
        $erros[] = 'Selecione um status válido.';
    }

    // Validação do tipo
    if (!in_array($d['tipo'], $tiposCampanha, true)) {
        $erros[] = 'Selecione um tipo válido.';
    }

    // Validação das vagas
    $vagas = filter_var(
        $d['vagas'],
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0]]
    );

    $vagasTotais = filter_var(
        $d['vagasTotais'],
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($vagas === false) {
        $erros[] = 'Informe uma quantidade válida de vagas.';
    }

    if ($vagasTotais === false) {
        $erros[] = 'Informe o total de vagas.';
    }

    if (
        $vagas !== false &&
        $vagasTotais !== false &&
        $vagas > $vagasTotais
    ) {
        $erros[] = 'As vagas disponíveis não podem ser maiores que o total.';
    }

    // Salva no banco de dados
    if (empty($erros)) {

        try {

            $id = create($pdo, 'campanhas', [

                'id_instituicao' => (int) $instituicao['id'],

                'nome' => $d['nome'],

                'descricao' => $d['descricao'],

                'endereco' => $d['endereco'],

                'horario' => $horario,

                'disponibilidade' => $d['disponibilidade'],

                'status' => $d['status'],

                'tipo' => $d['tipo'],

                'vagas' => $vagas,

                'vagasTotais' => $vagasTotais

            ]);

            if ((int) $id > 0) {

                $_SESSION['campanha_cadastrada'] = true;

                header('Location: campanha.php');
                exit;

            } else {

                $erros[] = 'Não foi possível confirmar o cadastro.';
            }

        } catch (Exception $erro) {

            error_log($erro->getMessage());

            $erros[] = 'Erro ao salvar a campanha. Verifique os dados e tente novamente.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nova campanha | VolunteerConnect</title>

    <link rel="stylesheet" href="css/campanha.css">

</head>

<body>

    <header class="cabecalho">

        <a class="link-logo" href="index.php">

            <img
                class="logo"
                src="imagens/logo-volunteerconnect.png"
                alt="Logo VolunteerConnect"
            >

            <span>Volunteer<span>Connect</span></span>

        </a>

        <nav class="menu">

            <a href="oportunidades.php">Encontre Oportunidades</a>

            <a href="<?= indexEsc($linkMeuPainel) ?>">Meu Painel</a>

            <a href="sobre.php">Sobre Nós</a>

        </nav>

        <a href="painel-instituicao.php">

            <div class="menu-usuario">

                <span class="avatar-usuario">

                    <?= indexIniciais((string) $instituicao['nome']) ?>

                </span>

                <span>

                    <?= indexEsc($instituicao['nome']) ?>

                </span>

            </div>

        </a>

    </header>


    <main class="signup-shell">

        <div class="forms-grid campanha-unica">

            <section
                class="form-card campaign-card"
                id="nova-campanha"
                aria-labelledby="campaign-title-heading"
            >

                <div class="form-card-heading">

                    <div>

                        <h2 id="campaign-title-heading">
                            Divulgue uma campanha
                        </h2>

                        <p>
                            As instituições podem cadastrar uma ação e encontrar voluntários.
                        </p>

                    </div>

                </div>


                <?php if ($sucesso !== ''): ?>

                    <div class="form-success" role="status">

                        <?= indexEsc($sucesso) ?>

                    </div>

                <?php endif; ?>


                <?php if (!empty($erros)): ?>

                    <div class="form-error" role="alert">

                        <ul>

                            <?php foreach ($erros as $mensagem): ?>

                                <li><?= indexEsc($mensagem) ?></li>

                            <?php endforeach; ?>

                        </ul>

                    </div>

                <?php endif; ?>


                <form method="POST" action="">

                    <label for="campaign-title">
                        Título da campanha
                    </label>

                    <input
                        id="campaign-title"
                        name="nome"
                        type="text"
                        maxlength="100"
                        placeholder="Ex.: Aulas de reforço escolar"
                        required
                        value="<?= indexEsc($d['nome']) ?>"
                    >


                    <label for="campaign-description">

                        Descrição
                        <span class="optional-label">(opcional)</span>

                    </label>

                    <textarea
                        id="campaign-description"
                        name="descricao"
                        rows="3"
                        placeholder="Explique o objetivo e como os voluntários podem ajudar..."
                    ><?= indexEsc($d['descricao']) ?></textarea>


                    <label for="campaign-address">
                        Endereço
                    </label>

                    <input
                        id="campaign-address"
                        name="endereco"
                        type="text"
                        maxlength="200"
                        placeholder="Rua, número, bairro, cidade"
                        required
                        value="<?= indexEsc($d['endereco']) ?>"
                    >


                    <div class="two-fields">

                        <div>

                            <label for="campaign-tipo">
                                Tipo
                            </label>

                            <select
                                id="campaign-tipo"
                                name="tipo"
                                required
                            >

                                <?= campanhaOpcoes($tiposCampanha, $d['tipo']) ?>

                            </select>

                        </div>


                        <div>

                            <label for="campaign-status">
                                Status
                            </label>

                            <select
                                id="campaign-status"
                                name="status"
                                required
                            >

                                <?= campanhaOpcoes($statusCampanha, $d['status']) ?>

                            </select>

                        </div>

                    </div>


                    <div class="two-fields">

                        <div>

                            <label for="campaign-time">
                                Horário
                            </label>

                            <input
                                id="campaign-time"
                                name="horario"
                                type="time"
                                required
                                value="<?= indexEsc($d['horario']) ?>"
                            >

                        </div>


                        <div>

                            <label for="campaign-availability">
                                Disponibilidade
                            </label>

                            <select
                                id="campaign-availability"
                                name="disponibilidade"
                                required
                            >

                                <?= campanhaOpcoes($disponibilidades, $d['disponibilidade']) ?>

                            </select>

                        </div>

                    </div>


                    <div class="two-fields">

                        <div>

                            <label for="campaign-vacancies">
                                Vagas disponíveis
                            </label>

                            <input
                                id="campaign-vacancies"
                                name="vagas"
                                type="number"
                                min="0"
                                placeholder="Ex.: 10"
                                required
                                value="<?= indexEsc($d['vagas']) ?>"
                            >

                        </div>


                        <div>

                            <label for="campaign-total">
                                Total de vagas
                            </label>

                            <input
                                id="campaign-total"
                                name="vagasTotais"
                                type="number"
                                min="1"
                                placeholder="Ex.: 10"
                                required
                                value="<?= indexEsc($d['vagasTotais']) ?>"
                            >

                        </div>

                    </div>


                    <div class="campaign-actions">

                        <a
                            class="button button-outline"
                            href="campanha.php"
                        >
                            Limpar campos
                        </a>

                        <button
                            class="botao-principal"
                            type="submit"
                        >

                            Publicar campanha <span>↗</span>

                        </button>

                    </div>

                </form>

            </section>

        </div>

    </main>


    <footer>

        <p>
            &copy; <?= date('Y') ?> VolunteerConnect.
            Todos os direitos reservados.
        </p>

    </footer>

</body>

</html>
