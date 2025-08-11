<link rel="stylesheet" href="<?php 
	echo base_url(); ?>css/diario.css">
</head>
<body class="dashboard">

<!-- Start: Header -->
<?php include('header.php'); ?>
<!-- End: Header --> 
<!-- Start: Main -->
<div id="main"> 
  <!-- Start Include: Sidebar -->
  <?php include('menu.php'); ?>
  <!-- End Include: Sidebar --> 
  <!-- Start: Content -->
  <section id="content">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
		    <?php if($this->session->userdata('acesso_boletim') == 0){ ?>
        <div class="panel">
          <div class="panel-heading">
            <div class="panel-title">
              <br>
              <h3 class="title-section"><i class="fa-solid fa-star"></i>Notas Detalhadas</h3>
            </div>
          </div>
          <div class="section-cards">

                    <?php $show_points = false; ?>
          <?php foreach ($notas as $materia => $bimestre) : ?>
            <?php if (($bimestre['bim1']->bloqueio_curso === '1' || $bimestre['bim1']->bloqueio_turma === '1' || $bimestre['bim1']->bloqueio_unidade === '1' || $bimestre['bim1']->bloqueio_modalidade === '1') && ($bimestre['bim2']->bloqueio_curso === '1' || $bimestre['bim2']->bloqueio_turma === '1' || $bimestre['bim2']->bloqueio_unidade === '1' || $bimestre['bim2']->bloqueio_modalidade === '1') && ($bimestre['bim3']->bloqueio_curso === '1' || $bimestre['bim3']->bloqueio_turma === '1' || $bimestre['bim3']->bloqueio_unidade === '1' || $bimestre['bim3']->bloqueio_modalidade === '1') && ($bimestre['bim4']->bloqueio_curso === '1' || $bimestre['bim4']->bloqueio_turma === '1' || $bimestre['bim4']->bloqueio_unidade === '1' || $bimestre['bim4']->bloqueio_modalidade === '1')) :
              $show_points = true;
              break;
            endif; ?>
            <details id="<?php echo slugify("$materia"); ?>">
              <summary><?php echo get_discipline_icon($materia); ?> <?php echo $materia; ?></summary>
              <div class='table-responsive'>
                <table width='100%' class='table table-hover'>
                  <thead>
                    <tr>
                        <th style="text-align:center">1BI</th>
                        <th style="text-align:center">2BI</th>
                        <th style="text-align:center">3BI</th>
                        <th style="text-align:center">4BI</th>
                        <th style="text-align:center">SIT</th>
                    </tr>
                  </thead>
                  <tbody>
                      <tr>
                        <?php
                        for ($i=1; $i <= 4; $i++) { 
                            if (!isset($bimestre["bim{$i}"])) {
                                ?>
                                <td style="text-align:center">
                                    <div class="<?php echo "card_nota card_nota_-"; ?>">
                                    <div class="card-header"><i class="fa-regular txt-green fa-circle-question"></i></div>
                                    -
                                    </div>
                                </td>
                                <?php
                                continue;
                            }
                            $nota = $bimestre["bim{$i}"];
                            switch ($nota->mb) {
                                case 'I':
                                $icon = 'fa-face-grimace';
                                break;
                                case 'R':
                                $icon = 'fa-face-grin-beam-sweat';
                                break;
                                case 'B':
                                $icon = 'fa-face-grin-wide';
                                break;
                                case 'MB':
                                $icon = 'fa-face-laugh-beam';
                                break;
                                case 'E':
                                $icon = 'fa-face-grin-stars';
                                break;
                                
                                default:
                                $icon = 'fa-circle-question';
                                break;
                            }
                            if ($nota->bloqueio_curso === '1' || $nota->bloqueio_turma === '1' || $nota->bloqueio_unidade === '1' || $nota->bloqueio_modalidade === '1') {
                                $icon = 'fa-circle-question';
                                $nota->mb = '-';
                            }
                            ?>
                            <td style="text-align:center">
                                <div class="<?php echo "card_nota card_nota_{$nota->mb}"; ?>">
                                    <div class="card-header"><i class="fa-regular txt-green <?php echo $icon; ?>"></i></div>
                                    <?php echo $nota->mb ?: '-'; ?>
                                </div>
                            </td>
                            <?php
                        }
                        ?>
                          <td style="text-align:center">
                            <div class="<?php echo "card_nota card_nota_-"; ?>">
                              <div class="card-header"><i class="fa-regular txt-green fa-circle-question"></i></div>
                              -
                            </div>
                          </td>
                      </tr>
                  </tbody>
                </table>
              </div>
            </details>
          <?php endforeach; ?>
          <?php if ($show_points) : ?>
            <details id="aviso" open="open">
              <summary><i class="fa-solid txt-mdLarge fa-triangle-exclamation" aria-hidden="true"></i>Notas temporariamente indisponíveis!</summary>
              <div class='table-responsive'>
                <p style="padding: 20px;">Neste momento, o acesso às notas está bloqueado devido ao processo de fechamento do bimestre.
                As notas serão liberadas na data prevista para a divulgação dos resultados.
                <br>Agradecemos pela compreensão.</p>
              </div>
            </details>
          <?php endif; ?>
          </div>
        </div>
      <?php } ?>         
      </div>
    </div>
  </div>
</div>
</section>

<!-- Start Include: Core -->
<?php include('core.php'); ?>
<!-- End Include: Core --> 
</body>
</html>