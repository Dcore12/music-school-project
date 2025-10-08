<?php 
session_start();
require_once 'db.php';
require_once 'cart_util.php';

if (!isset($_SESSION['user_id'])) {
  $_SESSION['flash'] = "Precisa de iniciar sessão para finalizar a compra.";
  header("Location: login.php"); 
  exit;
}

$cart = cart_get();
if (!$cart) { 
  header("Location: cart.php"); 
  exit; 
}

$total = cart_total();

// cria cabeçalho do bilhete
$stmt = $conn->prepare("INSERT INTO bilhetes (user_id, total, status) VALUES (?, ?, 'pago')");
$stmt->bind_param("id", $_SESSION['user_id'], $total);
$stmt->execute();
$bilhete_id = $stmt->insert_id;
$stmt->close();

// cria itens do bilhete
$it = $conn->prepare("INSERT INTO bilhete_itens (bilhete_id, workshop_id, qty, preco_unit) VALUES (?, ?, ?, ?)");
foreach($cart as $item){
  $wid = (int)$item['id'];
  $qty = (int)$item['qty'];
  $pre = (float)$item['preco'];
  $it->bind_param("iiid", $bilhete_id, $wid, $qty, $pre);
  $it->execute();
}
$it->close();

cart_clear();
$_SESSION['flash'] = "Compra concluída com sucesso!";
header("Location: purchase_success.php?id=".$bilhete_id);
exit;
