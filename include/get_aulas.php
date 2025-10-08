<?php
// include/get_aulas.php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php'; // $conn

$professor = isset($_GET['professor']) ? $_GET['professor'] : null;
$date = isset($_GET['date']) ? $_GET['date'] : null;
$week_start = isset($_GET['week_start']) ? $_GET['week_start'] : null;

$response = ['success' => false, 'data' => [], 'error' => null];

if (!$professor) {
    $response['error'] = 'Falta o parâmetro professor.';
    echo json_encode($response); exit;
}

if ($date) {
    $stmt = $conn->prepare("SELECT id, nome, apelido, email, telefone, professor, data_aula, hora_inicio, duracao_min, status FROM aulas_marcadas WHERE professor = ? AND data_aula = ?");
    $stmt->bind_param("ss", $professor, $date);
    $stmt->execute();
    $res = $stmt->get_result();
    $rows = $res->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    $response['success'] = true;
    $response['data'] = $rows;
    echo json_encode($response);
    exit;
}

if ($week_start) {
    // espera week_start no formato YYYY-MM-DD
    $start = $week_start;
    // calcula end = start + 6 dias
    $endStmt = $conn->prepare("SELECT DATE_ADD(?, INTERVAL 6 DAY) AS week_end");
    $endStmt->bind_param("s", $start);
    $endStmt->execute();
    $endRes = $endStmt->get_result()->fetch_assoc();
    $end = $endRes['week_end'];
    $endStmt->close();

    $stmt = $conn->prepare("SELECT id, nome, apelido, email, telefone, professor, data_aula, hora_inicio, duracao_min, status FROM aulas_marcadas WHERE professor = ? AND data_aula BETWEEN ? AND ? ORDER BY data_aula, hora_inicio");
    $stmt->bind_param("sss", $professor, $start, $end);
    $stmt->execute();
    $res = $stmt->get_result();
    $rows = $res->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    $response['success'] = true;
    $response['data'] = $rows;
    echo json_encode($response);
    exit;
}

$response['error'] = 'Falta date ou week_start.';
echo json_encode($response);
exit;
