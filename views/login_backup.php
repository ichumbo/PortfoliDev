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
            html, body {
                background: #aaa;
            }
            .help-block {display: none;color:red;position: relative;top:-12px;left:4px;}
            .alert {margin-top:1rem}
            
             /*bootstrap class override for login page only*/
            .form-control{
                border-radius: 0px;
                margin: 12px 3px;
                height: 40px;
            }
            .logo{
                margin: auto;
                text-align: center;
                padding-top: 20%;
            }
            .logo img{
                
            }
            /*footer*/ 
            .footer a{
                color: #000;
                text-decoration: none;
            }
            .footer{
                color: #000;
                text-align: center;
            }
            /*footer end*/ 


            /*for logintemplate blue*/
            .grayBody{
                background-color: #E9E9E9;
            }
            .loginbox{
                margin-top: 5%;
                border-top: 6px solid #0088D8;
                background-color:#fff;
                padding: 20px;
                box-shadow: 0 10px 10px -2px rgba(0,0,0,0.12),0 -2px 10px -2px rgba(0,0,0,0.12);    
            }
            .singtext{    
                font-size: 28px;  
                color: #0088D8;
                font-weight: 500;
                letter-spacing: 1px;
            }
            .submitButton{
                background-color: #0088D8;
                color: #fff;
                margin-top: 12px;
                margin-bottom: 10px;
                padding: 10px 0px;
                width: 100%;
                margin-left: 2px;
                font-size: 16px;
                border-radius: 0px;
                outline: none;
            }
            .submitButton:hover,.submitButton:focus{
                color: #fff;  
                outline: none;
            }
            .forGotPassword{
                background-color: #F2F2F2; 
                padding: 15px 0px;
                text-align: center;

            }
            .forGotPassword:hover{
                 box-shadow: 0 10px 10px -2px rgba(0,0,0,0.12);    
            }
            .forGotPassword a{
                color: #000;
                outline: none;
            }
            .forGotPassword a:hover, .forGotPassword a:active,.forGotPassword a:focus{  
                text-decoration: none; 
                outline: none;
            }
        </style>
    </head>
    <body>
        <form class="container" action="<?php echo base_url(); ?>index.php/aluno/autentica" method="post" id='form1'>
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
        </form>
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
        
    </body>
</html>