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
              <h3 class="title-section"><span class="glyphicons glyphicons-edit"></span> Relatório de Ocorrências</h3>
				<table width='100%' class='table table-hover'>
					<thead>
						<tr>
							<th style="text-align:center">#</th>
							<th style="text-align:left;width:50px;">Tipo</th>
							<th style="text-align:center;">Data</th>
							<th style="text-align:left;width:300px;">Descrição</th>				
						</tr>
                    </thead>		
				</tr>                   
                    
                    <?php
					$i=0;
					$total_ocorrencias = count($ocorrencias);									
					foreach($ocorrencias as $ocorrencia){
					 $i++;
					 if($ocorrencia->tipo == 0){ $tipo = "<span class='label label-primary margin-right-sm'>Ocorrência</span>"; $bg=''; }
					 elseif($ocorrencia->tipo == 1){ $tipo = "<span class='label label-inverse margin-right-sm'>Advertência</span>"; 
					 $bg='background-color:#F2DEDE; color:#A94442; font-weight:bold;'; }
					 elseif($ocorrencia->tipo == 2){ $tipo = "<span class='label label-primary margin-right-sm'>Suspensão</span>"; $bg='background-color:#F2DEDE; color:#A94442; font-weight:bold;'; }
					 elseif($ocorrencia->tipo == 3){ $tipo = "<span class='label label-default margin-right-sm'>Atraso</span>"; $bg=''; }
					 elseif($ocorrencia->tipo == 4){ $tipo = "<span class='label label-warning margin-right-sm'>Carteirinha</span>"; $bg=''; }	
					 elseif($ocorrencia->tipo == 5){ $tipo = "<span class='label label-info margin-right-sm'>Uniforme</span>";	 $bg=''; }
					 elseif($ocorrencia->tipo == 6){ $tipo = "<span class='label label-primary margin-right-sm'>Notificação</span>"; $bg=''; }	
                   	?>
					<tbody>
                    <tr style='font-size:14px;<?php echo $bg;?>'>
						<td align='center'><?php echo $i;?>.</td>
						<td align='left' width=100><?php echo $tipo;?></td>
						<td align='center'><?php echo $ocorrencia->data." - ".$ocorrencia->horario; ?></td>
						<td align='left' width=300><?php echo $ocorrencia->descricao; ?></td>
					</tr>
                    </tbody>
					<?php } ?>
                    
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
  </section>
  <!-- End: Content --> 
</div>
<!-- End: Main --> 

<!-- Start Include: Core -->
<?php include('core.php'); ?>
<!-- End Include: Core --> 

</body>
</html>
