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
        <div class="panel">
          <div class="panel-heading">
            <div class="panel-title">
              <h3 class="title-section"><span class="glyphicons glyphicons-stats"></span> Pendências Financeiras</h3>
            </div>
          </div>
          <div class="panel-body">
		  <?php if($this->session->userdata('acesso_boletim') == 0){ ?>
			 <iframe src='<?php echo $this->session->userdata('site');?>imprimir.php?tipo=gerar_carta_cobranca&curso=<?php echo $this->session->userdata('unidade');?>&modalidade=&curso=<?php echo $this->session->userdata('serie');?>&turma=<?php echo $this->session->userdata('turma');?>&turno=<?php echo $this->session->userdata('turno');?>&matricula=<?php echo $this->session->userdata('matricula');?>&anoletivo=<?php echo date('Y');?>&site=1' 
					id='corpo' name='corpo' width='1100' style="min-height:1400px; width:100%;overflow: scroll;-webkit-overflow-scrolling: touch;" marginwidth='0' marginheight='0' align='top' scrolling='yes' frameborder='0'></iframe>  
            <?php } ?>         
		 </div>
        </div>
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
