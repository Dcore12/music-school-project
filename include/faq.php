<?php include('header.php'); // Inclui o cabeçalho comum se aplicável ?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>FAQ - Perguntas Frequentes</title>
  <link rel="stylesheet" href="../css/style.css">
  <link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
/>
</head>
<style>
  * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Montserrat', sans-serif;
  line-height: 1.6;
  background-color: #fcf8ebff;
  color: #333;
}
    h1{
    font-family: 'Space Grotesk';
    }
    /* FOOTER */
footer {
  background: #1e1e2f;
  color: white;
  font-family: 'Space Grotesk', sans-serif;
  font-weight: bold;
  text-align: center;
  padding: 2rem;
  margin-top: 4rem;
}

.social-icons a {
  color: white;
  font-size: 1.5rem;
  margin: 0 0.5rem;
  transition: color 0.3s;
}

.social-icons a:hover {
  color: #fad092;
}

footer a {
  color: #ccc;
  display: absolute;
  margin-top: 1rem;
  text-decoration: underline;
  font-size: 0.9rem;
}

footer a:hover {
  color: #fad092;
}
</style>
<body>
  <header>
    <div class="container header-container">
        <div class="logo">
          <img src="../imagens/Di_Sopro_Logo_-removebg-preview.png" width="150px" height="100px" />
        </div>
      <nav class="navbar">
        <ul>
          <li><a href="../index.php">Início</a></li>
          <li><a href="marcar_aulas.php">Aulas</a></li>
          <li>
                <a href="#" class="nav-link"><i class="fa fa-search"></i></a>
              </li>
        </ul>
        <div id="nav-underline"></div>
      </nav>
    </div>
  </header>

  <section>
    <h1>Perguntas Frequentes</h1>

    <div class="intro-columns">
      <div class="coluna">
        <h2>Início</h2>
        <p><strong>A partir de que idade as crianças podem começar as aulas de música?</strong><br>
        Algumas escolas oferecem aulas para bebés (desde os 0 meses) e outras a partir dos 5 anos.</p>

        <p><strong>É necessário algum conhecimento prévio para começar?</strong><br>
        Não. As aulas são adaptadas para iniciantes e alunos com experiência.</p>
      </div>

      <div class="coluna">
        <h2>Tipos de Ensino</h2>
        <p><strong>Qual a diferença entre ensino articulado e supletivo?</strong><br>
        O articulado é integrado no currículo escolar. O supletivo é extracurricular.</p>

        <p><strong>O ensino de música é reconhecido pelo Ministério da Educação?</strong><br>
        Sim, através de protocolos de Regime Articulado com escolas regulares.</p>

        <p><strong>O que é o ensino dedicado?</strong><br>
        Ensino personalizado focado nos objetivos individuais do aluno.</p>
      </div>

      <div class="coluna">
        <h2>Instrumentos e Estilos</h2>
        <p><strong>Quais instrumentos são oferecidos?</strong><br>
        Guitarra, piano, voz, bateria, violino, entre outros.</p>

        <p><strong>É possível aprender diferentes estilos musicais?</strong><br>
        Sim! Do clássico ao rock, passando por jazz, blues, pop, etc.</p>

        <p><strong>É preciso ter o próprio instrumento?</strong><br>
        Algumas escolas disponibilizam instrumentos, outras recomendam aquisição própria.</p>
      </div>
    </div>

    <div class="intro-columns">
      <div class="coluna">
        <h2>Custos e Horários</h2>
        <p><strong>Quais os custos associados ao ensino de música?</strong><br>
        Variam consoante o curso, professor e frequência. Contacte-nos para mais detalhes.</p>

        <p><strong>Quais os horários das aulas?</strong><br>
        Flexíveis e adaptáveis ao horário do aluno. Aulas durante a semana e sábados.</p>

        <p><strong>Há desconto para irmãos?</strong><br>
        Sim, geralmente há descontos familiares.</p>
      </div>

      <div class="coluna">
        <h2>Outros Tópicos</h2>
        <p><strong>Como são os processos de avaliação e provas?</strong><br>
        Avaliações práticas e teóricas ao longo do ano, com apresentações finais.</p>

        <p><strong>Como funcionam as aulas online?</strong><br>
        Acesso ao material didático digital e aulas por videoconferência.</p>

        <p><strong>É preciso ser sócio para frequentar a escola?</strong><br>
        Não necessariamente. Informe-se sobre as condições de inscrição.</p>
      </div>
    </div>
  </section>

  <footer>
    <img src="../imagens/logo_simples-removebg-preview.png" />
      <br />
      <div class="social-icons">
        <a href="#"><i class="fab fa-facebook"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-spotify"></i></a>
      </div>
    <p>&copy; <a href="duarte.n.santos@gmail.com" target="_blank"
          >Duarte Santos <?php echo date("Y"); ?></a
        >
        |
        <a href="politica-privacidade.html" target="_blank"
          >Política de Privacidade</a
        ></p>
  </footer>

</body>
</html>
