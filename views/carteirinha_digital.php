</head>
<style>

body, html {
  margin: 0;
  padding: 0;
  overflow-x: hidden;
  height: 100svh;
}

canvas {
  display: block;
  max-width: 100vw;
  margin: auto;
  border: 1px solid #ccc;
}

@media (max-width: 768px) {
  canvas {
    margin-top: 25%;
    transform: rotate(90deg);
    transform-origin: center center;
  }
}

</style>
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
        <h3 class="title-section txt-largest" style="margin: 55px 10px 10px;">
            <!-- <i class="fa-solid fa-coins" aria-hidden="true"></i> -->
           Carteirinha Digital</h3>
          <div class="panel-body">
          <canvas id="carteirinhaCanvas" width="600" height="350"></canvas>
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
<script>
  const canvas = document.getElementById('carteirinhaCanvas');
  const ctx = canvas.getContext('2d');

  const bgImage = new Image();
  const alunoImage = new Image();

  bgImage.src = 'https://piaget.acessoareadoaluno.com.br/aluno/img/carteirinha.jpeg';
  alunoImage.src = 'https://gestaowebescola.net.br/<?=$this->session->userdata("carometro"); ?>';
  console.log(alunoImage.src);

  // Define as dimensões e a posição da foto retangular
  const fotoX = 66;
  const fotoY = 35;
  const fotoWidth = 140;
  const fotoHeight = 187;
  const borderRadius = 15; // Raio para as bordas arredondadas

  let bgLoaded = false;
  let alunoLoaded = false;

  bgImage.onload = () => {
    bgLoaded = true;
    tentarDesenhar();
  };

  alunoImage.onload = () => {
    alunoLoaded = true;
    tentarDesenhar();
  };

  alunoImage.onerror = () => {
    alunoLoaded = false;
    tentarDesenhar();
  };

  function tentarDesenhar() {
    if (!bgLoaded) return;

    ctx.drawImage(bgImage, 0, 0, canvas.width, canvas.height);

    if (alunoLoaded) {
      desenharFotoRetangularArredondada();
    } else {
      desenharRetanguloBrancoArredondado();
    }

    desenharTextos();
  }

  function arredondarBordas(ctx, x, y, width, height, radius) {
    ctx.beginPath();
    ctx.moveTo(x + radius, y);
    ctx.lineTo(x + width - radius, y);
    ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
    ctx.lineTo(x + width, y + height - radius);
    ctx.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
    ctx.lineTo(x + radius, y + height);
    ctx.quadraticCurveTo(x, y + height, x, y + height - radius);
    ctx.lineTo(x, y + radius);
    ctx.quadraticCurveTo(x, y, x + radius, y);
    ctx.closePath();
  }

  function desenharFotoRetangularArredondada() {
    ctx.save();
    arredondarBordas(ctx, fotoX, fotoY, fotoWidth, fotoHeight, borderRadius);
    ctx.clip();
    ctx.drawImage(alunoImage, fotoX, fotoY, fotoWidth, fotoHeight);
    ctx.restore();
  }

  function desenharRetanguloBrancoArredondado() {
    ctx.save();
    arredondarBordas(ctx, fotoX, fotoY, fotoWidth, fotoHeight, borderRadius);
    ctx.fillStyle = "#ffffff";
    ctx.fill();
    ctx.restore();
  }

  function desenharCampo(ctx, label, valor, x, y) {
    ctx.font = "bold 16px Arial";
    ctx.fillStyle = "#000";
    ctx.fillText(label, x, y);

    ctx.font = "16px Arial";
    ctx.fillStyle = "#00ae47";
    ctx.fillText(valor, x, y + 20);
  }


  function desenharTextos() {
    ctx.textAlign = "left";
    var left = 245;
    var top = 45;

    ctx.font = "bold 16px Arial";
    ctx.fillStyle = "#000";
    ctx.fillText("Nome:", left, top);
    ctx.font = "16px Arial";
    ctx.fillStyle = "#00ae47";
    desenharTextoComQuebra(ctx, "<?= $this->session->userdata('nome'); ?>", left, top + 20, 300, 25);

    desenharCampo(ctx, "Matrícula:", "<?= $this->session->userdata('matricula'); ?>", left, top + 70);

    desenharCampo(ctx, "Data Nascimento:", "<?= $carteirinha->aluno_data_nasc; ?>", left + 150, top + 70);

    desenharCampo(ctx, "Turma:", "<?= $carteirinha->turma; ?>", left, top + 120);

    desenharCampo(ctx, "Ano Letivo:", "<?= $carteirinha->anoletivo; ?>", left + 150, top + 120);
  }

  function desenharTextoComQuebra(ctx, texto, x, y, maxWidth, lineHeight) {
    const palavras = texto.split(' ');
    let linha = '';
    for (let i = 0; i < palavras.length; i++) {
      const testeLinha = linha + palavras[i] + ' ';
      const largura = ctx.measureText(testeLinha).width;

      if (largura > maxWidth && i > 0) {
        ctx.fillText(linha, x, y);
        linha = palavras[i] + ' ';
        y += lineHeight;
      } else {
        linha = testeLinha;
      }
    }
    ctx.fillText(linha, x, y);
  }
</script>
</body>
</html>
