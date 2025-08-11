<head>
  <link rel="stylesheet" type="text/css" href="views/css/estilo_informativo.css" />
  <link rel="stylesheet" href="<?php 
	echo base_url(); ?>css/diario.css">
  <style>
    details details {
      margin-bottom: 10px;
    }
    details details > div {
      padding: 10px;
    }
    h3 small {
      margin-left: 10px;
      font-size: .7em;
    }
    h3 {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
  </style>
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
      <br>
		  <h3 class="title-section txt-largest"><i class="fa-solid fa-newspaper"></i> Relação de Informativos</h3>
      <?php foreach($aviso_geral as $mes => $infos) : ?>
        <details id="<?php echo slugify("$mes"); ?>">
          <summary><?php echo $meses[$mes-1]; ?></summary>
          <?php
            foreach ($infos as $key => $info) { ?>
              <details id="<?php echo slugify("$info->id"); ?>">
                <summary><h3><span><?php echo $info->assunto; ?></span> <small>Data: <?php echo $info->horario; ?></small></h3></summary>
                <div><?php echo $info->mensagem; ?></div>
              </details>
          <?php
            }
          ?>
        </details>
      <?php endforeach; ?>
      
      </section>
          <!-- End: Content -->

          <!-- End: Main -->


          <!-- Start Include: Core -->
          <?php include('core.php'); ?>
          <!-- End Include: Core -->


          <script type="text/javascript">
            jQuery(document).ready(function() {
              // Sets interval...what is transition slide speed?
              $('#myCarousel').carousel({
                interval: 3000
              });
              $("a.VerMensagem").on("click", function() {
                $('.ocultar_aviso').css("display", "block")
                $('.VerMensagem').css("display", "none")
                
              });
                

              
            });
          </script>

</body>

</html>