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
      <h4 class="text-card">Escolha um Cartão</h4>
      <form class="send_card" method="post" action="<?php echo base_url(); ?>index.php/aluno/send_card">
          <input type="hidden" name="from_student" value="<?php echo $from_student; ?>">
          <input type="hidden" name="to_student" value="<?php echo $to_student; ?>">
          <?php if ($card) : ?>
            <input type="hidden" name="card" value="<?php echo $card->id; ?>">
          <?php endif; ?>
          <fieldset>
            <?php for ($i=1; $i <= 14; $i++) : ?>
              <label for="type-<?php echo $i; ?>">
                <figure class="logo">
                  <img src="https://gestaowebescola.net.br/piaget/img/birth_cards/CARTÃO-<?php echo $i; ?>.jpg" alt="Imagem principal" onerror="this.onerror=null; this.src='<?php echo $this->session->userdata('logosite'); ?>';">
                </figure>
                <input type="radio" name="type" id="type-<?php echo $i; ?>" <?php echo $card && (int)$card->type === $i ? 'checked' : ''; ?> value="<?php echo $i; ?>">
              </label>
            <?php endfor; ?>
          </fieldset>
          <button>Enviar</button>
      </form>
    </div>
  </section>

<!-- Start Include: Core -->
<?php include('core.php'); ?>
<!-- End Include: Core --> 
</body>
</html>