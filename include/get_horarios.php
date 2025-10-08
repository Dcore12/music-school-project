<?php
// include/get_horarios.php
require_once 'db.php';
header('Content-Type: application/json; charset=utf-8');

$prof   = isset($_GET['professor']) ? trim($_GET['professor']) : '';
$data   = isset($_GET['data']) ? trim($_GET['data']) : '';

if ($prof === '' || $data === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data)) {
  echo json_encode([]);
  exit;
}

$dw = date('w', strtotime($data)); // 0=Dom, 1=Seg, ... 6=Sáb

// janelas por dia
if ($dw >= 1 && $dw <= 5) {          // Seg-Sex
  $start = '11:00:00'; $end = '22:00:00';
} elseif ($dw == 6) {                 // Sábado
  $start = '08:00:00'; $end = '13:00:00';
} else {                              // Domingo
  echo json_encode([]); exit;
}

// gera slots de 2h
$slots = [];
$inicio = strtotime("$data $start");
$fecho  = strtotime("$data $end");
$dur = 120 * 60; // 2h em segundos

while ($inicio + $dur <= $fecho) {
  $slots[] = date('H:i', $inicio);
  $inicio += $dur;
}

// obtém aulas confirmadas deste professor na data
$stmt = $conn->prepare("SELECT hora_inicio, duracao_min FROM aulas_marcadas WHERE professor=? AND data_aula=? AND status='confirmada'");
$stmt->bind_param("ss", $prof, $data);
$stmt->execute();
$res = $stmt->get_result();
$ocupados = [];
while ($r = $res->fetch_assoc()) {
  $s = strtotime("$data ".$r['hora_inicio']);
  $e = $s + ((int)$r['duracao_min'] * 60);
  $ocupados[] = [$s, $e];
}

$livres = [];
foreach ($slots as $h) {
  $s = strtotime("$data $h:00");
  $e = $s + $dur;
  $overlap = false;
  foreach ($ocupados as [$os,$oe]) {
    if ($s < $oe && $e > $os) { $overlap = true; break; }
  }
  if (!$overlap) $livres[] = $h;
}

echo json_encode($livres);
