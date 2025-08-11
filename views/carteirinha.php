<?php
$session = $this->session;

$id           = $session->userdata('id');
$matricula    = $session->userdata('matricula');
$nome         = $session->userdata('nome');
$unidade      = $session->userdata('unidade');
$nome_unidade = $session->userdata('nome_unidade');
$nome_turma   = $session->userdata('nome_turma');
$serie        = $session->userdata('serie');
$turma        = $session->userdata('turma');
$turno        = $session->userdata('turno');
$anoletivo    = '2025';
$datanasc     = $session->userdata('nascimento');
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Carteirinha - <?php echo $nome; ?></title>
  <link rel="stylesheet" href="<?php echo base_url(); ?>css/style.css">
</head>
<body>
  <div class="carteirinha">
    <div class="foto-carteirinha">
      <figure>
          <img src="https://gestaowebescola.net.br/piaget/carometro/thumb/<?php echo $this->session->userdata('matricula') ?>.JPG" alt="Imagem principal">
      </figure>
    </div>

    <div class="carteirinha-info">
      <div class="info-aluno">
        <h3>Nome:</h3>
        <p><?php echo $nome; ?></p>
      </div>

      <div class="blocos-carteirinha">
        <div class="info-aluno">
          <h3>Matrícula:</h3>
          <p><?php echo $matricula; ?></p>
        </div>
        <div class="info-aluno">
          <h3>Data Nascimento:</h3>
          <p><?php echo $datanasc; ?></p>
        </div>
      </div>

      <div class="blocos-carteirinha2">
        <div class="info-aluno">
          <h3>Turma:</h3>
          <p><?php echo $nome_turma; ?></p>
        </div>
        <div class="info-aluno">
          <h3>Ano Letivo:</h3>
          <p><?php echo $anoletivo; ?></p>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
