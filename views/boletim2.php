<link rel="stylesheet" href="<?php 
	echo base_url(); ?>css/diario.css">
</head>
<?= "<style> 
  body{height: 100svh;}
  #main {height: 89%;}
</style>" ?>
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
<section id="content" style="margin-top: 50px;
  display: flex;
  justify-content: center;
  padding: 0px !important;
  overflow: hidden;
  height: 100%;
">
<?php
  $matricula = $this->session->userdata('matricula');
  $turno = $this->session->userdata('turno');
  $turma = $this->session->userdata('turma');
  $unidade = $this->session->userdata('unidade');
  $anoletivo = date('Y');
  $url = "https://gestaowebescola.net.br/piaget/imprimir.php?tipo=imprimir_historico_notas_aluno_novo&curso={$serie}&matricula={$matricula}&turno={$turno}&turma={$turma}&unidade={$unidade}&anoletivo={$anoletivo}&site=1&dep=0";
?>
<iframe src="<?php echo $url; ?>" frameborder="0" style="width: 100vw; height: 100%;"></iframe>
</section>

<!-- Start Include: Core -->
<?php include('core.php'); ?>
<!-- End Include: Core --> 
</body>
</html>