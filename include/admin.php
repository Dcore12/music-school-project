<?php
session_start();
require_once 'db.php';

// Apenas admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$msg = '';
$erro = '';

// WORKSHOPS: Inserir/Editar/Apagar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_workshop'])) {
    $titulo = trim($_POST['titulo'] ?? '');
    $local  = trim($_POST['local'] ?? '');
    $data   = trim($_POST['data'] ?? '');
    $horario= trim($_POST['horario'] ?? '');

    if ($titulo && $local && $data && $horario) {
        $stmt = $conn->prepare("INSERT INTO workshops (titulo, local, data, horario) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $titulo, $local, $data, $horario);
        $stmt->execute() ? $msg="Workshop inserido!" : $erro="Erro ao inserir workshop.";
        $stmt->close();
    } else { 
        $erro="Preencha todos os campos do workshop."; 
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar_workshop'])) {
    $id     = (int)($_POST['id'] ?? 0);
    $titulo = trim($_POST['titulo'] ?? '');
    $local  = trim($_POST['local'] ?? '');
    $data   = trim($_POST['data'] ?? '');
    $horario= trim($_POST['horario'] ?? '');
    
    if ($id && $titulo && $local && $data && $horario) {
        $stmt = $conn->prepare("UPDATE workshops SET titulo=?, local=?, data=?, horario=? WHERE id=?");
        $stmt->bind_param("ssssi", $titulo, $local, $data, $horario, $id);
        $stmt->execute() ? $msg="Workshop atualizado!" : $erro="Erro ao atualizar workshop.";
        $stmt->close();
    } else { 
        $erro="Preencha todos os campos do workshop."; 
    }
}

if (isset($_GET['apagar'])) {
    $id = (int)$_GET['apagar'];
    $conn->query("DELETE FROM workshops WHERE id=$id");
    $msg = "Workshop eliminado.";
}

// Pré-carregar para edição
$workshop_editar = null;
if (isset($_GET['editar'])) {
    $id = (int)$_GET['editar'];
    $res = $conn->query("SELECT * FROM workshops WHERE id=$id");
    $workshop_editar = $res ? $res->fetch_assoc() : null;
}

// UTILIZADORES: Inserir/Editar/Apagar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_utilizador'])) {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $role = $_POST['role'] ?? 'user';
    $password = trim($_POST['password'] ?? '');

    if ($nome && $email && $username && $role && $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO utilizadores (nome, email, username, role, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nome, $email, $username, $role, $hash);
        $stmt->execute() ? $msg="Utilizador inserido!" : $erro="Erro ao inserir utilizador.";
        $stmt->close();
    } else { 
        $erro = "Todos os campos do utilizador são obrigatórios."; 
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar_utilizador'])) {
    $id = (int)($_POST['id'] ?? 0);
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $role = $_POST['role'] ?? 'user';
    $password = trim($_POST['password'] ?? '');

    if ($id && $nome && $email && $username && $role) {
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE utilizadores SET nome=?, email=?, username=?, role=?, password=? WHERE id=?");
            $stmt->bind_param("sssssi", $nome, $email, $username, $role, $hash, $id);
        } else {
            $stmt = $conn->prepare("UPDATE utilizadores SET nome=?, email=?, username=?, role=? WHERE id=?");
            $stmt->bind_param("ssssi", $nome, $email, $username, $role, $id);
        }
        $stmt->execute() ? $msg="Utilizador atualizado!" : $erro="Erro ao atualizar utilizador.";
        $stmt->close();
    } else { 
        $erro = "Preencha os campos obrigatórios do utilizador."; 
    }
}

if (isset($_GET['apagar_user'])) {
    $id = (int)$_GET['apagar_user'];
    if ($id === (int)($_SESSION['user_id'] ?? 0)) {
        $erro = "Não pode apagar a sua própria conta iniciada.";
    } else {
        $conn->query("DELETE FROM utilizadores WHERE id=$id");
        $msg = "Utilizador eliminado.";
    }
}

