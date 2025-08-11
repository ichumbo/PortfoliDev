<script type="text/javascript">
  function validar(){
	  //-- Informações Gerais //--
	  form=document.professor;
	  if (document.getElementById("matricula").value == "") {
		  alert("Por favor, digite sua matrícula.");
		  document.getElementById("matricula").focus();
		  return false;
	  }
	/*  if (document.getElementById("senha").value=="") {
		  alert("Por favor, digite o sua senha.");
		  document.getElementById("senha").focus();
		  return false;
	  }							*/
  }
</script>
</head>
<body class="login-page"> 
 
<!-- Start: Main -->
<div id="main">
  <div class="container">
    <div class="row">
      <div id="page-logo"> <img src="https://gestaowebescola.net.br/piaget.com.br/abaco/img/logo.gif" width=182 height=102  class="img-responsive" alt="logo"> </div>
    </div>
    <div class="row">
      <div class="panel">
        <div class="panel-heading">
          <div class="panel-title"> <i class="glyphicons glyphicons-lock"></i> Login </div>
           <span class="panel-title-sm pull-right padding-right-sm">Sistema Pedagógico Integrado</span>
          </div>
        <form class="cmxform" id="altForm" id='professor' name-'professor action="<?php echo base_url(); ?>index.php/aluno/autentica" method="post" onSubmit="return validar();">
        <div class="panel-body">
            <div class="form-group">
              <div class="input-group"> <span class="input-group-addon"><i class="glyphicons glyphicons-e-mail"></i> </span>
                <input type="text" class="form-control phone" name='matricula' id='matricula' autocomplete="on" placeholder="matrícula" value="<?php echo set_value('matricula')?>">
              </div>
            </div>
            <?php echo form_error('matricula')?>
            <div class="form-group">
              <div class="input-group"> <span class="input-group-addon"><i class="glyphicons glyphicons-keys"></i> </span>
                <input type="password" class="form-control product" name='senha' id='senha' autocomplete="off" placeholder="Senha">
              </div>
            </div>
            <?php echo form_error('senha')?>
            <?php if(isset($login_fail)) echo "<div class='alert alert-warning login-alert'>$login_fail</div>";?>
          </div>
          <div class="panel-footer"><?/* <span class="panel-title-sm pull-left" style="padding-top: 7px; font-size:15px;"> <i class="glyphicons glyphicons-unlock"></i> <a href='<?php echo base_url()?>index.php/professor/recovery'> Esqueceu sua senha?</a></span>*/ ?>
            <div class="form-group margin-bottom-none">
            
			  
              <input class="btn btn-primary pull-right" type="submit" value="Login" />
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
