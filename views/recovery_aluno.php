<script type="text/javascript">
  function validar(){
	  //-- Informações Gerais //--
	  form=document.professor;
	  if (document.getElementById("matricula").value == "") {
		  alert("Por favor, digite sua matrícula.");
		  document.getElementById("matricula").focus();
		  return false;
	  }	
	  						
  }
</script>
</head>
<body class="login-page"> 
 
<!-- Start: Main -->
<div id="main">
  <div class="container">
    <div class="row">
      <div id="page-logo"> <img src="<?php echo base_url()?>img/logos/logo-red.png" class="img-responsive" alt="logo"> </div>
    </div>
    <div class="row">
      <div class="panel">
        <div class="panel-heading">
          <div class="panel-title"> <i class="glyphicons glyphicons-unlock"></i>Recuperar Senha</div>
           <span class="panel-title-sm pull-right padding-right-sm">Sistema Pedagógico Integrado</span>
          </div>
        <form class="cmxform" id="altForm" id='professor' name-'professor' action="<?php echo base_url(); ?>index.php/aluno/reminder" method="post" onSubmit="return validar();">
          <div class="panel-body">
          <?php if($envio == 1){ ?>
            <div class="alert alert-success alert-dismissable">
              <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
              <strong>Email encontrado!</strong> Enviamos para seu email seus dados de acesso.</div>
            <?php } elseif($envio == 2){ ?>
            <div class="alert alert-danger alert-dismissable">
              <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
              <strong>Dados inválidos!</strong> Email não encontrado. </div>
            <?php } ?>
            
            <div class="form-group">
            Digite o número de matrícula do(a) aluno(a) e enviaremos os dados de acesso para os e-mails cadastrados em nosso sistema. Caso você não receba, entre em contato com a secretaria para verificar seus dados através do telefone (22) 2664-2514 de segunda a sexta, das 08:00 às 18:00.<br><br>
              <div class="input-group"> <span class="input-group-addon"><i class="glyphicons glyphicons-user"></i> </span>
                <input type="text" class="form-control matricula" name='matricula' id='matricula' maxlength="12" autocomplete="on" placeholder="digite sua matricula" 
                value="<?php echo set_value('matricula')?>">
                
            
              </div><br>
              <b>Caso não receba o email envie-nos uma mensagem <a href='http://www.cepreuniversitario.com.br/index.php/site/contato'>clicando aqui</a></b>.
            
            </div>
            <?php echo form_error('matricula')?>
            <?php if(isset($login_fail)) echo "<div class='alert alert-warning login-alert'>$login_fail</div>";?>
          </div>
          <div class="panel-footer"> 
            <div class="form-group margin-bottom-none">
               <?php if($envio != 1){ ?><input class="btn btn-primary pull-right" type="submit" value="Recuperar Senha" />
			   <?php } else { ?><input class="btn btn-primary pull-right" type="button" value="Voltar" onClick="self.location='<?php echo base_url(); ?>index.php/aluno'" /> <?php } ?>
              <div class="clearfix"></div>
              
            </div>
            
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- End: Main --> 

<!-- Start Include: Core -->
<?php include('core.php'); ?>
<!-- End Include: Core --> 

</body>
</html>
