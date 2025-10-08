<?php
session_start();
require_once 'include/db.php';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Escola de Música | Di Sopro</title>
    <meta name="description" content="Escola de música vocal e instrumental em Lourinhã. Aulas de canto, workshops criativos e professores profissionais." />
    <meta name="keywords" content="Escola de Música, Canto, Voz, Instrumentos, Workshops, Lourinhã, Aulas de Música" />
    <meta name="author" content="Duarte Santos" />
    <meta name="robots" content="index, follow" />

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/style_home.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
</head>
<body>

    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <img src="imagens/Di_Sopro_Logo_-removebg-preview.png" width="120" height="80" alt="Logótipo Di Sopro" />
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a href="#home" class="nav-link active">História</a></li>
                        <li class="nav-item"><a href="#sobre" class="nav-link">Sobre</a></li>
                        <li class="nav-item"><a href="#aulas" class="nav-link">Professores</a></li>
                        <li class="nav-item"><a href="#workshops" class="nav-link">Workshops</a></li>
                        <li class="nav-item"><a href="#contactos" class="nav-link">Contactos</a></li>
                        <li class="nav-item position-relative">
                            <a href="#" class="nav-link" id="searchToggle">
                                <i class="fa fa-search"></i>
                            </a>
                            <!-- Caixa de pesquisa vai logo aqui -->
                            <div id="searchBox" class="search-box hidden">
                                <input type="text" id="searchInput" placeholder="Pesquisar..." />
                                <button onclick="fecharPesquisa()">x</button>
                                <small id="searchCount" class="search-count"></small>
                            </div>
                        </li>

                        <?php if (isset($_SESSION['id'])): ?>
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                                <li class="nav-item"><a href="include/admin.php" class="nav-link">Administração</a></li>
                            <?php endif; ?>
                            <li class="nav-item">
                                <span class="nav-link">Olá, <?= htmlspecialchars($_SESSION['nome']) ?></span>
                            </li>
                            <li class="nav-item"><a href="include/editar_perfil.php" class="nav-link">Perfil</a></li>
                            <li class="nav-item"><a href="include/logout.php" class="nav-link">Logout</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a href="include/login.php" class="nav-link">Login</a></li>
                            <li class="nav-item"><a href="include/register.php" class="nav-link">Registar</a></li>
                        <?php endif; ?>
                        
                        <?php 
                        if (session_status() === PHP_SESSION_NONE) session_start();
                        require_once __DIR__.'/include/cart_util.php';
                        ?>
                        <!-- ...dentro do menu -->
                        <li class="nav-item"><a href="include/cart.php" class="nav-link">Carrinho (<?= cart_count() ?>)</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <section class="hero-banner">
        <div class="hero-content" data-aos="fade-up" data-aos-duration="1200">
            <h1>A Escola mais <span id="typed1"></span> da Lourinhã para quem ama <span id="typed2"></span>.</h1>
            <a href="include/marcar_aulas.php" class="btn-hero">Marcar Aulas</a>
        </div>
    </section>

    <!-- SECTION HOME -->
    <section class="page-section" id="home">
        <div class="container">
            <div class="text-center">
                <h2 data-aos="zoom-in" data-aos-duration="1000">História</h2>
                <h3 class="section-subheading text-muted">Escola de Música Di Sopro</h3>
            </div>
            <ul class="timeline">
                <li data-aos="fade-up" data-aos-duration="1200">
                    <div class="timeline-image">
                        <img class="rounded-circle img-fluid" src="imagens/Di_Sopro_Logo.png" alt="Logotipo" />
                    </div>
                    <div class="timeline-panel">
                        <div class="timeline-heading">
                            <h4><strong>Novembro 2021</strong></h4>
                            <h5 class="subheading">O Início de Tudo</h5>
                        </div>
                        <div class="timeline-body">
                            <p class="text-muted">
                                Foi em Novembro de 2021 que nasceu a ideia de criar um espaço
                                onde a música fosse mais do que ensino — fosse uma experiência
                                transformadora. Inspirada pela paixão pelo canto e pela
                                necessidade de um ambiente dedicado à expressão vocal e
                                artística, Diana Matos começou a delinear aquilo que viria a
                                tornar-se a Escola de Música Di Sopro.
                            </p>
                        </div>
                    </div>
                </li>
                <li class="timeline-inverted" data-aos="fade-left" data-aos-duration="1200">
                    <div class="timeline-image">
                        <img class="rounded-circle img-fluid" src="imagens/escola_de_musica_nossa_senhora_do_cabo.jpg" alt="Escola" />
                    </div>
                    <div class="timeline-panel">
                        <div class="timeline-heading">
                            <h4><strong>Outubro 2022</strong></h4>
                            <h5 class="subheading">Abertura da Escola</h5>
                        </div>
                        <div class="timeline-body">
                            <p class="text-muted">
                                Após meses de preparação, a Escola abriu oficialmente portas
                                em Outubro de 2022. Num espaço acolhedor no coração da
                                Lourinhã, começaram as primeiras aulas com um grupo pequeno
                                mas muito dedicado de alunos. Desde o início, o foco esteve na
                                qualidade do ensino, na proximidade com os alunos e numa
                                abordagem personalizada ao percurso musical de cada um.
                            </p>
                        </div>
                    </div>
                </li>
                <li data-aos="fade-up" data-aos-duration="1200">
                    <div class="timeline-image">
                        <img class="rounded-circle img-fluid" src="imagens/escola/image00036-768x512.webp" alt="Estudio1" />
                    </div>
                    <div class="timeline-panel">
                        <div class="timeline-heading">
                            <h4><strong>Dezembro 2023</strong></h4>
                            <h5 class="subheading">Transição para Serviço Completo</h5>
                        </div>
                        <div class="timeline-body">
                            <p class="text-muted">
                                No final de 2023, a Escola passou a oferecer um serviço
                                completo. Foram integrados novos professores especializados em
                                áreas como produção musical, piano e expressão artística. A
                                aposta no ensino multidisciplinar e na organização de eventos,
                                workshops e masterclasses tornou a Escola num verdadeiro
                                centro de cultura musical local.
                            </p>
                        </div>
                    </div>
                </li>
                <li class="timeline-inverted" data-aos="fade-right" data-aos-duration="1200">
                    <div class="timeline-image">
                        <img class="rounded-circle img-fluid" src="imagens/escola/image00039-768x512.webp" alt="Estudio2" />
                    </div>
                    <div class="timeline-panel">
                        <div class="timeline-heading">
                            <h4><strong>Fevereiro 2025</strong></h4>
                            <h5 class="subheading">Fase II: Expansão</h5>
                        </div>
                        <div class="timeline-body">
                            <p class="text-muted">
                                Com a crescente procura e reconhecimento na região, iniciou-se
                                a Fase II em Fevereiro de 2025: a expansão. Foram criadas
                                novas salas, alargada a oferta formativa e lançadas parcerias
                                com artistas e instituições. A Escola de Música Di Sopro
                                assume-se hoje como um projeto de futuro, sempre guiado pela
                                paixão, criatividade e excelência.
                            </p>
                        </div>
                    </div>
                </li>
                <li class="timeline-inverted" data-aos="zoom-in" data-aos-duration="1200">
                    <div class="timeline-image">
                        <a href="include/login.php" class="historia">
                            <h4>
                                Faz parte
                                <br />
                                da nossa
                                <br />
                                História!
                            </h4>
                        </a>
                    </div>
                </li>
            </ul>
        </div>
    </section>
    <canvas id="wave-home" class="wave-canvas" height="120"></canvas>

    <!-- SECTION: SOBRE -->
    <section id="sobre"> 
        <h2 style="text-align: center" data-aos="zoom-in" data-aos-duration="1000">
            Sobre a Escola
        </h2>

        <div class="flip-cards-container">
            <!-- Estúdio #1 -->
            <div class="flip-card" onclick="this.classList.toggle('flipped')">
                <div class="flip-inner">
                    <div class="flip-front">
                        <img src="imagens/escola/escola6-768x768.jpg.webp" alt="Estudio #1" data-gallery="escola" data-aos="zoom-in-right" data-aos-duration="1000" />
                    </div>
                    <div class="flip-back">
                        <h3><i class="fas fa-bullseye icon"></i> Missão</h3>
                        <p>
                            Inspirar músicos de todas as idades a descobrirem a sua voz
                            interior, promovendo a expressão autêntica através da música.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Corredor -->
            <div class="flip-card" onclick="this.classList.toggle('flipped')">
                <div class="flip-inner">
                    <div class="flip-front">
                        <img src="imagens/escola/escola3-768x768.jpg.webp" alt="Corredor" data-gallery="escola" data-aos="zoom-in-up" data-aos-duration="1000" />
                    </div>
                    <div class="flip-back">
                        <h3><i class="fas fa-eye icon"></i> Visão</h3>
                        <p>
                            Tornar-nos uma referência nacional no ensino vocal e musical,
                            formando artistas confiantes, criativos e preparados para o
                            palco.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Estúdio #2 -->
            <div class="flip-card" onclick="this.classList.toggle('flipped')">
                <div class="flip-inner">
                    <div class="flip-front">
                        <img src="imagens/escola/escola7-768x768.jpg.webp" alt="Estudio #2" data-gallery="escola" data-aos="zoom-in-left" data-aos-duration="1000" />
                    </div>
                    <div class="flip-back">
                        <h3><i class="fas fa-heart icon"></i> Valores</h3>
                        <p>
                            Paixão pela arte, dedicação ao ensino e criatividade em cada
                            nota — pilares que definem tudo o que fazemos.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="visitar">
            <a href="include/visita.php" class="btn" target="_blank">Visite a Escola</a>
        </div>
    </section>
    <canvas id="wave-sobre" class="wave-canvas" height="100"></canvas>

    <!-- SECTION: AULAS -->
    <section id="aulas"> 
        <h2 style="text-align: center" data-aos="zoom-in" data-aos-duration="1000">
            Professores
        </h2>

        <div class="container">
            <div class="professores-carousel">
                <div class="professores-slides">
                    <!-- Professor 1 -->
                    <div class="professor-slide active">
                        <div class="professor-content">
                            <div class="professor-image">
                                <img src="imagens/professores/Sara-Megre-768x960.webp" alt="Sara Megre">
                            </div>
                            <div class="professor-info">
                                <h3>Sara Megre</h3>
                                <span class="specialty">Professora de Canto</span>
                                <p>
                                    Sara Megre iniciou o seu percurso musical com 8 anos, no
                                    Instituto Gregoriano de Lisboa, onde teve aulas de Formação
                                    Musical, Piano, Canto e Coro. Finalizou o curso Básico de 
                                    Canto Gregoriano, 5 anos, tendo participado nas óperas 
                                    "Onehama" de João Guilherme Ripper e "Dido e Eneias" de 
                                    Henry Purcell, como Sailor.
                                </p>
                                <a href="https://diogopintovocalstudios.com/professores/sara-megre/" target="_blank" class="btn">Saber mais</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Professor 2 -->
                    <div class="professor-slide">
                        <div class="professor-content">
                            <div class="professor-image">
                                <img src="imagens/professores/renata_marinho-768x960.webp" alt="Renata Marinho">
                            </div>
                            <div class="professor-info">
                                <h3>Renata Marinho</h3>
                                <span class="specialty">Professora de Canto</span>
                                <p>
                                    Renata Marinho, 24 anos e nortenha, descobriu a sua paixão
                                    pela música aos seus 6 anos a imitar o André Rieu que via na
                                    televisão. Começou o seu percurso musical no violino com 
                                    apenas 6 anos, tendo integrado o Conservatório Música do 
                                    Porto desde os seus 7 aos seus 18 anos em regime integrado.
                                </p>
                                <a href="https://diogopintovocalstudios.com/professores/renata-marinho/" target="_blank" class="btn">Saber mais</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Professor 3 -->
                    <div class="professor-slide">
                        <div class="professor-content">
                            <div class="professor-image">
                                <img src="imagens/professores/VanessaFerreira-768x960.jpg.webp" alt="Vanessa Ferreira">
                            </div>
                            <div class="professor-info">
                                <h3>Vanessa Ferreira</h3>
                                <span class="specialty">Professora de Canto</span>
                                <p>
                                    Começou a estudar música aos 6 anos na Academia de Música de
                                    Santa Cecília, onde teve aulas de formação musical, piano e
                                    coro. Aos 10 anos começou a ter aulas de canto com o prof. 
                                    Artur Carneiro, quando integrou o coro de câmara do colégio, 
                                    tendo participado em vários concertos, óperas, missas e sinfonias.
                                </p>
                                <a href="https://diogopintovocalstudios.com/professores/vanessa-ferreira/" target="_blank" class="btn">Saber mais</a>
                            </div>
                        </div>
                    </div>

                    <!-- Professor 4 -->
                    <div class="professor-slide">
                        <div class="professor-content">
                            <div class="professor-image">
                                <img src="imagens/professores/joaotaquelim-768x960.jpg.webp" alt="João Taquelim">
                            </div>
                            <div class="professor-info">
                                <h3>João Taquelim</h3>
                                <span class="specialty">Professor de Piano</span>
                                <p>
                                    João Taquelim é licenciado em Ciências Musicais pela
                                    Universidade Nova de Lisboa và concluiu o curso prático de
                                    Piano do Hot Club Portugal, tendo também frequentado
                                    workshops e masterclasses com Aaron Goldberg, João Paulo
                                    Esteves da Silva, Óscar Graça, Jorge Rossy, James Uhart e
                                    Mário Delgado, entre outros.<br />
                                    Foi músico residente em diversos hotéis, cruzeiros, bares e
                                    restaurantes e integrou a banda Muri Muri, do programa da
                                    RTP1 5 para a meia noite.
                                </p>
                                <a href="https://diogopintovocalstudios.com/professores/joao-taquelim/" target="_blank" class="btn">Saber mais</a>
                            </div>
                        </div>
                    </div>

                    <!-- Professor 5 -->
                    <div class="professor-slide">
                        <div class="professor-content">
                            <div class="professor-image">
                                <img src="imagens/professores/francisconilo-768x960.jpg" alt="Francisco Nilo">
                            </div>
                            <div class="professor-info">
                                <h3>Francisco Nilo</h3>
                                <span class="specialty">Professor de Produção Musical</span>
                                <p>
                                    Francisco Nilo iniciou a sua formação musical na Bloom Music
                                    Academy, onde teve formação de Guitarra e Piano Jazz. Fez o
                                    seu primeiro estágio como técnico de locuções na empresa
                                    Indigo.<br />
                                    Tirou o curso de 2 anos de Produção e Criação Musical na
                                    ETIC, tendo Miguel Ângelo dos Delfins como coordenador.<br />
                                    Enquanto guitarrista e pianista já tocou com artistas
                                    nacionais e internacionais, tais como David Carreira, Nena,
                                    Mobbers, Diogo Pinto, Mariana Reis, entre outros.
                                </p>
                                <a href="https://diogopintovocalstudios.com/professores/francisco-nilo/" target="_blank" class="btn">Saber mais</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Navegação -->
            <div class="carousel-nav">
                <button id="prev-btn">❮</button>
                <button id="next-btn">❯</button>
            </div>
            
            <!-- Miniaturas -->
            <ul class="professores-thumbnails">
                <li>
                    <label class="active">
                        <img src="imagens/professores/Sara-Megre-768x960.webp" alt="Sara Megre">
                    </label>
                </li>
                <li>
                    <label>
                        <img src="imagens/professores/renata_marinho-768x960.webp" alt="Renata Marinho">
                    </label>
                </li>
                <li>
                    <label>
                        <img src="imagens/professores/VanessaFerreira-768x960.jpg.webp" alt="Vanessa Ferreira">
                    </label>
                </li>
                <li>
                    <label>
                        <img src="imagens/professores/joaotaquelim-768x960.jpg.webp" alt="João Taquelim">
                    </label>
                </li>
                <li>
                    <label>
                        <img src="imagens/professores/francisconilo-768x960.jpg" alt="Francisco Nilo">
                    </label>
                </li>
            </ul>
        </div>
        <br />
        <!-- Feedback de alunos -->
        <div class="feedback-section">
            <h2 data-aos="zoom-in" data-aos-duration="1000">As vozes dos alunos</h2>
            <div class="feedback-carousel" id="feedback-carousel">
                <div class="feedback active">
                    <p class="testemunho">
                        Entrar nesta escola foi um ponto de viragem na minha vida musical.
                        Os professores não só me ensinaram técnica, mas também fizeram-me
                        acreditar na minha voz.
                    </p>
                    <small>Diana</small>
                </div>
                <div class="feedback">
                    <p class="testemunho">
                        Pensava que cantar era só um hobby... até descobrir o poder que a
                        música tem para transformar. Hoje, vivo a música com mais
                        intensidade e alegria graças à escola.
                    </p>
                    <small>Mara</small>
                </div>
                <div class="feedback">
                    <p class="testemunho">
                        Aqui encontrei mais do que aulas — encontrei motivação, apoio e um
                        ambiente onde cada nota que canto é valorizada. Sinto-me mais
                        segura e inspirada do que nunca.
                    </p>
                    <small>Mel</small>
                </div>
                <div class="feedback">
                    <p class="testemunho">
                        Sempre tive receio de cantar em público, mais desde que comecei
                        aqui, a minha confiança disparou. Sinto-me finalmente pronto para
                        partilhar a minha voz com o mundo.
                    </p>
                    <small>Luís</small>
                </div>
                <div class="feedback">
                    <p class="testemunho">
                        Cada aula é um momento especial. Os professores ouvem-nos,
                        motivam-nos e ajudam-nos a crescer com paciência e paixão. Sinto
                        que evoluo a cada semana.
                    </p>
                    <small>Inês</small>
                </div>
                <div class="feedback">
                    <p class="testemunho">
                        Nunca pensei aprender tanto num ambiente tão descontraído. Para
                        mim, a escola é mais do que um sítio para aprender — é onde me
                        redescobri como artista.
                    </p>
                    <small>Tomás</small>
                </div>
            </div>
            <a href="include/marcar_aulas.php" class="btn-hero">Marcar Aulas</a>
        </div>
    </section>
    <canvas id="wave-aulas" class="wave-canvas" height="100"></canvas>

    <!-- SECTION: WORKSHOPS -->
    <section id="workshops" class="workshops-section"> 
        <h2 style="text-align: center" data-aos="zoom-in" data-aos-duration="1000">
            Workshops
        </h2>
        <br />

        <div class="workshop-list">
            <?php
            $sql = "SELECT id, titulo, local, data, horario, preco FROM workshops ORDER BY data ASC";
            $res = $conn->query($sql);

            if ($res && $res->num_rows > 0):
                while ($w = $res->fetch_assoc()):
                    $preco = (int)$w['preco'];

                    // Se o preço for 0 → gerar valor aleatório entre 10 e 30 e atualizar na BD
                    if ($preco == 0) {
                        $preco = rand(10, 30);
                        $update = $conn->prepare("UPDATE workshops SET preco=? WHERE id=?");
                        $update->bind_param("ii", $preco, $w['id']);
                        $update->execute();
                        $update->close();
                    }
            ?>
                <div class="workshop">
                    <div class="workshop-info">
                        <h3><?= htmlspecialchars($w['titulo']) ?></h3>
                        <p><strong>Local:</strong> <?= htmlspecialchars($w['local']) ?></p>
                        <p><strong>Data:</strong> <?= date('d/m/Y', strtotime($w['data'])) ?></p>
                        <p><strong>Horário:</strong> <?= htmlspecialchars($w['horario']) ?></p>
                        <p><strong>Preço:</strong> <?= $preco ?> €</p>
                    </div>
                    <div class="workshop-action">
                        <a href="include/workshop.php?id=<?= (int)$w['id'] ?>" class="btn-comprar">Comprar Bilhete</a>
                    </div>
                </div>
            <?php
                endwhile;
            else:
            ?>
                <p class="text-center">Ainda não existem workshops registados.</p>
            <?php endif; ?>
        </div>
    </section>
    <canvas id="wave-workshops" class="wave-canvas" height="100"></canvas>

    <!-- SECTION: CONTACTOS -->
    <section id="contactos"> 
        <h2 style="text-align: center" data-aos="zoom-in" data-aos-duration="1000">
            Onde estamos
        </h2>
        <br />
        <!-- Mapa (substituir com iframe do Google Maps se quiseres) -->
        <div class="mapa" data-aos="fade-right" data-aos-duration="1200">
            <iframe
                style="width: 100%; height: 500px; border: 0"
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade"
                src="https://www.google.com/maps?q=39.23744554041517,-9.314291761549805&z=18&output=embed"
            >
            </iframe>
        </div>
        <div class="abrir-mapa" style="text-align: center; margin-top: 1rem">
            <a
                href="https://maps.google.com/?q=Rua%20Dr.%20Jo%C3%A3o%20das%20Regras,%2013%20-%20Lourinh%C3%A3"
                target="_blank"
                class="btn"
            >
                Ver no Google Maps
            </a>
        </div>
        <!-- Contactos -->
        <div class="info-contactos">
            <p class="contactos" data-aos="fade-up">
                <i class="fas fa-map-marker-alt"></i>
                <strong>Morada:</strong> Rua Dr. João das Regras, 13 - Lourinhã
            </p>
            <p class="contactos" data-aos="fade-up" data-aos-delay="100">
                <i class="fas fa-envelope"></i>
                <strong>Email:</strong>
                <a href="mailto:teste@teste.com">geral@di_sopro.com</a>
            </p>
            <p class="contactos" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-phone-alt"></i>
                <strong>Telefone:</strong> <a href="tel:+351912345678">912 345 678</a>
            </p>
        </div>
        <p
            style="text-align: center; font-style: italic; margin-bottom: 2rem"
            data-aos="fade-up"
        >
            Estamos no coração da Lourinhã. Venha visitar o nosso espaço, ouvir uma
            aula ou simplesmente respirar música connosco!
        </p>
    </section>

    <!-- FOOTER -->
    <footer> 
        <h2 data-aos="zoom-in" data-aos-duration="1000">Siga-nos</h2>

        <p style="margin-top: 1rem; font-style: italic">
            A voz é o nosso instrumento. A paixão é o nosso caminho.
        </p>

        <img
            src="imagens/logo_simples-removebg-preview.png"
            alt="Logótipo simples Di Sopro"
        />

        <div class="social-icons">
            <a href="https://www.facebook.com/" target="_blank"
            ><i class="fab fa-facebook"></i
            ></a>
            <a href="https://www.instagram.com/" target="_blank"
            ><i class="fab fa-instagram"></i
            ></a>
            <a href="https://open.spotify.com/" target="_blank"
            ><i class="fab fa-spotify"></i
            ></a>
        </div>

        <p>
            &copy;
            <a href="mailto:duarte.n.santos@gmail.com" target="_blank"
            >Duarte Santos 2025</a
            >
            |
            <a href="politica-privacidade.html" target="_blank"
            >Política de Privacidade</a
            >
            |
            <a href="include/faq.php" target="_blank">FAQ</a>
        </p>
    </footer>

    <button id="btn-topo" title="Voltar ao topo"><i class="fas fa-chevron-up"></i></button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
    <script>
        AOS.init();
        const lightbox = GLightbox({ selector: '.glightbox' });
        var typed1 = new Typed('#typed1', { strings: ['inovadora','especializada','única'], typeSpeed: 80, backSpeed: 40, backDelay: 1500, loop: true });
        var typed2 = new Typed('#typed2', { strings: ['canto','voz','música'], typeSpeed: 80, backSpeed: 40, backDelay: 1500, loop: true });

        const btnTopo = document.getElementById('btn-topo');
        window.addEventListener('scroll', () => { btnTopo.style.display = window.scrollY > 300 ? 'block' : 'none'; });
        btnTopo.addEventListener('click', () => { window.scrollTo({ top: 0, behavior: 'smooth' }); });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.professor-slide');
            const thumbnails = document.querySelectorAll('.professores-thumbnails label');
            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');
            let currentSlide = 0;
            
            // Função para mostrar um slide específico
            function showSlide(index) {
                // Esconde todos os slides
                slides.forEach(slide => {
                    slide.classList.remove('active');
                });
                
                // Remove a classe ativa de todas as miniaturas
                thumbnails.forEach(thumb => {
                    thumb.classList.remove('active');
                });
                
                // Mostra o slide selecionado
                slides[index].classList.add('active');
                
                // Ativa a miniatura correspondente
                thumbnails[index].classList.add('active');
                
                currentSlide = index;
            }
            
            // Event listeners para os botões de navegação
            prevBtn.addEventListener('click', function() {
                let newIndex = currentSlide - 1;
                if (newIndex < 0) {
                    newIndex = slides.length - 1;
                }
                showSlide(newIndex);
            });
            
            nextBtn.addEventListener('click', function() {
                let newIndex = currentSlide + 1;
                if (newIndex >= slides.length) {
                    newIndex = 0;
                }
                showSlide(newIndex);
            });
            
            // Event listeners para as miniaturas
            thumbnails.forEach((thumb, index) => {
                thumb.addEventListener('click', function() {
                    showSlide(index);
                });
            });
            
            // Auto-avanço dos slides (opcional)
            setInterval(function() {
                let newIndex = currentSlide + 1;
                if (newIndex >= slides.length) {
                    newIndex = 0;
                }
                showSlide(newIndex);
            }, 8000);
        });
    </script>
    <script src="js/script.js"></script>
</body>
</html>