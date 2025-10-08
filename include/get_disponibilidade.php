<?php
// include/get_disponibilidade.php
require_once 'db.php';
header('Content-Type: application/json; charset=utf-8');

// filtro opcional por professor, ex: ?professor=prof1
$prof = isset($_GET['professor']) ? trim($_GET['professor']) : '';

// mapa de cores por professor (iguais à legenda do marcar_aulas.php)
$cores = [
  'prof1' => '#e63946', // Sara Megre
  'prof2' => '#457b9d', // Renata Marinho
  'prof3' => '#2a9d8f', // Vanessa Ferreira
  'prof4' => '#f4a261', // João Taquelim
  'prof5' => '#6a4c93', // Francisco Nilo
];

$sql = "SELECT id, professor, nome, apelido, data_aula, hora_inicio, duracao_min
        FROM aulas_marcadas
        WHERE status='confirmada'";

if ($prof !== '') {
  $sql .= " AND professor = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $prof);
  $stmt->execute();
  $res = $stmt->get_result();
} else {
  $res = $conn->query($sql);
}

$events = [];
while ($r = $res->fetch_assoc()) {
  $start = $r['data_aula'].'T'.$r['hora_inicio'];
  $end   = date("Y-m-d\TH:i:s", strtotime($start." + {$r['duracao_min']} minutes"));

  $events[] = [
    'id'     => $r['id'],
    'title'  => "Ocupado",
    'start'  => $start,
    'end'    => $end,
    'color'  => $cores[$r['professor']] ?? '#dc3545', // fallback vermelho
    'aluno'  => $r['nome']." ".$r['apelido'],
    'prof'   => $r['professor']
  ];
}
echo json_encode($events);
