<?php
// include/marcar_aulas.php
session_start();
require_once 'db.php';

// mensagens flash do processar_marcacao.php
$flash_success = $_SESSION['success'] ?? '';
$flash_error   = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Marcar Aula | Di Sopro</title>

  <link rel="stylesheet" href="../css/style.css" />
  <link rel="stylesheet" href="../css/style_home.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"/>

  <!-- FullCalendar -->
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet"/>

  <style>
    main { min-height: 80vh; }
    .fc .fc-scrollgrid { border-radius: .5rem; overflow: hidden; }
    .card-glow { box-shadow: 0 0 15px #fad092; }
  </style>
</head>
<body>

<header>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="../index.php">
        <img src="../imagens/Di_Sopro_Logo_-removebg-preview.png" width="120" height="80" alt="Logótipo Di Sopro">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a href="../index.php#home" class="nav-link">Início</a></li>
          <li class="nav-item"><a href="marcar_aulas.php" class="nav-link active">Aulas</a></li>
          <li class="nav-item"><a href="../index.php#workshops" class="nav-link">Workshops</a></li>
          <?php if (isset($_SESSION['role']) && $_SESSION['role']==='admin'): ?>
            <li class="nav-item"><a href="admin.php" class="nav-link">Admin</a></li>
          <?php endif; ?>

          <?php if (isset($_SESSION['user_id'])): ?>
            <li class="nav-item"><a href="editar_perfil.php" class="nav-link">Editar Perfil</a></li>
            <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
          <?php else: ?>
            <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
            <li class="nav-item"><a href="register.php" class="nav-link">Registar</a></li>
          <?php endif; ?>

        </ul>
      </div>
    </div>
  </nav>
</header>

<main class="container py-4">
  <?php if ($flash_success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($flash_success) ?></div>
  <?php endif; ?>
  <?php if ($flash_error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($flash_error) ?></div>
  <?php endif; ?>

  <ul class="nav nav-tabs" id="tabsAulas" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-marcar" type="button">Marcar Aulas</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-disponibilidade" type="button">Disponibilidade Professores</button>
    </li>
  </ul>

  <div class="tab-content pt-4">
    <!-- TAB 1: MARCAR AULA -->
    <div class="tab-pane fade show active" id="tab-marcar" role="tabpanel">
      <div class="card card-glow border-0">
        <div class="card-body">
          <h3 class="mb-3">Marque a sua aula</h3>

          <form action="processar_marcacao.php" method="post" class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nome</label>
              <input type="text" name="nome" class="form-control" required autocomplete="given-name">
            </div>
            <div class="col-md-6">
              <label class="form-label">Apelido</label>
              <input type="text" name="apelido" class="form-control" required autocomplete="family-name">
            </div>

            <div class="col-md-6">
              <label class="form-label">Telefone</label>
              <input type="tel" name="telefone" class="form-control" required autocomplete="tel">
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required autocomplete="email">
            </div>

            <div class="col-md-6">
              <label class="form-label">Professor</label>
              <select name="professor" id="professor" class="form-select" required>
                <option value="">-- Escolha o Professor --</option>
                <option value="prof1">Sara Megre</option>
                <option value="prof2">Renata Marinho</option>
                <option value="prof3">Vanessa Ferreira</option>
                <option value="prof4">João Taquelim</option>
                <option value="prof5">Francisco Nilo</option>
              </select>
            </div>

            <div class="col-md-3">
              <label class="form-label">Data</label>
              <input type="date" name="data_aula" id="data_aula" class="form-control" required autocomplete="off" min="<?= date('Y-m-d') ?>">
            </div>

            <div class="col-md-3">
              <label class="form-label">Horário</label>
              <select name="hora_inicio" id="hora_inicio" class="form-select" required disabled>
                <option value="">Escolha a data e o professor</option>
              </select>
            </div>

            <div class="col-12">
              <label class="form-label">Mensagem (opcional)</label>
              <textarea name="mensagem" class="form-control" rows="3" placeholder="Alguma observação?"></textarea>
            </div>

            <div class="col-12">
              <button type="submit" class="btn btn-dark">Marcar</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- TAB 2: DISPONIBILIDADE -->
    <div class="tab-pane fade" id="tab-disponibilidade" role="tabpanel">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Filtrar por Professor</label>
          <select id="prof_filtro" class="form-select">
            <option value="">Todos</option>
            <option value="prof1">Sara Megre</option>
            <option value="prof2">Renata Marinho</option>
            <option value="prof3">Vanessa Ferreira</option>
            <option value="prof4">João Taquelim</option>
            <option value="prof5">Francisco Nilo</option>
          </select>
        </div>
      </div>
      <div class="card border-0 shadow-sm mt-3">
        <div class="card-body">
          <div id="calendario"></div>
          <!-- Legenda -->
          <div class="mt-3">
            <h6>Legenda:</h6>
            <div class="d-flex flex-wrap gap-3">
              <span><span class="badge" style="background:#e63946">&nbsp;</span> Sara Megre</span>
              <span><span class="badge" style="background:#457b9d">&nbsp;</span> Renata Marinho</span>
              <span><span class="badge" style="background:#2a9d8f">&nbsp;</span> Vanessa Ferreira</span>
              <span><span class="badge" style="background:#f4a261">&nbsp;</span> João Taquelim</span>
              <span><span class="badge" style="background:#6a4c93">&nbsp;</span> Francisco Nilo</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- FOOTER -->
<footer class="mt-5">
  <h2 data-aos="zoom-in" data-aos-duration="1000">Siga-nos</h2>
  <p style="margin-top: 1rem; font-style: italic">A voz é o nosso instrumento. A paixão é o nosso caminho.</p>
  <img src="../imagens/logo_simples-removebg-preview.png" alt="Logótipo simples Di Sopro" />
  <div class="social-icons">
    <a href="https://www.facebook.com/" target="_blank"><i class="fab fa-facebook"></i></a>
    <a href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram"></i></a>
    <a href="https://open.spotify.com/" target="_blank"><i class="fab fa-spotify"></i></a>
  </div>
  <p>&copy; <a href="mailto:duarte.n.santos@gmail.com" target="_blank">Duarte Santos 2025</a> |
    <a href="politica-privacidade.html" target="_blank">Política de Privacidade</a> |
    <a href="faq.php" target="_blank">FAQ</a></p>
</footer>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<script>
// --- Preencher horários livres dinamicamente ---
const profSel  = document.getElementById('professor');
const dataInp  = document.getElementById('data_aula');
const horaSel  = document.getElementById('hora_inicio');

async function carregarHorarios() {
  horaSel.innerHTML = '<option value="">A carregar...</option>';
  horaSel.disabled = true;

  const p = profSel.value, d = dataInp.value;
  if (!p || !d) {
    horaSel.innerHTML = '<option value="">Escolha a data e o professor</option>';
    return;
  }
  try {
    const res = await fetch(`get_horarios.php?professor=${encodeURIComponent(p)}&data=${encodeURIComponent(d)}`);
    const slots = await res.json();
    if (!Array.isArray(slots) || slots.length === 0) {
      horaSel.innerHTML = '<option value="">Sem horários disponíveis</option>';
    } else {
      horaSel.innerHTML = '<option value="">-- Selecione --</option>';
      slots.forEach(h => {
        const opt = document.createElement('option');
        opt.value = h + ':00';
        opt.textContent = h;
        horaSel.appendChild(opt);
      });
      horaSel.disabled = false;
    }
  } catch (e) {
    horaSel.innerHTML = '<option value="">Erro a carregar horários</option>';
  }
}
profSel.addEventListener('change', carregarHorarios);
dataInp.addEventListener('change', carregarHorarios);

// --- FullCalendar (Disponibilidade) ---
document.addEventListener('DOMContentLoaded', function() {
  const calEl = document.getElementById('calendario');
  const selectProf = document.getElementById('prof_filtro');

  const calendar = new FullCalendar.Calendar(calEl, {
    initialView: 'timeGridWeek',
    locale: 'pt',
    slotMinTime: "08:00:00",
    slotMaxTime: "22:00:00",
    businessHours: [
      { daysOfWeek: [1,2,3,4,5], startTime: '11:00', endTime: '22:00' },
      { daysOfWeek: [6], startTime: '08:00', endTime: '13:00' }
    ],
    nowIndicator: true,
    height: 'auto',
    events: 'get_disponibilidade.php',
    eventDidMount: function(info) {
      const aluno = info.event.extendedProps.aluno;
      if (aluno) {
        new bootstrap.Tooltip(info.el, {
          title: "Aluno: " + aluno,
          placement: "top",
          trigger: "hover",
          container: "body"
        });
      }
    }
  });
  calendar.render();

  // Corrigir bug de render quando se abre a aba
  document.querySelector('button[data-bs-target="#tab-disponibilidade"]')
    .addEventListener('shown.bs.tab', () => {
      calendar.updateSize();
    });

  selectProf.addEventListener('change', () => {
    const p = selectProf.value ? ('?professor='+encodeURIComponent(selectProf.value)) : '';
    calendar.removeAllEventSources();
    calendar.addEventSource('get_disponibilidade.php'+p);
  });
});
</script>
</body>
</html>
