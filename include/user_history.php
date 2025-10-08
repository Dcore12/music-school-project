<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$uid = (int)$_SESSION['user_id'];
$compras = $conn->query("SELECT id, total, status, created_at FROM bilhetes WHERE user_id=$uid ORDER BY created_at DESC");
?>
<!doctype html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <title>As minhas compras</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
  <h3>As minhas compras</h3>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead class="table-dark">
        <tr><th>#</th><th>Data</th><th>Total</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php while($c = $compras->fetch_assoc()): ?>
          <tr>
            <td>#<?= (int)$c['id'] ?></td>
            <td><?= htmlspecialchars($c['created_at']) ?></td>
            <td><?= number_format($c['total'],2,',',' ') ?> €</td>
            <td><?= htmlspecialchars($c['status']) ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <a href="../index.php" class="btn btn-dark">Voltar</a>
</div>
</body>
</html>
