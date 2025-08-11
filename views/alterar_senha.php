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
        <script type="text/javascript">
          function validar() {
            //-- Informações Gerais //--
            form = document.professor;
            if (document.getElementById("matricula").value == "") {
              alert("Por favor, digite sua matrícula.");
              document.getElementById("matricula").focus();
              return false;
            }

            if (document.getElementById("senha").value == "") {
              alert("Por favor, digite sua senha.");
              document.getElementById("senha").focus();
              return false;
            }

            if (document.getElementById("senha_confirmacao").value == "") {
              alert("Por favor, confirme sua senha.");
              document.getElementById("senha_confirmacao").focus();
              return false;
            }

            // if (document.getElementById("email").value == "") {
            //   alert("Por favor, digite o email.");
            //   document.getElementById("email").focus();
            //   return false;
            // }

          }
        </script>
        </head>

        <body class="login-page">

          <!-- Start: Main -->
         
              <div class="row">
                <div class="panel">
                  <div class="panel-heading">
                    <div class="panel-title title-section"> <i class="glyphicons glyphicons-unlock"></i>Alterar Senha</div>
                  </div>
                  <form class="cmxform" id="altForm" id='professor' name-'professor' action="<?php echo base_url(); ?>index.php/aluno/att_senha" method="post" onSubmit="return validar();">
                    <div class="panel-body">
                      <?php if ($envio == 1) { ?>
                        <div class="alert alert-success alert-dismissable">
                          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                          <strong class="form-group">Matrícula/senha incorretas</strong>
                        </div>
                      <?php } elseif ($envio == 2) { ?>
                        <div class="alert alert-danger alert-dismissable">
                          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                          <strong class="form-group">A nova senha não pode ser igual a matrícula
                        </div>
                      <?php } elseif ($envio == 3) { ?>
                        <div class="alert alert-danger alert-dismissable">
                          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                          <strong class="form-group">A senha e a confirmação da senha não correspondem
                        </div>
                      <?php } elseif ($envio == 4) { ?>
                        <div class="alert alert-danger alert-dismissable">
                          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                          <strong class="form-group">a senha digitada deve ter no mínimo 6 caracteres além de letras e números
                        </div>
                      <?php } elseif ($envio == 5) { ?>
                        <div class="alert alert-danger alert-dismissable">
                          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                          <strong>email inválido</strong>
                        </div>
                        <br>
                      <?php } ?>


                      <div class="form-group">
                        Olá <?= $this->session->userdata('nome'); ?>, Para acessar o sistema é necessário atualizar seu acesso. <b>A senha deve ter no mínimo 6 caracteres entre letras e números</b></span>
                        <br>
                        <br>

                        <div class="input-group"> <span class="input-group-addon"><i class="glyphicons glyphicons-lock"></i> </span>
                          <input type="text" class="form-control matricula" name='senha' id='senha' maxlength="12" autocomplete="on" required placeholder="Digite sua nova senha" value="<?php ?>">
                        </div>
                        <br>
                        <div class="input-group"> <span class="input-group-addon"><i class="glyphicons glyphicons-lock"></i> </span>
                          <input type="text" class="form-control matricula" name='senha_confirmacao' id='senha_confirmacao' maxlength="12" autocomplete="on" required placeholder="Confirme sua nova senha" value="<?php ?>">
                        </div>
                        <br>
                        <!-- <div class="input-group"> <span class="input-group-addon"><i class="glyphicons glyphicons-e-mail"></i> </span>
                          <input type="text" class="form-control matricula" name='email' id='email' autocomplete="on" required placeholder="digite seu email" value="">
                        </div> -->

                      </div>
                      <?php echo form_error('matricula') ?>
                      <?php if (isset($login_fail)) echo "<div class='alert alert-warning login-alert'>$login_fail</div>"; ?>
                    </div>
                    <div class="panel-footer">
                      <div class="form-group margin-bottom-none">
                        <?php if ($envio != 1) { ?><input class="btn btn-primary pull-right" type="submit" value="Alterar" />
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


      </div>
  </div>

  </div>
  </div>
  </div>
  </div>
  </div>
  </section>
  <!-- End: Content -->
  </div>
  <!-- End: Main -->

  <!-- Start Include: Core -->
  <?php include('core.php'); ?>
  <!-- End Include: Core -->

</body>

</html>