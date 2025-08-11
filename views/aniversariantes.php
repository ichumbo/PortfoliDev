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
    <div class="head tamanho-card-aniversariante ">
      <h4 class="text-card">Aniversariantes do Mês</h4>
      <div class="birthday-container">
        <?php foreach ($aniversariantes as $aniversariante):
          $dia = substr($aniversariante->aluno_data_nasc, 0, 2);
          $mes = substr($aniversariante->aluno_data_nasc, 3, 2);
        ?>
          <a href="<?php echo base_url(); ?>index.php/aluno/enviar_cartao?matricula=<?php echo $aniversariante->matricula; ?>" class="birthday-card">
            <div class="birthday-left">
              <div class="d-flex gap-10 align-center">
                <figure class="logo">
                  <img src="/aluno/img/aniversário.png" onerror="this.onerror=null; this.src='<?php echo $this->session->userdata('logosite'); ?>';">
                </figure>
                <div class="birthday-content-title">
                  <p class="birthday-name"><?php echo $aniversariante->nome; ?></p>
                  <div class="birthday-content-subtitle">
                    <p class="birthday-date">Dia: <?php echo $dia . '/' . $mes; ?></p>
                    <p class="birthday-date">Turma: <?php echo $aniversariante->turma; ?></p>
                  </div>
                </div>
              </div>
          
              <span class="birthday-btn">Enviar um cartão</span>
            </div>

          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<!-- Start Include: Core -->
<?php include('core.php'); ?>
<!-- End Include: Core --> 
</body>
</html>