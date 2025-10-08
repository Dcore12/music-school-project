<?php
session_start();
require_once 'db.php';
require_once 'cart_util.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT id, titulo, local, data, horario, preco FROM workshops WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$ws = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$ws) {
    echo "<h3 style='color:red'>Workshop não encontrado!</h3>";
    echo "<p>ID pedido: " . htmlspecialchars($id) . "</p>";
    exit;
}

$flash = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($ws['titulo']) ?> | Workshop</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
  <div class="container">
      <a class="navbar-brand" href="../index.php"><img src="../imagens/Di_Sopro_Logo_-removebg-preview.png" width="120" height="80" alt="Logótipo Di Sopro" /></a>
    <div>
      <a href="cart.php" class="btn btn-outline-light">Carrinho (<?= cart_count() ?>)</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <?php if ($flash): ?><div class="alert alert-success"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
  <div class="card shadow-sm">
    <div class="card-body">
      <h3 class="mb-1"><?= htmlspecialchars($ws['titulo']) ?></h3>
      <p class="text-muted mb-3"><?= htmlspecialchars($ws['local']) ?> · <?= htmlspecialchars(date('d/m/Y', strtotime($ws['data']))) ?> · <?= htmlspecialchars($ws['horario']) ?></p>
      <h4 class="mb-4">Preço: <?= number_format($ws['preco'], 2, ',', ' ') ?> €</h4>

      <form action="add_to_cart.php" method="post" class="row g-2">
        <input type="hidden" name="id" value="<?= (int)$ws['id'] ?>">
        <div class="col-auto">
          <label class="form-label">Quantidade</label>
          <input type="number" class="form-control" name="qty" min="1" value="1" required>
        </div>
        <div class="col-auto align-self-end">
          <button class="btn btn-dark">Adicionar ao carrinho</button>
        </div>
      </form>

      <a href="../index.php#workshops" class="btn btn-link mt-3" style="text-decoration: none">Voltar</a>
    </div>
  </div>
</div>
</body>
</html>
