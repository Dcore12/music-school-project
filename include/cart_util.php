<?php
// include/cart_util.php
if (session_status() === PHP_SESSION_NONE) session_start();

function cart_get() {
  if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
  return $_SESSION['cart'];
}

function cart_save($cart) { $_SESSION['cart'] = $cart; }

function cart_add($workshop_id, $titulo, $preco, $qty=1) {
  $cart = cart_get();
  $key = (string)$workshop_id;
  if (isset($cart[$key])) {
    $cart[$key]['qty'] += $qty;
  } else {
    $cart[$key] = ['id'=>$workshop_id,'titulo'=>$titulo,'preco'=>$preco,'qty'=>$qty];
  }
  cart_save($cart);
}

function cart_update($workshop_id, $qty) {
  $cart = cart_get();
  $key = (string)$workshop_id;
  if (isset($cart[$key])) {
    if ($qty <= 0) unset($cart[$key]);
    else $cart[$key]['qty'] = $qty;
  }
  cart_save($cart);
}

function cart_remove($workshop_id) {
  $cart = cart_get();
  unset($cart[(string)$workshop_id]);
  cart_save($cart);
}

function cart_clear() { $_SESSION['cart'] = []; }

function cart_count() {
  $n=0; foreach(cart_get() as $it) $n += (int)$it['qty'];
  return $n;
}

function cart_total() {
  $t=0; foreach(cart_get() as $it) $t += $it['preco']*$it['qty'];
  return $t;
}
