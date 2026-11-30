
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
