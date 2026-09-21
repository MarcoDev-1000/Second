<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Second é um sistema de agendamento e gerenciamento de salas e laboratórios institucionais.">
    <meta name="author" content="João Vitor, Iago, Marco Aurélio, Thally, Raphael">
    <meta name="keywords" content="Second, agendamento, salas, laboratórios, instituições, escola, gerenciamento">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="/PurpleChairSenai/css/union.css"> -->
    <link rel="stylesheet" href="/PurpleChairSenai/css/pag_inicioindex.css">
    <title>Second - Agendamento de salas</title>
    <?php include("../includes/website_icon.php") ?>
</head>

<body>
    <header>
        <div class="logo">
            <h1>Second</h1>
            <small>Cada segundo conta</small>
        </div>
        <nav>
            <a href="#sobre">Sobre nós</a>
            <a href="#recursos">Recursos</a>
            <a href="#contato">Contato</a>
            <a href="login/login.php" class="btn-login">Entrar</a>
        </nav>
    </header>
    <main>
        <section class="hero">
            <div class="hero-content">
                <span>ORGANIZAÇÃO, PRATICIDADE E CONTROLE</span>
                <h2>
                    Seu espaço,
                    <strong>no momento certo.</strong>
                </h2>
                <p>
                    O Second é um sistema desenvolvido para facilitar o
                    agendamento e o gerenciamento de salas e laboratórios
                    institucionais.
                </p>
                <div class="hero-buttons">
                    <a href="login/login.php" class="btn-primary">
                        Acessar sistema
                    </a>
                    <a href="#sobre" class="btn-secondary">
                        Conheça o Second
                    </a>
                </div>
            </div>
        </section>
        <section id="sobre" class="section">
            <div class="section-title">
                <span>SOBRE O SECOND</span>
                <h2>
                    Mais organização para seus espaços
                </h2>
            </div>
            <div class="about-content">
                <p>
                    O Second foi criado para tornar o gerenciamento de
                    ambientes institucionais mais simples e organizado.
                </p>
                <p>
                    Por meio do sistema, usuários podem consultar e realizar
                    agendamentos, enquanto administradores possuem ferramentas
                    para gerenciar salas, setores e usuários.
                </p>
                <p>
                    Nosso objetivo é reduzir conflitos de horários e facilitar
                    o controle dos espaços disponíveis.
                </p>
            </div>
        </section>
        <section id="recursos" class="section">
            <div class="section-title">
                <span>RECURSOS</span>
                <h2>
                    Tudo em um só lugar
                </h2>
            </div>
            <div class="cards">
                <article class="card">
                    <h3>Agendamento</h3>
                    <p>
                        Organize a utilização de salas e laboratórios
                        de forma simples e prática.
                    </p>
                </article>
                <article class="card">
                    <h3>Gerenciamento</h3>
                    <p>
                        Administradores podem controlar usuários,
                        setores e ambientes.
                    </p>
                </article>
                <article class="card">
                    <h3>Organização</h3>
                    <p>
                        Tenha uma visão mais clara da utilização
                        dos espaços institucionais.
                    </p>
                </article>
            </div>
        </section>
        <section id="equipe" class="section">
            <div class="section-title">
                <span>NOSSA EQUIPE</span>
                <h2>
                    Desenvolvido por estudantes
                </h2>
            </div>
            <p>
                O Second é um projeto desenvolvido por João Vitor,
                Iago, Marco Aurélio, Thally e Raphael como parte do
                Projeto Integrador do SENAI.
            </p>
            <div class="nossa_equipe">
                <div class="pessoa">
                    <img class="foto_equipe" src="" alt="Foto do João vitor">
                    <p>João Vitor</p>
                    <small>Função 1</small>
                </div>
                <div>
                    <img class="foto_equipe" src="" alt="Foto do Iago">
                    <p>Iago</p>
                    <small>Função 2</small>
                </div>
                <div>
                    <img class="foto_equipe" src="" alt="Foto do Marco Aurélio">
                    <p>Marco Aurélio</p>
                    <small>Função 3</small>
                </div>
                <div>
                    <img class="foto_equipe" src="" alt="Foto do Thally">
                    <p>Thally</p>
                    <small>Função 4</small>
                </div>
                <div>
                    <img class="foto_equipe" src="" alt="Foto do Raphael">
                    <p>Raphael</p>
                    <small>Função 5</small>
                </div>
            </div>
        </section>
        <section id="contato" class="section contact">
            <div class="section-title">
                <span>FALE CONOSCO</span>
                <h2>
                    Entre em contato
                </h2>
            </div>
            <p>
                Tem alguma dúvida, sugestão ou gostaria de saber mais
                sobre o projeto?
            </p>
            <a href="mailto:secondfirjan@gmail.com" class="btn-primary">
                Entrar em contato
            </a>
        </section>
    </main>
    <footer>
        <p>
            &copy; Second Agendamentos. Todos os direitos reservados.
        </p>
        <p>
            Projeto Integrador SENAI
        </p>
    </footer>
</body>

</html>