// Pré-carregar utilizador
$util_editar = null;
if (isset($_GET['editar_user'])) {
    $uid = (int)$_GET['editar_user'];
    $resU = $conn->query("SELECT * FROM utilizadores WHERE id=$uid");
    $util_editar = $resU ? $resU->fetch_assoc() : null;
}

// AULAS: Alterar status / Apagar + Paginação
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['alterar_status'])) {
    $aula_id = (int)($_POST['aula_id'] ?? 0);
    $novo_status = $_POST['novo_status'] ?? '';
    
    if ($aula_id && in_array($novo_status, ['confirmada','cancelada'], true)) {
        $stmt = $conn->prepare("UPDATE aulas_marcadas SET status=? WHERE id=?");
        $stmt->bind_param("si", $novo_status, $aula_id);
        $stmt->execute() ? $msg="Status atualizado." : $erro="Erro ao atualizar status.";
        $stmt->close();
    } else {
        $erro = "Parâmetros de status inválidos.";
    }
}

if (isset($_GET['apagar_aula'])) {
    $aid = (int)$_GET['apagar_aula'];
    $conn->query("DELETE FROM aulas_marcadas WHERE id=$aid");
    $msg = "Aula eliminada.";
}

// Paginação (aba AULAS)
$itens_por_pagina = 10;
$pagina = isset($_GET['aulas_page']) ? max(1, (int)$_GET['aulas_page']) : 1;
$offset = ($pagina - 1) * $itens_por_pagina;

// Total aulas
$resTotal = $conn->query("SELECT COUNT(*) AS total FROM aulas_marcadas");
$total_aulas = ($resTotal && $resTotal->num_rows) ? (int)$resTotal->fetch_assoc()['total'] : 0;
$paginas = max(1, (int)ceil($total_aulas / $itens_por_pagina));

// Mapeamento de códigos para nomes reais
$professores_map = [
    'prof1' => 'Sara Megre',
    'prof2' => 'Renata Marinho',
    'prof3' => 'Vanessa Ferreira',
    'prof4' => 'João Taquelim',
    'prof5' => 'Francisco Nilo'
];

// Lista paginada
$sqlAulas = "SELECT id, nome, apelido, email, telefone, professor, data_aula, hora_inicio, duracao_min, status 
             FROM aulas_marcadas 
             ORDER BY data_aula DESC, hora_inicio DESC 
             LIMIT $offset, $itens_por_pagina";
$aulas = $conn->query($sqlAulas);

// Relatórios (sem views, direto)
$tot_workshops = 0; 
$tot_users = 0;
$r1 = $conn->query("SELECT COUNT(*) AS c FROM workshops"); 
if ($r1) {
    $tot_workshops=(int)$r1->fetch_assoc()['c'];
}
$r2 = $conn->query("SELECT COUNT(*) AS c FROM utilizadores"); 
if ($r2) {
    $tot_users=(int)$r2->fetch_assoc()['c'];
}

