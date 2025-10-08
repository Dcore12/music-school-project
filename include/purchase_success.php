<?php
session_start();
require_once 'db.php';

$id = (int)($_GET['id'] ?? 0);
$hdr = $conn->query("SELECT b.id, b.total, b.created_at, u.nome 
                     FROM bilhetes b LEFT JOIN utilizadores u ON u.id=b.user_id 
                     WHERE b.id=$id")->fetch_assoc();
$it = $conn->query("SELECT i.qty, i.preco_unit, w.titulo 
                    FROM bilhete_itens i 
                    JOIN workshops w ON w.id=i.workshop_id 
                    WHERE i.bilhete_id=$id");
?>
<!doctype html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <title>Compra efetuada</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <h3>Obrigado pela sua compra!</h3>
      <?php if ($hdr): ?>
        <p class="mb-1">Nº Encomenda: <strong>#<?= (int)$hdr['id'] ?></strong></p>
        <p class="mb-1">Cliente: <?= htmlspecialchars($hdr['nome'] ?? 'Visitante') ?></p>
        <p class="mb-3">Data: <?= htmlspecialchars($hdr['created_at']) ?></p>
        <h5>Itens</h5>
        <ul>
          <?php while($row = $it->fetch_assoc()): ?>
            <li><?= (int)$row['qty'] ?> × <?= htmlspecialchars($row['titulo']) ?> — <?= number_format($row['preco_unit'],2,',',' ') ?> €</li>
          <?php endwhile; ?>
        </ul>
        <h4>Total: <?= number_format($hdr['total'],2,',',' ') ?> €</h4>
      <?php else: ?>
        <p>Compra não encontrada.</p>
      <?php endif; ?>
      <a href="../index.php" class="btn btn-dark mt-3">Voltar à página inicial</a>
    </div>
  </div>
</div>
</body>
</html>
