<?php
session_start();
require_once 'db.php';

// Garante que o utilizador está autenticado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$erro = '';
$sucesso = '';

// Busca os dados atuais do utilizador
$stmt = $conn->prepare("SELECT nome, email, username, foto_perfil FROM utilizadores WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($nome_atual, $email_atual, $username_atual, $foto_atual);
$stmt->fetch();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Upload de foto
    $novo_nome_foto = $foto_atual; // mantém a existente por omissão
    if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['foto_perfil']['name'], PATHINFO_EXTENSION);
        $permitidas = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array(strtolower($ext), $permitidas)) {
            $novo_nome_foto = 'uploads/foto_' . $user_id . '.' . $ext;
            move_uploaded_file($_FILES['foto_perfil']['tmp_name'], '../' . $novo_nome_foto);
        } else {
            $erro = "Formato de imagem inválido. Use JPG, PNG ou GIF.";
        }
    }

    if (!$erro) {
        // Atualiza password se preenchida
        if (!empty($password)) {
            if ($password !== $confirm_password) {
                $erro = "As palavras-passe não coincidem.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE utilizadores SET nome=?, email=?, username=?, password=?, foto_perfil=? WHERE id=?");
                $stmt->bind_param("sssssi", $nome, $email, $username, $hashedPassword, $novo_nome_foto, $user_id);
            }
        } else {
            $stmt = $conn->prepare("UPDATE utilizadores SET nome=?, email=?, username=?, foto_perfil=? WHERE id=?");
            $stmt->bind_param("ssssi", $nome, $email, $username, $novo_nome_foto, $user_id);
        }

        if (!$erro && $stmt->execute()) {
            $sucesso = "Perfil atualizado com sucesso!";
            // Atualiza variáveis para mostrar valores atualizados
            $nome_atual = $nome;
            $email_atual = $email;
            $username_atual = $username;
            $foto_atual = $novo_nome_foto;
        } else if (!$erro) {
            $erro = "Erro ao atualizar perfil.";
        }
        if (isset($stmt)) $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Editar Perfil | Escola de Música</title>
  <link rel="stylesheet" href="../css/style.css" />
  <link rel="stylesheet" href="../css/style_home.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
</head>
<body>

<header>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="../index.php"><img src="../imagens/Di_Sopro_Logo_-removebg-preview.png" width="120" height="80" alt="Logótipo Di Sopro" /></a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a href="../index.php" class="nav-link">Início</a></li>
          <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>
</header>

<main class="d-flex align-items-center justify-content-center" style="min-height: 85vh;">
    <div class="card p-4 shadow" style="max-width: 500px; width: 100%;">
        <h2 class="text-center mb-3">Editar Perfil</h2>
        <?php if ($erro): ?>
            <div class="alert alert-danger"><?= $erro ?></div>
        <?php endif; ?>
        <?php if ($sucesso): ?>
            <div class="alert alert-success"><?= $sucesso ?></div>
        <?php endif; ?>

        <?php if ($foto_atual): ?>
            <div class="text-center mb-3">
                <img src="../<?= htmlspecialchars($foto_atual) ?>" alt="Foto de Perfil" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
            </div>
        <?php endif; ?>

        <form method="post" action="" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome Completo</label>
                <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($nome_atual) ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email_atual) ?>" required>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label">Utilizador</label>
                <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($username_atual) ?>" required>
            </div>
            <div class="mb-3">
                <label for="foto_perfil" class="form-label">Foto de Perfil</label>
                <input type="file" class="form-control" id="foto_perfil" name="foto_perfil" accept="image/*">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Nova Palavra-passe</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Deixe em branco para manter">
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Confirmar Nova Palavra-passe</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirme a nova palavra-passe">
            </div>
            <button type="submit" class="btn btn-dark w-100">Guardar Alterações</button>
        </form>
    </div>
</main>

<footer>
  <h2 data-aos="zoom-in" data-aos-duration="1000">Siga-nos</h2>
  <p style="margin-top: 1rem; font-style: italic">A voz é o nosso instrumento. A paixão é o nosso caminho.</p>
  <img src="../imagens/logo_simples-removebg-preview.png" alt="Logótipo simples Di Sopro" />
  <div class="social-icons">
    <a href="#"><i class="fab fa-facebook"></i></a>
    <a href="#"><i class="fab fa-instagram"></i></a>
    <a href="#"><i class="fab fa-spotify"></i></a>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init();</script>
</body>
</html>
