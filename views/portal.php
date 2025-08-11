<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?= base_url(); ?>css/style.css">
  <title>Painel do Aluno</title>
</head>

<body class="dashboard">

  <?php include('header.php'); ?>

  <div id="main">

    <?php include('menu.php'); ?>

    <div class="graphs">

      <!-- Card: Informativos Recentes -->
      <div class="left card">
        <h4 class="text-card">Informativos Recentes</h4>
        <div class="scroll-informativos">

          <?php if (empty($aviso_geral)) : ?>
            <div class="card-informativo">
              <h5 class="title-informativo">Não existem informativos para este período.</h5>
            </div>
          <?php endif; ?>

          <?php foreach($aviso_geral as $index => $informativo) : ?>
            <div class="card-informativo">
              <h5 class="title-informativo">Dia: <?php echo $informativo->data; ?></h5>
              <?php if($informativo->assunto): ?>
                <span class="title-informativo" style="font-size: .8em;">
                  Assunto: <span style="color: gray;"><?= $informativo->assunto ?></span>
                </span>
              <?php endif ?>
              <div class="texto-container" id="texto-<?php echo $index; ?>" style="display: block;">
                <p class="text-informativo"><?php echo nl2br($informativo->mensagem); ?></p>
              </div>
              <a class="link-informativo" href="#" onclick="mostrarTexto(<?php echo $index; ?>, event)">Ver informativo</a>
            </div>
          <?php endforeach; ?>

        </div>
      </div>

      <!-- Card: Notas -->
      <div class="head card">
        <h4 class="text-card">GRÁFICO DE RENDIMENTO DO <?php echo $bim->nome; ?></h4>
        <div class="graph-scroll">
          <div class="graph-wrapper">
            <canvas id="notas" style="padding: 15px;"></canvas>
          </div>
        </div>
      </div>

      <div class="container-bottom">

        <!-- Card: Faltas -->
        <div class="left card tamanho-card-faltas">
          <h4 class="text-card">Faltas</h4>
          <div class="graph-scroll">
            <div class="graph-wrapper">
              <canvas id="presenca" class="faltas-grafic" width="600" height="400"></canvas>
            </div>
          </div>
        </div>

        <!-- Card: Aniversariantes do Mês -->
        <div class="head card tamanho-card-aniversariante">
          <h4 class="text-card">Aniversariantes do Mês</h4>

          <div class="birthday-carousel-wrapper">
            <button class="carousel-btn carousel-prev">&#10094;</button>

            <div class="birthday-carousel-container">
              <div class="birthday-carousel" id="birthdayCarousel">
                <?php
                // Ordenar por data
                usort($aniversariantes, function($a, $b) {
                  $aDia = (int)substr($a->aluno_data_nasc, 0, 2);
                  $aMes = (int)substr($a->aluno_data_nasc, 3, 2);
                  $bDia = (int)substr($b->aluno_data_nasc, 0, 2);
                  $bMes = (int)substr($b->aluno_data_nasc, 3, 2);
                  return $aMes === $bMes ? $aDia - $bDia : $aMes - $bMes;
                });

                foreach ($aniversariantes as $a):
                  $dia = substr($a->aluno_data_nasc, 0, 2);
                  $mes = substr($a->aluno_data_nasc, 3, 2);
                ?>
                <div class="birthday-card">
                  <figure class="logo">
                    <img src="/aluno/img/aniversário.png" alt="Imagem" onerror="this.onerror=null; this.src='<?php echo $this->session->userdata('logosite'); ?>';">
                  </figure>
                  <p class="birthday-name"><?= $a->nome ?></p>
                  <p class="birthday-turma">Turma: <?php echo $dia . '/' . $mes; ?></p>
                  <p class="birthday-date">Dia: <?= $dia ?>/<?= $mes ?></p>
                </div>
                <?php endforeach; ?>
              </div>
            </div>

            <button class="carousel-btn carousel-next">&#10095;</button>
          </div>
        </div>



        <!-- Modal personalizado para aniversariantes (Comentado) -->
        <!--
        <div class="row">
          <div class="col-lg-12">
            <?php if ($aluno_aniversariante == TRUE) { ?>
              <div class="panel">
                <div class="panel-body">
                  <div align="center">
                    <button class="btn btn-primary btn-gradient" data-toggle="modal" data-target="#defaultModal">
                      <b><h3><?php echo $this->session->userdata('nome'); ?> temos uma mensagem especial pra você! Clique aqui.</h3></b>
                    </button>
                  </div>
                  <div class="modal fade" id="defaultModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                          <h4 class="modal-title" style='color:#60AEE1'>Parabéns <?php echo $this->session->userdata('nome'); ?>!</h4>
                        </div>
                        <div class="modal-body">
                          <img src='https://sistemagestaogenium.com.br/abaco/img/aniversariantes.gif'>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            <?php } ?>
          </div>
        </div>
        -->

        <!-- Cards simples de aniversariantes (Comentado) -->
        <!--
        <div class="row">
          <div class="col-lg-12">
            <div class="panel">
              <div class="panel-body">
                <div class="birthday-section">
                  <h3 class="birthday-title">
                    <span class="glyphicons glyphicons-birthday_cake"></span> Aniversariantes do Mês
                  </h3>
                  <div class="birthday-container">
                    <?php foreach ($aniversariantes as $aniversariante): 
                      $nome = explode(' ', $aniversariante->nome)[0];
                      $dia = substr($aniversariante->aluno_data_nasc, 0, 2);
                      $mes = substr($aniversariante->aluno_data_nasc, 3, 2);
                      $foto = $site . "image.php/" . $aniversariante->thumb . "?width=70&height=70&image=/$escola/" . $aniversariante->thumb;
                    ?>
                      <div class="birthday-card">
                        <img src="<?php echo $foto; ?>" alt="Foto de <?php echo $nome; ?>">
                        <p class="birthday-name"><?php echo $nome; ?></p>
                        <p class="birthday-date">Dia: <?php echo $dia . '/' . $mes; ?></p>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        -->

      </div> <!-- .container-bottom -->
    </div> <!-- .graphs -->

  </div> <!-- #main -->

  <?php include('core.php'); ?>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <script>
  document.addEventListener('DOMContentLoaded', () => {
    const carouselContainer = document.querySelector('.birthday-carousel-container');
    const nextBtn = document.querySelector('.carousel-next');
    const prevBtn = document.querySelector('.carousel-prev');

    const scrollAmount = 220; // Pixels por clique

    nextBtn.addEventListener('click', () => {
      carouselContainer.scrollBy({ left: scrollAmount, behavior: 'smooth' });
    });

    prevBtn.addEventListener('click', () => {
      carouselContainer.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
    });
  });
</script>


  <script>
    jQuery(document).ready(function () {
      const queryString = window.location.search;
      const urlParams = new URLSearchParams(queryString);
      const message = urlParams.get("message");

      if (message === 'enviado') {
        alert('Seu cartão foi enviado com sucesso!');
        urlParams.delete('message');
        window.location.search = urlParams.toString();
      }
    });

    function mostrarTexto(id, event) {
      event.preventDefault();
      const texto = document.getElementById("texto-" + id);
      texto.style.display = texto.style.display === "none" ? "block" : "none";
    }
  </script>

</body>
</html>
