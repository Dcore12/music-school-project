<?php
session_start();
require_once 'db.php';
require_once 'cart_util.php';

$id  = (int)($_POST['id'] ?? 0);
$qty = max(1, (int)($_POST['qty'] ?? 1));

$stmt = $conn->prepare("SELECT id, titulo, preco FROM workshops WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$ws = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($ws) {
  cart_add($ws['id'], $ws['titulo'], (float)$ws['preco'], $qty);
  $_SESSION['flash'] = "Adicionado ao carrinho.";
  header("Location: workshop.php?id=".$ws['id']);
} else {
  $_SESSION['flash'] = "Workshop não encontrado.";
  header("Location: ../index.php#workshops");
}
