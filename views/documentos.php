	<link rel="stylesheet" href="<?php echo base_url(); ?>css/style.css">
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
		  <div class="panel-body">
            <h3 class="title-section txt-largest"><i class="fa-solid fa-folder-open"></i> Documentos Pendentes</h3>
				
                <?php
				// CURSOS TECNICOS:
				if($modalidade == 2){
					
					$array = array(
					'1' => 'Cópia autenticada do Certificado de Conclusão do Ensino Médio',
					'2' => 'Cópia autenticada do Histórico Escolar do Ensino Médio',
					'3' => 'Cópia da Carteira de Identidade ou equivalente',
					'4' => 'Cópia do CPF',
					'5' => 'Cópia do Comprovante de Residência',
					'6' => 'Cópia da Certidão de Nascimento ou Casamento',
					'7' => 'Cópia do D.O',
					'8' => '3 Fotos 3x4 (recentes)',
					'9' => 'Cópia do Atestado Médico com o fator RH',
					'10' => 'Cópia do Cpf e Identidade do Segundo Responsável',
					'11' => 'Cópia da certidão de nascimento ou casamento');
					
				} else {
					
					$array = array(
					'1' => 'Cópia autenticada do Diploma de Graduação',
					'2' => 'Cópia da Certidão do Conselho Definitiva',
					'3' => 'Cópia da Carteira de Identidade',
					'4' => 'Cópia do CPF',
					'5' => 'Cópia do Comprovante de Residência',
					'6' => '3 retratos 2x2 (recentes)',
					'7' => 'Cópia do D.O.',
					'8' => 'Cópia do Cpf e Identidade do Segundo Responsável',
					'9' => 'Cópia da certidão de nascimento ou casamento');
					
				}
				
					
				?>
                
				<div class="table-responsive">
					<table width='100%' class='table table-hover' style="font-size:13px">
						<thead>
							<tr class="txt-large">
								<th style="text-align:center">#</th>
								<th style="text-align:left">Documentos</th>
								<th style="text-align:center">Situação</th>	
							</tr>
						</thead>	    
						<tbody>	
							
							<?php
								$i=0;
								foreach($array as $chave => $valor){
									$entregue='';
									$i++;
									foreach($documentos as $documento){
										if($documento->documento == $chave) $entregue="<span class='tag txt-medium success'>
											<i class='fa-solid fa-circle-check txt-small'></i>
											ENTREGUE
										</span>";
									}
									if($entregue == '') $entregue = "<span class='tag txt-medium warning'>
											<i class='fa-solid fa-circle-xmark txt-small'></i>PENDENTE</span>";
									echo "
									<tr class='txt-mdLarge'>
										<td align='center'>$i</td>
										<td align='left'>$valor</td>
										<td style='width:130px' align='center'>
											$entregue
										</td>
									</tr>";
										
								}
							?>
							<tr>
								<td colspan='3'><b>Sr. Responsável e/ou aluno, assim que possível, favor entregar os documentos acima pendentes na secretaria da escola.</b></td>
							</tr>
							
						</tbody>		
					</table>
				</div>
            </div>
          </div>
        </div>
        
        
      </div>
      
                 
            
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
