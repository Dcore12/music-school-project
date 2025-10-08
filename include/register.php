<?php
session_start();
require_once 'db.php'; // ligação $conn

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Verificar se as passwords coincidem
    if ($password !== $confirm_password) {
        $erro = "As palavras-passe não coincidem.";
    } else {
        // Verificar se já existe utilizador ou email
        $stmt = $conn->prepare("SELECT id FROM utilizadores WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $erro = "Já existe um utilizador com este email ou nome de utilizador.";
        } else {
            // Inserir novo utilizador
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user';

            $stmtInsert = $conn->prepare("INSERT INTO utilizadores (nome, email, username, password, role) VALUES (?, ?, ?, ?, ?)");
            $stmtInsert->bind_param("sssss", $nome, $email, $username, $hashedPassword, $role);

            if ($stmtInsert->execute()) {
                $sucesso = "Registo efetuado com sucesso! Redirecionando para login...";
                header("refresh:2;url=login.php");
            } else {
                $erro = "Erro ao registar: " . $conn->error;
            }

            $stmtInsert->close();
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registo | Escola de Música</title>
  <meta name="description" content="Página de registo de utilizadores da Escola de Música Di Sopro." />
  <link rel="stylesheet" href="../css/style.css" />
  <link rel="stylesheet" href="../css/style_home.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
  <style>
    main { min-height: 85vh; }
  </style>
</head>
<body>

<header>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="../index.php"><img src="../imagens/Di_Sopro_Logo_-removebg-preview.png" width="120" height="80" alt="Logótipo Di Sopro" /></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a href="../index.php#home" class="nav-link">Início</a></li>
          <li class="nav-item"><a href="marcar_aulas.php" class="nav-link">Aulas</a></li>
          <li><a href="#" class="nav-link"><i class="fa fa-search"></i></a></li>
        </ul>
      </div>
    </div>
  </nav>
</header>

<main class="d-flex align-items-center justify-content-center">
    <div class="card p-4 shadow" style="max-width: 450px; width: 100%;">
        <h2 class="text-center mb-3">Criar Conta</h2>
        <?php if ($erro): ?>
            <div class="alert alert-danger"><?= $erro ?></div>
        <?php endif; ?>
        <?php if ($sucesso): ?>
            <div class="alert alert-success"><?= $sucesso ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome Completo</label>
                <input type="text" class="form-control" id="nome" name="nome" autocomplete="name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" autocomplete="email" required>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label">Utilizador</label>
                <input type="text" class="form-control" id="username" name="username" autocomplete="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Palavra-passe</label>
                <input type="password" class="form-control" id="password" name="password" autocomplete="new-password" required>
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Confirmar Palavra-passe</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" autocomplete="new-password" required>
            </div>
            <button type="submit" class="btn btn-dark w-100">Registar</button>
        </form>
        <div class="text-center mt-3">
            <a href="login.php">Já tem conta? <strong>Faça login aqui</strong></a>
        </div>
    </div>
</main>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init();</script>
</body>
</html>
