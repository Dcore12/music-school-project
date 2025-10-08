<?php
// include/processar_marcacao.php
session_start();
require_once 'db.php';

// Verificar se todos os campos obrigatórios foram preenchidos
if (
    empty($_POST['nome']) ||
    empty($_POST['apelido']) ||
    empty($_POST['telefone']) ||
    empty($_POST['email']) ||
    empty($_POST['professor']) ||
    empty($_POST['data_aula']) ||
    empty($_POST['hora_inicio'])
) {
    $_SESSION['error'] = "Por favor, preencha todos os campos obrigatórios.";
    header("Location: marcar_aulas.php");
    exit;
}

// Sanitizar inputs
$nome        = trim($_POST['nome']);
$apelido     = trim($_POST['apelido']);
$telefone    = trim($_POST['telefone']);
$email       = trim($_POST['email']);
$professor   = trim($_POST['professor']);
$data_aula   = $_POST['data_aula'];
$hora_inicio = $_POST['hora_inicio'];
$mensagem    = !empty($_POST['mensagem']) ? trim($_POST['mensagem']) : null;

// Definições fixas
$duracao_min = 120;
$status      = 'confirmada';

try {
    $stmt = $conn->prepare("
        INSERT INTO aulas_marcadas 
        (nome, apelido, telefone, email, professor, data_aula, hora_inicio, duracao_min, mensagem, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "ssssssssss",
        $nome,
        $apelido,
        $telefone,
        $email,
        $professor,
        $data_aula,
        $hora_inicio,
        $duracao_min,
        $mensagem,
        $status
    );
    $stmt->execute();

    $_SESSION['success'] = "A sua aula foi marcada com sucesso!";
    header("Location: marcar_aulas.php");
    exit;

} catch (mysqli_sql_exception $e) {
    $_SESSION['error'] = "Erro ao marcar aula: " . $e->getMessage();
    header("Location: marcar_aulas.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Marcação de Aula | Di Sopro</title>
  <link rel="stylesheet" href="../css/style.css" />
  <link rel="stylesheet" href="../css/style_home.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
</head>
<body>
<header>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="../index.php"><img src="../imagens/Di_Sopro_Logo_-removebg-preview.png" width="120" height="80" alt="Logótipo Di Sopro" /></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a href="../index.php#home" class="nav-link">Início</a></li>
          <li class="nav-item"><a href="marcar_aulas.php" class="nav-link">Marcar Aulas</a></li>
          <?php if (isset($_SESSION['role']) && $_SESSION['role']==='admin'): ?>
            <li class="nav-item"><a href="admin.php" class="nav-link">Admin</a></li>
          <?php endif; ?>
          <?php if (isset($_SESSION['user_id'])): ?>
            <li class="nav-item"><a href="editar_perfil.php" class="nav-link">Editar Perfil</a></li>
            <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
          <?php else: ?>
            <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
            <li class="nav-item"><a href="register.php" class="nav-link">Registar</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
</header>

<main class="container my-5" style="max-width:800px;">
  <?php if ($erro): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
    <a href="marcar_aulas.php" class="btn btn-secondary">Voltar</a>
  <?php else: ?>
    <div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div>
    <a href="../index.php" class="btn btn-dark">Voltar à página inicial</a>
    <a href="marcar_aulas.php" class="btn btn-outline-dark ms-2">Marcar outra aula</a>
    <?php if (isset($_SESSION['role']) && $_SESSION['role']==='admin'): ?>
      <a href="admin.php?tab=aulas" class="btn btn-outline-primary ms-2">Ver no Admin</a>
    <?php endif; ?>
  <?php endif; ?>
</main>

<footer class="text-center py-4">
  <p>&copy; Duarte Santos 2025</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
