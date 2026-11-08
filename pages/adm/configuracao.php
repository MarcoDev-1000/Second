<?php

require_once __DIR__ . "/../../script/verifica_adm.php";
require_once __DIR__ . "/../../script/conexao.php";
require_once __DIR__ . "/../../script/funcoes.php";

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações - Firjan</title>
    <?php include("../../includes/style.php") ?>
    <link rel="stylesheet" href="../../css/styleIndex.css?v=<?php echo time() ?>">
    <link rel="stylesheet" href="../../css/pag_styleconfig.css?v=<?php echo time() ?>">
</head>

<body>
    <?php include("../../includes/header.php") ?>
    <?php include("../../includes/nav_adm.php") ?>

    <main>
        <section class="header">
            <div class="cumprimento">
                <h2>Configurações</h2>
                <p>

                </p>
            </div>
        </section>
        <section class="config-section">
            <div class="config-section-header">
                <div class="config-section-icon">
                    <i class="fa-regular fa-clock"></i>
                </div>
                <div>
                    <h3>Funcionamento</h3>
                    <p>Configure os horários e as regras dos agendamentos.</p>
                </div>
            </div>

            <div class="config-grid">

                <a href="hora_funcionamento.php" class="config-card">
                    <div class="config-card-top">
                        <div class="config-card-icon">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                    </div>
                    <h4>Horário de funcionamento</h4>
                    <p>
                        Defina os dias e horários em que as salas
                        estarão disponíveis para utilização.
                    </p>
                </a>

                <!--                 <article class="config-card">
                    <div class="config-card-top">
                        <div class="config-card-icon">
                            <i class="fa-regular fa-calendar"></i>
                        </div>

                        <span class="config-status">
                            Em breve
                        </span>
                    </div>

                    <h4>Regras de agendamento</h4>

                    <p>
                        Estabeleça limites de duração, antecedência
                        e outras regras para os eventos.
                    </p>
                </article> -->

            </div>
        </section>
        <!--<section class="config-section">

            <div class="config-section-header">
                <div class="config-section-icon">
                    <i class="fa-solid fa-sliders"></i>
                </div>

                <div>
                    <h3>Gerenciamento</h3>
                    <p>Controle os recursos e os acessos do sistema.</p>
                </div>
            </div>

            <div class="config-grid">

                <article class="config-card">
                    <div class="config-card-top">
                        <div class="config-card-icon">
                            <i class="fa-solid fa-door-open"></i>
                        </div>

                        <span class="config-status">
                            Em breve
                        </span>
                    </div>

                    <h4>Disponibilidade das salas</h4>

                    <p>
                        Configure a disponibilidade dos ambientes
                        e suas condições de utilização.
                    </p>
                </article>

                <article class="config-card">
                    <div class="config-card-top">
                        <div class="config-card-icon">
                            <i class="fa-regular fa-bell"></i>
                        </div>

                        <span class="config-status">
                            Em breve
                        </span>
                    </div>

                    <h4>Notificações</h4>

                    <p>
                        Configure alertas, lembretes e avisos
                        relacionados aos agendamentos.
                    </p>
                </article>

                <article class="config-card">
                    <div class="config-card-top">
                        <div class="config-card-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>

                        <span class="config-status">
                            Em breve
                        </span>
                    </div>

                    <h4>Usuários e permissões</h4>

                    <p>
                        Gerencie permissões administrativas
                        e regras de acesso dos usuários.
                    </p>
                </article>

                <article class="config-card">
                    <div class="config-card-top">
                        <div class="config-card-icon">
                            <i class="fa-solid fa-gear"></i>
                        </div>

                        <span class="config-status">
                            Em breve
                        </span>
                    </div>

                    <h4>Preferências do sistema</h4>

                    <p>
                        Consulte e ajuste as configurações
                        gerais da plataforma.
                    </p>
                </article>

            </div>
         </section>
                <section class="config-section">

                    <div class="config-section-header">
                        <div class="config-section-icon">
                            <i class="fa-solid fa-circle-info"></i>
                        </div>

                        <div>
                            <h3>Informações</h3>
                            <p>Detalhes sobre o sistema.</p>
                        </div>
                    </div>

                    <div class="config-info">
                        <div>
                            <span class="config-info-label">
                                Sistema
                            </span>
                            <strong>
                                Controle de Salas
                            </strong>
                        </div>

                        <div>
                            <span class="config-info-label">
                                Projeto
                            </span>
                            <strong>
                                Projeto Integrador - SENAI
                            </strong>
                        </div>

                        <div>
                            <span class="config-info-label">
                                Versão
                            </span>
                            <strong>
                                1.0.0
                            </strong>
                        </div>
                    </div> -->

        </section>

    </main>

    <?php include("../../includes/mensagem.php") ?>
    <?php include("../../includes/script.php") ?>

</body>

</html>