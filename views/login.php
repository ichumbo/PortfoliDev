<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" integrity="sha384-tViUnnbYAV00FLIhhi3v/dWt3Jxw4gZQcNoSCxCIFNJVCx7/D55/wXsrNIRANwdD" crossorigin="anonymous">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
        <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
       <script src="https://www.google.com/recaptcha/api.js" async defer></script>
       <!-- <script src="https://kit.fontawesome.com/76cb39bc20.js" crossorigin="anonymous"></script> -->
       <script src="/fontawesome2/fontawesome-free-6.7.2-web/js/fontawesome.min.js" ></script>
       <link rel="stylesheet" href="/fontawesome2/fontawesome-free-6.7.2-web/css/all.min.css" >
       <link rel="stylesheet" href="<?php 
            echo base_url(); ?>css/style.css">
        <script>
            window.onload = function() {
            var recaptcha = document.forms["form1"]["g-recaptcha-response"];
            recaptcha.required = true;
            recaptcha.oninvalid = function(e) {
            // fazer algo, no caso to dando um alert
            	alert("Por favor complete o captcha");
              }
           }
       </script>
        <title>Área do aluno</title>
        <style>
            
        </style>
    </head>
    <body class="login d-flex between align-center background-green">
        <div class="logo">
            <img src="<?php 
            echo base_url(); ?>img/logo.jpeg"  alt="Logo"  > 
        </div>
        
        <form class="d-flex justify-center dir-column align-center" action="<?php echo base_url(); ?>index.php/aluno/autentica" method="post" id='form1'>
            <?php if (validation_errors()) { ?>
                <div class="">
                    <?= validation_errors(); ?>
                </div>
            <?php } elseif(isset($login_fail)) { ?>
                <div class='alert alert-danger'>
                    <?= $login_fail ?>
                </div>
            <?php } ?>
            <label class="form-field d-flex align-center">
                <i class="fa-solid fa-user txt-largest txt-green"></i>
                <input value="<?= $user ?>" type="text" name="matricula" placeholder="Matrícula" class="background-lightgray border-gray">
            </label>
            
            <label class="form-field d-flex align-center senha-container">
                <i class="fa-solid fa-lock txt-largest txt-green"></i>
                <input value="<?= $senha ?>" type="password" name="senha" id="senha" placeholder="Senha" class="background-lightgray border-gray">
                <i class="fa-solid fa-eye toggle-password position-eye" id="togglePassword"></i>
            </label>
            <button class="btn submitButton background-green" >Entrar </button> 
            <div class="g-recaptcha" style='margin: 0 auto;' data-sitekey="6LeK0LgqAAAAAB7tiqcQZegbOlRveibBwRszLzbI" data-callback="recaptchaCallback" data-expired-callback="recaptchaExpired"></div>
        </form>
        <!-- <form class="container" action="<?php echo base_url(); ?>index.php/aluno/autentica" method="post" id='form1'>
            <div class="row">
                <div class="col-lg-4 col-md-3 col-sm-2"></div>
                <div class="col-lg-4 col-md-6 col-sm-8">
                    <div class="logo">
                        <img src="<?php 
                        echo base_url(); ?>/img/genium.png"  alt="Logo"  > 
                    </div>
                    <div class="row loginbox">                    
                        <div class="col-lg-12">
                            <span class="singtext" >Login</span>   
                        </div>
                        
                        <?php
                            if (validation_errors()) {
                        ?>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <?= validation_errors(); ?>
                        </div>
                        <?php
                            } else if(isset($login_fail)) {
                        ?>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class='alert alert-danger'>
                                <?= $login_fail ?>
                            </div>
                        </div>
                        <?php
                            }
                        ?>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <input class="form-control" name="matricula" type="text" placeholder="Matrícula" value="<?php echo set_value('matricula')?>"> 
                            <div class="help-block">Preencha este campo</div>
                        </div>
                        <div class="col-lg-12  col-md-12 col-sm-12">
                            <input class="form-control" name="senha" type="password" placeholder="Senha" >
                            <div class="help-block">Preencha este campo</div>
                        </div>

                        <div class="col-lg-12  col-md-12 col-sm-12">
                            
                        </div>

                        <div class="col-lg-12  col-md-12 col-sm-12">
                            <button class="btn  submitButton" >Entrar </button> 
                        </div>
                        

            			<div class="g-recaptcha" style='margin: 0 auto;' data-sitekey="6LeK0LgqAAAAAB7tiqcQZegbOlRveibBwRszLzbI" data-callback="recaptchaCallback" data-expired-callback="recaptchaExpired"></div>
						
                    </div>

                </div>
                <div class="col-lg-4 col-md-3 col-sm-2"></div>
            </div>
        </form> -->
        <script>
            var submitted = false;
            $('button').click(function() {
                //$('form').submit();
            });
            $('form').submit(function(e) {
                submitted = true;
                var user = $('[name=matricula]');
                var pass = $('[name=senha]');
                if (user.val() && pass.val()) {
                    return true;
                } else {
                    event.preventDefault();
                    if (!user.val()) {
                        user.parent().find('.help-block').show();
                    }
                    if (!pass.val()) {
                        pass.parent().find('.help-block').show();
                    }
                    return false;
                }
            })
            function showError(e) {
                var $input = $(this);
                var help = $input.parent().find('.help-block');
                if ($input.val()) {
                    help.hide()
                } else if (submitted || e.type==='blur') {
                    help.show();
                }
            }
            $('input[type=text],input[type=password]').keyup(showError).blur(showError)
        </script>
        <script>
            document.getElementById("togglePassword").addEventListener("click", function () {
                const passwordInput = document.getElementById("senha");
                const isPassword = passwordInput.type === "password";
                passwordInput.type = isPassword ? "text" : "password";
                this.classList.toggle("fa-eye");
                this.classList.toggle("fa-eye-slash");
            });
        </script>
    </body>
</html>