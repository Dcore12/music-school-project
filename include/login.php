<?php
session_start();
require_once 'db.php';

// Garantir que existe o admin
$admin_username = 'admin';
$admin_email = 'admin@admin.com';
$admin_password = password_hash('1234', PASSWORD_DEFAULT);
$admin_role = 'admin';

// Verificar se já existe
$stmt = $conn->prepare("SELECT id FROM utilizadores WHERE username = ?");
$stmt->bind_param("s", $admin_username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $stmt_insert = $conn->prepare("INSERT INTO utilizadores (nome, email, username, password, role) VALUES (?, ?, ?, ?, ?)");
    $nome_admin = "Administrador";
    $stmt_insert->bind_param("sssss", $nome_admin, $admin_email, $admin_username, $admin_password, $admin_role);
    $stmt_insert->execute();
    $stmt_insert->close();
}
$stmt->close();

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_email = isset($_POST['username_email']) ? trim($_POST['username_email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if ($username_email === '' || $password === '') {
        $erro = "Preencha todos os campos.";
    } else {
        // Procurar por username ou email
        $stmt = $conn->prepare("SELECT id, nome, username, email, password, role FROM utilizadores WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username_email, $username_email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $user = $resultado->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // Guardar sessão (compatível com index.php e admin.php)
                $_SESSION['id'] = $user['id'];
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nome'] = $user['nome'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header("Location: admin.php");
                } else {
                    header("Location: ../index.php");
                }
                exit;
            } else {
                $erro = "Palavra-passe incorreta.";
            }
        } else {
            $erro = "Utilizador ou email não encontrado.";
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
  <title>Login | Escola de Música</title>
  <meta name="description" content="Página de login da Escola de Música Di Sopro." />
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

<div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="card p-4 shadow" style="max-width: 400px; width: 100%;">
        <h2 class="text-center mb-3">Iniciar Sessão</h2>
        <?php if ($erro): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="mb-3">
                <label for="username_email" class="form-label">Utilizador ou Email</label>
                <input type="text" class="form-control" id="username_email" name="username_email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Palavra-passe</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-dark w-100">Entrar</button>
        </form>
        <div class="text-center mt-3">
            <a href="register.php">Ainda não tem conta? Registe-se</a>
        </div>
    </div>
</div>

</body>
</html>
