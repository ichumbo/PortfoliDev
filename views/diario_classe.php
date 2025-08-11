<link rel="stylesheet" href="<?php 
	echo base_url(); ?>css/style.css">
</head>
<body class="dashboard"> 
<style>
        /* Estilo opcional para o toast */
        #toast {
            visibility: hidden;
            min-width: 250px;
            background-color: #333;
            color: #fff;
            text-align: center;
            border-radius: 2px;
            padding: 16px;
            position: fixed;
            z-index: 1;
            left: 50%;
            bottom: 30px;
            font-size: 17px;
            transform: translateX(-50%);
        }
    </style>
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
		<h3 class="title-section txt-largest"><i class="fa-solid fa-calendar-check"></i> Frequência</h3>
   		<?php foreach($diario as $materia => $faltas) : ?>
			<details id="<?php echo slugify("$materia"); ?>">
				<summary><?php echo get_discipline_icon($materia); ?> <?php echo $materia; ?></summary>
				<div class='table-responsive'>
					<table width='100%' class='table table-hover'>
						<thead>
							<tr>
								<th style="text-align:center">Data</th>
								<th style="text-align:center">F</th>
								<th style="text-align:center">P</th>
								<th style="text-align:center">-</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($faltas as $data => $falta) : ?>
								<tr id="<?php echo slugify("{$materia}_{$data}") ?>">
									<td style="text-align:center"><?php echo date('d/m', strtotime($data)); ?></td>
									<td style="text-align:center"><?php echo $falta->faltas; ?></td>
									<td style="text-align:center"><?php echo $falta->presencas; ?></td>
									<td style="text-align:center"><a class="button" href="<?php echo base_url(); ?>index.php/aluno/conteudo_programatico#<?php echo slugify("{$materia}_{$data}") ?>">Ver Conteúdo</a></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</details>
		<?php endforeach; ?>
	</section>
</div>
<!-- Start Include: Core -->
<?php include('core.php'); ?>
<!-- End Include: Core --> 
<script>
  window.addEventListener('DOMContentLoaded', () => {
    const hash = window.location.hash;
    if (hash) {
		const match = hash.match(/#(.*?)_/);
		const materia = match ? `#${match[1]}` : null;
		const details = document.querySelector(materia);
		const content = document.querySelector(hash);
		console.log(details);

      if (details && details.tagName.toLowerCase() === 'details') {
        details.open = true;
        // Opcional: rolar até o elemento
		content.classList.add('current')
        content.scrollIntoView({ behavior: 'smooth' });
		content.addEventListener('mouseout', () => {
			content.classList.remove('current')
		});
      }
    }
  });
</script>

</body>
</html>