// Bilhetes vendidos por workshop (via bilhete_itens)
$bilhetes_por_ws = $conn->query("
    SELECT w.titulo, 
           SUM(bi.qty) AS total_bilhetes, 
           SUM(bi.qty * bi.preco_unit) AS receita
    FROM bilhete_itens bi
    JOIN workshops w ON bi.workshop_id = w.id
    JOIN bilhetes b ON bi.bilhete_id = b.id
    WHERE b.status = 'pago'
    GROUP BY w.id, w.titulo
    ORDER BY w.data ASC
");

// Compras (bilhetes)
$compras_admin = $conn->query("
    SELECT b.id, b.total, b.status, b.created_at, u.nome
    FROM bilhetes b
    LEFT JOIN utilizadores u ON u.id = b.user_id
    ORDER BY b.created_at DESC
    LIMIT 200
");
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Admin | Di Sopro</title>
    <link rel="stylesheet" href="../css/style.css" />
    <link rel="stylesheet" href="../css/style_home.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .nav-pills .nav-link.active { background: #212529; }
        .table thead th { white-space: nowrap; }
    </style>
</head>
<body>
    <!-- Header -->
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Administração</a>
            <div>
                <a href="../index.php" class="btn btn-outline-light me-2">Voltar</a>
                <a href="editar_perfil.php" class="btn btn-outline-info me-2">Editar Perfil</a>
                <a href="logout.php" class="btn btn-outline-warning">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if ($msg): ?>
            <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>
        <?php if ($erro): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <!-- Tabs -->
        <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= (!isset($_GET['tab']) || $_GET['tab']==='workshops') ? 'active' : '' ?>" 
                        id="tab-workshops" data-bs-toggle="pill" data-bs-target="#pane-workshops" type="button" role="tab">
                    Workshops
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= (isset($_GET['tab']) && $_GET['tab']==='utilizadores') ? 'active' : '' ?>" 
                        id="tab-utilizadores" data-bs-toggle="pill" data-bs-target="#pane-utilizadores" type="button" role="tab">
                    Utilizadores
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= (isset($_GET['tab']) && $_GET['tab']==='aulas') ? 'active' : '' ?>" 
                        id="tab-aulas" data-bs-toggle="pill" data-bs-target="#pane-aulas" type="button" role="tab">
                    Aulas
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= (isset($_GET['tab']) && $_GET['tab']==='compras') ? 'active' : '' ?>" 
                        data-bs-toggle="pill" data-bs-target="#pane-compras" type="button" role="tab">
                    Compras
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= (isset($_GET['tab']) && $_GET['tab']==='relatorios') ? 'active' : '' ?>" 
                        id="tab-relatorios" data-bs-toggle="pill" data-bs-target="#pane-relatorios" type="button" role="tab">
                    Relatórios
                </button>
            </li>
        </ul>

        <div class="tab-content" id="pills-tabContent">
            <!-- WORKSHOPS -->
            <div class="tab-pane fade <?= (!isset($_GET['tab']) || $_GET['tab']==='workshops') ? 'show active' : '' ?>" id="pane-workshops" role="tabpanel">
                <h3 class="mb-3">Gestão de Workshops</h3>
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="post">
                            <?php if ($workshop_editar): ?>
                                <input type="hidden" name="id" value="<?= (int)$workshop_editar['id'] ?>">
                                <input type="hidden" name="editar_workshop" value="1">
                            <?php else: ?>
                                <input type="hidden" name="add_workshop" value="1">
                            <?php endif; ?>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Título</label>
                                    <input type="text" name="titulo" class="form-control" required value="<?= htmlspecialchars($workshop_editar['titulo'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Local</label>
                                    <input type="text" name="local" class="form-control" required value="<?= htmlspecialchars($workshop_editar['local'] ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Data</label>
                                    <input type="date" name="data" class="form-control" required value="<?= htmlspecialchars($workshop_editar['data'] ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Horário</label>
                                    <input type="text" name="horario" class="form-control" required value="<?= htmlspecialchars($workshop_editar['horario'] ?? '') ?>">
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100"><?= $workshop_editar ? 'Atualizar' : 'Inserir' ?></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Lista Workshops -->
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th><th>Título</th><th>Local</th><th>Data</th><th>Horário</th><th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            $ws = $conn->query("SELECT * FROM workshops ORDER BY data ASC");
                            while ($w = $ws && $ws->num_rows ? $ws->fetch_assoc() : null) {
                        ?>
                            <tr>
                                <td><?= (int)$w['id'] ?></td>
                                <td><?= htmlspecialchars($w['titulo']) ?></td>
                                <td><?= htmlspecialchars($w['local']) ?></td>
                                <td><?= htmlspecialchars(date('d/m/Y', strtotime($w['data']))) ?></td>
                                <td><?= htmlspecialchars($w['horario']) ?></td>
                                <td>
                                    <a class="btn btn-sm btn-warning" href="?tab=workshops&editar=<?= (int)$w['id'] ?>">Editar</a>
                                    <a class="btn btn-sm btn-danger" href="?tab=workshops&apagar=<?= (int)$w['id'] ?>" onclick="return confirm('Eliminar este workshop?')">Eliminar</a>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- UTILIZADORES -->
            <div class="tab-pane fade <?= (isset($_GET['tab']) && $_GET['tab']==='utilizadores') ? 'show active' : '' ?>" id="pane-utilizadores" role="tabpanel">
                <h3 class="mb-3">Gestão de Utilizadores</h3>
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="post">
                            <?php if ($util_editar): ?>
                                <input type="hidden" name="editar_utilizador" value="1">
                                <input type="hidden" name="id" value="<?= (int)$util_editar['id'] ?>">
                            <?php else: ?>
                                <input type="hidden" name="add_utilizador" value="1">
                            <?php endif; ?>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Nome</label>
                                    <input type="text" name="nome" class="form-control" required value="<?= htmlspecialchars($util_editar['nome'] ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($util_editar['email'] ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Utilizador</label>
                                    <input type="text" name="username" class="form-control" required value="<?= htmlspecialchars($util_editar['username'] ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Palavra-passe <?= $util_editar ? '(deixe vazio para manter)' : '' ?></label>
                                    <input type="text" name="password" class="form-control" <?= $util_editar ? '' : 'required' ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Role</label>
                                    <select name="role" class="form-select" required>
                                        <?php $rsel = $util_editar['role'] ?? 'user'; ?>
                                        <option value="user" <?= $rsel==='user'?'selected':'' ?>>User</option>
                                        <option value="admin" <?= $rsel==='admin'?'selected':'' ?>>Admin</option>
                                    </select>
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100"><?= $util_editar ? 'Atualizar' : 'Inserir' ?></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Lista Utilizadores -->
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead class="table-dark">
                            <tr><th>ID</th><th>Nome</th><th>Email</th><th>Utilizador</th><th>Role</th><th>Ações</th></tr>
                        </thead>
                        <tbody>
                        <?php
                            $uu = $conn->query("SELECT * FROM utilizadores ORDER BY id ASC");
                            while ($u = $uu && $uu->num_rows ? $uu->fetch_assoc() : null) {
                        ?>
                            <tr>
                                <td><?= (int)$u['id'] ?></td>
                                <td><?= htmlspecialchars($u['nome']) ?></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td><?= htmlspecialchars($u['username']) ?></td>
                                <td><?= htmlspecialchars($u['role']) ?></td>
                                <td>
                                    <a class="btn btn-sm btn-warning" href="?tab=utilizadores&editar_user=<?= (int)$u['id'] ?>">Editar</a>
                                    <a class="btn btn-sm btn-danger" href="?tab=utilizadores&apagar_user=<?= (int)$u['id'] ?>" onclick="return confirm('Eliminar este utilizador?')">Eliminar</a>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- AULAS -->
            <div class="tab-pane fade <?= (isset($_GET['tab']) && $_GET['tab']==='aulas') ? 'show active' : '' ?>" id="pane-aulas" role="tabpanel">
                <h3 class="mb-3">Aulas Marcadas</h3>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th><th>Nome</th><th>Email</th><th>Telefone</th><th>Professor</th>
                                <th>Data</th><th>Hora</th><th>Duração</th><th>Status</th><th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($a = $aulas && $aulas->num_rows ? $aulas->fetch_assoc() : null) { ?>
                            <tr>
                                <td><?= (int)$a['id'] ?></td>
                                <td><?= htmlspecialchars($a['nome'] . ' ' . $a['apelido']) ?></td>
                                <td><?= htmlspecialchars($a['email']) ?></td>
                                <td><?= htmlspecialchars($a['telefone']) ?></td>
                                <td><?= htmlspecialchars($professores_map[$a['professor']] ?? $a['professor']) ?></td>
                                <td><?= htmlspecialchars(date('d/m/Y', strtotime($a['data_aula']))) ?></td>
                                <td><?= htmlspecialchars(substr($a['hora_inicio'],0,5)) ?></td>
                                <td><?= (int)$a['duracao_min'] ?> min</td>
                                <td>
                                    <form method="post" class="d-flex gap-2">
                                        <input type="hidden" name="alterar_status" value="1">
                                        <input type="hidden" name="aula_id" value="<?= (int)$a['id'] ?>">
                                        <select name="novo_status" class="form-select form-select-sm" onchange="this.form.submit()">
                                            <option value="confirmada" <?= $a['status']==='confirmada'?'selected':'' ?>>confirmada</option>
                                            <option value="cancelada"  <?= $a['status']==='cancelada' ?'selected':'' ?>>cancelada</option>
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <a href="?tab=aulas&apagar_aula=<?= (int)$a['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Eliminar esta aula?')">Eliminar</a>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>

                <!-- Paginação -->
                <nav aria-label="Paginação Aulas">
                    <ul class="pagination">
                        <?php
                            $base = '?tab=aulas&aulas_page=';
                            $prev = max(1, $pagina-1);
                            $next = min($paginas, $pagina+1);
                        ?>
                        <li class="page-item <?= $pagina<=1?'disabled':'' ?>"><a class="page-link" href="<?= $base.$prev ?>">Anterior</a></li>
                        <?php for($p=1;$p<=$paginas;$p++): ?>
                            <li class="page-item <?= $p===$pagina?'active':'' ?>"><a class="page-link" href="<?= $base.$p ?>"><?= $p ?></a></li>
                        <?php endfor; ?>
                        <li class="page-item <?= $pagina>=$paginas?'disabled':'' ?>"><a class="page-link" href="<?= $base.$next ?>">Seguinte</a></li>
                    </ul>
                </nav>
            </div>

            <!-- RELATÓRIOS -->
            <div class="tab-pane fade <?= (isset($_GET['tab']) && $_GET['tab']==='relatorios') ? 'show active' : '' ?>" id="pane-relatorios" role="tabpanel">
                <h3 class="mb-3">Relatórios</h3>
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="text-muted">Total Workshops</h6>
                                <div class="display-6"><?= $tot_workshops ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="text-muted">Total Utilizadores</h6>
                                <div class="display-6"><?= $tot_users ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <h5 class="mt-4">Bilhetes por Workshop</h5>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead class="table-dark">
                            <tr><th>Workshop</th><th>Bilhetes Vendidos</th><th>Receita (€)</th></tr>
                        </thead>
                        <tbody>
                        <?php while ($bw = $bilhetes_por_ws && $bilhetes_por_ws->num_rows ? $bilhetes_por_ws->fetch_assoc() : null) { ?>
                            <tr>
                                <td><?= htmlspecialchars($bw['titulo']) ?></td>
                                <td><?= (int)$bw['total_bilhetes'] ?></td>
                                <td><?= number_format($bw['receita'],2,',','.') ?></td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- COMPRAS -->
            <div class="tab-pane fade <?= (isset($_GET['tab']) && $_GET['tab']==='compras') ? 'show active' : '' ?>" id="pane-compras" role="tabpanel">
                <h3 class="mb-3">Compras</h3>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead class="table-dark">
                            <tr><th>#</th><th>Cliente</th><th>Data</th><th>Total</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php while($c = $compras_admin && $compras_admin->num_rows ? $compras_admin->fetch_assoc() : null): ?>
                                <tr>
                                    <td>#<?= (int)$c['id'] ?></td>
                                    <td><?= htmlspecialchars($c['nome'] ?? 'Visitante') ?></td>
                                    <td><?= htmlspecialchars($c['created_at']) ?></td>
                                    <td><?= number_format($c['total'],2,',',' ') ?> €</td>
                                    <td><?= htmlspecialchars($c['status']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div><!-- /tab-content -->
    </div><!-- /container -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>