<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Escola de Música | Visita</title>
  <meta name="description" content="Conheça as instalações da Escola de Música Di Sopro. Explore o nosso estúdio, salas e espaços criativos através desta visita virtual." />
  <meta name="keywords" content="Escola de Música, Visita, Estúdio, Lourinhã, Aulas de Música" />
  <meta name="author" content="Duarte Santos" />
  <meta name="robots" content="index, follow" />

  <!-- CSS -->
  <link rel="stylesheet" href="../css/style.css" />
  <link rel="stylesheet" href="../css/style_home.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

  <style>
    /* Carrossel */
    .carousel-item {
      min-height: 400px;
      height: 70vh;
      background-size: cover;
      background-position: center;
    }

    .carousel-indicators [data-bs-target] {
      background-color: #fad092;
    }

    /* Mobile: carrossel mais compacto */
    @media (max-width: 576px) {
      .carousel-item {
        min-height: 250px;
        height: 50vh;
      }
    }

    /* Footer */
    footer {
      background: #24242f;
      color: white;
      padding: 2rem 1rem;
      text-align: center;
    }

    footer img {
      width: 200px;
      height: auto;
      margin: 1rem 0;
    }

    footer .social-icons {
      margin: 1rem 0;
    }

    footer .social-icons a {
      color: white;
      font-size: 1.5rem;
      margin: 0 0.75rem;
      transition: transform 0.3s ease, color 0.3s ease;
    }

    footer .social-icons a:hover {
      transform: scale(1.2);
      color: #fad092;
    }

    footer p {
      color: white;
      font-size: 0.9rem;
      margin-top: 1rem;
    }

    footer a {
      color: white;
      text-decoration: none;
    }

    footer a:hover {
      color: #fad092;
      text-decoration: underline;
    }
  </style>
</head>
<body>

<header>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">
        <img src="../imagens/Di_Sopro_Logo_-removebg-preview.png" width="120" height="80" alt="Logótipo Di Sopro" />
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a href="../index.php#home" class="nav-link">Início</a></li>
          <li class="nav-item"><a href="marcar_aulas.php" class="nav-link">Aulas</a></li>
          <?php if(isset($_SESSION['admin'])): ?>
            <li class="nav-item"><a href="admin.php" class="nav-link">Admin</a></li>
            <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
          <?php else: ?>
            <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
</header>

<!-- CARROSSEL -->
<div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="2" aria-label="Slide 3"></button>
    <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="3" aria-label="Slide 4"></button>
    <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="4" aria-label="Slide 5"></button>
    <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="5" aria-label="Slide 6"></button>
    <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="6" aria-label="Slide 7"></button>
    <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="7" aria-label="Slide 8"></button>
    <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="8" aria-label="Slide 9"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active" style="background-image: url('../imagens/escola/escola6-768x768.jpg.webp');"></div>
    <div class="carousel-item" style="background-image: url('../imagens/escola/image00001-768x512.webp');"></div>
    <div class="carousel-item" style="background-image: url('../imagens/escola/image00007-768x512.webp');"></div>
    <div class="carousel-item" style="background-image: url('../imagens/escola/image00008-768x512.webp');"></div>
    <div class="carousel-item" style="background-image: url('../imagens/escola/image00020-683x1024.webp');"></div>
    <div class="carousel-item" style="background-image: url('../imagens/escola/image00027-683x1024.webp');"></div>
    <div class="carousel-item" style="background-image: url('../imagens/escola/image00033-683x1024.webp');"></div>
    <div class="carousel-item" style="background-image: url('../imagens/escola/image00036-768x512.webp');"></div>
    <div class="carousel-item" style="background-image: url('../imagens/escola/image00037-683x1024.webp');"></div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Anterior</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Seguinte</span>
  </button>
</div>

<!-- FOOTER -->
<footer>
  <h2 data-aos="zoom-in" data-aos-duration="1000">Siga-nos</h2>
  <p style="margin-top: 1rem; font-style: italic">A voz é o nosso instrumento. A paixão é o nosso caminho.</p>
  <img src="../imagens/logo_simples-removebg-preview.png" alt="Logótipo simples Di Sopro" />
  <div class="social-icons">
    <a href="https://www.facebook.com/" target="_blank"><i class="fab fa-facebook"></i></a>
    <a href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram"></i></a>
    <a href="https://open.spotify.com/" target="_blank"><i class="fab fa-spotify"></i></a>
  </div>
  <p>&copy; <a href="mailto:duarte.n.santos@gmail.com" target="_blank">Duarte Santos 2025</a> |
    <a href="politica-privacidade.html" target="_blank">Política de Privacidade</a> |
    <a href="faq.php" target="_blank">FAQ</a></p>
</footer>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script>
</body>
</html>
