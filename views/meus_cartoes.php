<link rel="stylesheet" href="<?php echo base_url(); ?>css/diario.css">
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
  <section id="content" class="content">
  <div class="head tamanho-card-aniversariante">
      <h4 class="text-card">Cartões Recebidos</h4>
      <div class="birthday-container">
        <?php foreach($cards as $card): ?>
          <details class="birthday-card">
            <summary class="birthday-left">
              <div class="d-flex gap-10 align-center">
                <figure class="logo">
                  <img src="https://gestaowebescola.net.br/piaget/img/birth_cards/CARTÃO-<?php echo $card->type; ?>.jpg" alt="Imagem principal" onerror="this.onerror=null; this.src='<?php echo $this->session->userdata('logosite'); ?>';">
                </figure>
                <div class="birthday-content-title">
                    <p class="birthday-name"><?php echo $card->nome; ?></p>
                    <div class="birthday-content-subtitle">
                      <p class="birthday-date"><?php echo $card->turma ?></p>
                    </div>
                </div>
              </div>
              <span class="birthday-btn">Ver Cartão</span>
            </summary>
            <figure class="" style="display: flex; justify-content: center; padding: 10px;">
              <img src="https://gestaowebescola.net.br/piaget/img/birth_cards/CARTÃO-<?php echo $card->type; ?>.jpg" alt="Imagem principal" onerror="this.onerror=null; this.src='<?php echo $this->session->userdata('logosite'); ?>';">
            </figure>
          </details>
        <?php endforeach; ?>
      </div>
        </div>
</section>


<!-- Start Include: Core -->
<?php include('core.php'); ?>
<!-- End Include: Core --> 
</body>
</html>
