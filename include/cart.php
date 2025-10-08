<?php
session_start();
require_once 'db.php';
require_once 'cart_util.php';

$msg = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD']==='POST') {
  if (isset($_POST['update'])) {
    foreach ($_POST['qty'] as $wid => $q) cart_update((int)$wid, max(0,(int)$q));
    $_SESSION['flash'] = "Carrinho atualizado.";
    header("Location: cart.php"); exit;
  }
  if (isset($_POST['clear'])) {
    cart_clear();
    $_SESSION['flash'] = "Carrinho limpo.";
    header("Location: cart.php"); exit;
  }
}
$cart = cart_get();
?>
<!doctype html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <title>Carrinho | Di Sopro</title>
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
  <?php if ($msg): ?><div class="alert alert-info"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

  <h3 class="mb-3">Carrinho</h3>
  <?php if (!$cart): ?>
    <div class="alert alert-secondary">O seu carrinho está vazio.</div>
    <a href="../index.php#workshops" class="btn btn-dark">Ver workshops</a>
  <?php else: ?>
    <form method="post">
      <div class="table-responsive">
        <table class="table align-middle">
          <thead class="table-dark">
            <tr><th>Workshop</th><th>Preço</th><th>Qtd</th><th>Subtotal</th></tr>
          </thead>
          <tbody>
            <?php foreach($cart as $item): ?>
              <tr>
                <td><?= htmlspecialchars($item['titulo']) ?></td>
                <td><?= number_format($item['preco'],2,',',' ') ?> €</td>
                <td style="max-width:120px">
                  <input type="number" class="form-control" name="qty[<?= (int)$item['id'] ?>]" min="0" value="<?= (int)$item['qty'] ?>">
                </td>
                <td><?= number_format($item['preco']*$item['qty'],2,',',' ') ?> €</td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="3" class="text-end">Total</th>
              <th><?= number_format(cart_total(),2,',',' ') ?> €</th>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary" name="update">Atualizar</button>
        <button class="btn btn-outline-danger" name="clear" onclick="return confirm('Limpar carrinho?')">Limpar</button>
        <a class="btn btn-dark ms-auto" href="checkout.php">Finalizar compra</a>
      </div>
    </form>
  <?php endif; ?>
</div>
</body>
</html>
