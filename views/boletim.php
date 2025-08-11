<link rel="stylesheet" href="<?php 
	echo base_url(); ?>css/style.css">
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
              <h3 class="title-section"><i class="fa-solid fa-star"></i>Notas <?php echo $modalidade !== '2' ? $bimestre . 'º BIMESTRE' : 'Detalhadas'; ?></h3>
            </div>
          </div>
          <div class="section-cards">

                    <?php $show_points = false; ?>
          <?php foreach ($notas as $materia => $nota) : ?>
            <?php if ($nota->bloqueio_curso === '1' || $nota->bloqueio_turma === '1' || $nota->bloqueio_unidade === '1' || $nota->bloqueio_modalidade === '1') :
              $show_points = true;
              break;
            endif; ?>
            <details id="<?php echo slugify("$materia"); ?>">
              <summary><?php echo get_discipline_icon($materia); ?> <?php echo $materia; ?></summary>
              <div class='table-responsive'>
                <table width='100%' class='table table-hover'>
                  <thead>
                    <tr>
                      <?php if ($modalidade !== '2') : ?>
                        <th style="text-align:center">TS<?php echo $bimestre ?></th>
                        <th style="text-align:center">PV<?php echo $bimestre ?></th>
                        <th style="text-align:center">TB<?php echo $bimestre ?></th>
                                                <th style="text-align:center"><?php echo $modalidade === '4' ? 'SM' . $bimestre : 'QL' . $bimestre; ?></th>

                        <?php if ($serie == 12): ?>
                        <th style="text-align:center"><?php echo $bimestre !== '2' ? 'SMU' : 'SM3'; ?></th>
                        <?php endif; ?>
                        <?php if ((int)$serie === 9) : ?>
                          <th style="text-align:center">EX<?php echo $bimestre; ?></th>
                        <?php endif; ?>
                        <th style="text-align:center">MB<?php echo $bimestre; ?></th>
                      
                      <?php else : ?>
                        <th style="text-align:center">1BI</th>
                        <th style="text-align:center">2BI</th>
                        <th style="text-align:center">3BI</th>
                        <th style="text-align:center">4BI</th>
                        <th style="text-align:center">SIT</th>
                      <?php endif; ?>
                    </tr>
                  </thead>
                  <tbody>
                      <tr>
                        <?php $sm = 'sm'.$bimestre; ?>
                        <?php $smu = ! empty($nota->smu) ? $nota->smu : $nota->sm3; ?>
                        <?php if ($modalidade !== '2') : ?>
                          <td style="text-align:center"><?php echo  $nota->bloqueio_curso !== '1' && $nota->bloqueio_turma !== '1' && $nota->bloqueio_unidade !== '1' && $nota->bloqueio_modalidade !== '1' ? (is_numeric($nota->ts) ? (fmod($nota->ts, 1) == 0 ? intval($nota->ts) : number_format($nota->ts, 1, ',', '')) : ($nota->ts ?: '-')) : '-'; ?></td>
                          <td style="text-align:center"><?php echo  $nota->bloqueio_curso !== '1' && $nota->bloqueio_turma !== '1' && $nota->bloqueio_unidade !== '1' && $nota->bloqueio_modalidade !== '1' ? (is_numeric($nota->pv) ? (fmod($nota->pv, 1) == 0 ? intval($nota->pv) : number_format($nota->pv, 1, ',', '')) : ($nota->pv ?: '-')) : '-'; ?></td>
                          <td style="text-align:center"><?php echo  $nota->bloqueio_curso !== '1' && $nota->bloqueio_turma !== '1' && $nota->bloqueio_unidade !== '1' && $nota->bloqueio_modalidade !== '1' ? (is_numeric($nota->tb) ? (fmod($nota->tb, 1) == 0 ? intval($nota->tb) : number_format($nota->tb, 1, ',', '')) : ($nota->tb ?: '-')) : '-'; ?></td>
                          <td style="text-align:center"><?php echo  $nota->bloqueio_curso !== '1' && $nota->bloqueio_turma !== '1' && $nota->bloqueio_unidade !== '1' && $nota->bloqueio_modalidade !== '1' ? (is_numeric(($modalidade === '4' ? $nota->$sm : $nota->ql)) ? (fmod(($modalidade === '4' ? $nota->$sm : $nota->ql), 1) == 0 ? intval(($modalidade === '4' ? $nota->$sm : $nota->ql)) : number_format(($modalidade === '4' ? $nota->$sm : $nota->ql), 1, ',', '')) : (($modalidade === '4' ? $nota->$sm : $nota->ql) ?: '-')) : '-'; ?></td>
                        </td>
                        <?php if ((int)$serie === 12) : ?>
                            <td style="text-align:center">
                              <?php echo  $nota->bloqueio_curso !== '1' && $nota->bloqueio_turma !== '1' && $nota->bloqueio_unidade !== '1' && $nota->bloqueio_modalidade !== '1'
                                ? (is_numeric($smu )
                                  ? (fmod($smu , 1) == 0 ? intval($smu ) : number_format($smu , 1, ',', ''))
                                  : ($smu  ?: '-'))
                                : '-';
                              ?>
                            </td>
                          <?php endif; ?>
                          <?php if ((int)$serie === 9) : ?>
                            <td style="text-align:center"><?php echo  $nota->bloqueio_curso !== '1' && $nota->bloqueio_turma !== '1' && $nota->bloqueio_unidade !== '1' && $nota->bloqueio_modalidade !== '1' ? (is_numeric($nota->$sm) ? (fmod($nota->$sm, 1) == 0 ? intval($nota->$sm) : number_format($nota->$sm, 1, ',', '')) : ($nota->$sm ?: '-')) : '-'; ?></td>
                          <?php endif; ?>
                          <td style="text-align:center"><?php echo  $nota->bloqueio_curso !== '1' && $nota->bloqueio_turma !== '1' && $nota->bloqueio_unidade !== '1' && $nota->bloqueio_modalidade !== '1' ? (is_numeric($nota->mb) ? (fmod($nota->mb, 1) == 0 ? intval($nota->mb) : number_format($nota->mb, 1, ',', '')) : ($nota->mb ?: '-')) : '-'; ?></td>
                        <?php else : ?>
                          <?php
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
                          <td style="text-align:center">
                            <div class="<?php echo "card_nota card_nota_-"; ?>">
                              <div class="card-header"><i class="fa-regular txt-green fa-circle-question"></i></div>
                              -
                            </div>
                          </td>
                          <td style="text-align:center">
                            <div class="<?php echo "card_nota card_nota_-"; ?>">
                              <div class="card-header"><i class="fa-regular txt-green fa-circle-question"></i></div>
                              -
                            </div>
                          </td>
                          <td style="text-align:center">
                            <div class="<?php echo "card_nota card_nota_-"; ?>">
                              <div class="card-header"><i class="fa-regular txt-green fa-circle-question"></i></div>
                              -
                            </div>
                          </td>
                          <td style="text-align:center">
                            <div class="<?php echo "card_nota card_nota_-"; ?>">
                              <div class="card-header"><i class="fa-regular txt-green fa-circle-question"></i></div>
                              -
                            </div>
                          </td>
                        <?php endif; ?>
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