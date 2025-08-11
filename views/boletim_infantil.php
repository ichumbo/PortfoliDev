<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Avaliação</title>

  <!-- Estilo principal -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>css/diario2.css">

  <!-- Font Awesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="dashboard">
  
  <!-- Header -->
  <?php include('header.php'); ?>

  <!-- Main -->
  <div id="main">

    <!-- Sidebar -->
    <?php include('menu.php'); ?>

    <!-- Conteúdo -->
    <section id="content">
      <div class="container">

        <div class="d-flex flex-column gap-20">

          <!-- Formação de Hábitos e Atitudes -->
           <?php foreach ($notas as $secao => $indicadores) : ?>
          <div class="box">
            <h2 class="title"><?php echo $secao; ?></h2>
            <?php foreach ($indicadores as $indicador => $notas) : ?>
            <div class="item">
              <label><?php echo $indicador; ?></label>
              <div class="obs-cards">
                <div class="cards-wrapper">
                  <?php for ($i=1; $i <= 4; $i++) : ?>
                    <div class="d-flex flex-column gap-10 justify-center align-center">
                      <?php echo $i ?>º Bimestre
                      <div class="card">
                        <div class="icon d-flex flex-column gap-10 justify-center align-center">
                        <?php
                        $bloqueio = "bloquear_boletim$i";
                        if (!$exibirBoletim->$bloqueio) {
                          switch ($notas[$i]) {
                            case 'S':
                              echo '<i class="fas fa-check-circle"></i><span>SIM</span>';
                              break;
                            case 'P':
                              echo '<i class="fas fa-minus-circle"></i><span>PARCIALMENTE</span>';
                              break;
                            case 'N':
                              echo '<i class="fas fa-times-circle"></i><span>NÃO</span>';
                              break;
                            default:
                              break;
                          }
                        }
                        ?>
                        </div>
                      </div> 
                    </div>
                  <?php endfor; ?>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
          <?php endforeach; ?>

        </div>

        <!-- Observações -->
        <div class="box obs">
          <h2 class="title">Observações</h2>
            <label>1º Bimestre:</label>
            <?php echo !$exibirBoletim->bloquear_boletim1 ? $observacoes->observacoes_1 : ''; ?>
            <br>
            <label>2º Bimestre:</label>
            <?php echo !$exibirBoletim->bloquear_boletim2 ? $observacoes->observacoes_2 : ''; ?>
            <br>
            <label>3º Bimestre:</label>
            <?php echo !$exibirBoletim->bloquear_boletim3 ? $observacoes->observacoes_3 : ''; ?>
            <br>
            <label>4º Bimestre:</label>
            <?php echo !$exibirBoletim->bloquear_boletim4 ? $observacoes->observacoes_4 : ''; ?>
        </div>

      </div>
    </section>
  </div>

  <!-- Core -->
  <?php include('core.php'); ?>

</body>
</html>
