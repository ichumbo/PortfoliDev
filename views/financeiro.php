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
   
    <div class="container">
	<?php if($this->session->userdata('acesso_financeiro') == 0){ ?>
    <div class="row">
        <div class="col-lg-12">
          <div class="panel">         
		  <div class="panel-body">
              <h3 class="title-section txt-largest"><i class="fa-solid fa-coins"></i> Extrato Financeiroaaaa</h3>
			  <div class='table-responsive'>
				<table width='100%' class='table table-hover'>
					<thead>
						<tr>
							<th style="text-align:center">#</th>
							<th style="text-align:center">Banco</th>
							<th style="text-align:center">Valor Parcela</th>
							<th style="text-align:center">Valor até o vencto	</th>
							<th>Vencimento</th>
                            <th style="text-align:center">Dias de Atrasoa</th>
                            <th style="text-align:center">Juros</th>
                            <th style="text-align:center">Multa</th>
                            <th style="text-align:center">Valor Atual</th>                          
							<th style="text-align:center">Imprimir 2ª via</th>
							<th>Situação Pagamento</th>						
						</tr>
                    </thead>		
				</tr>
	<tbody>
				<?php
				$i=0;
				$total_parcelas = count($financeiro);
				foreach($financeiro as $dados){
					$idParcela = $dados->id_parcela;
					$banco = $dados->banco;
					
					$i++;	
					$parcela_valores[] = $dados->valor_parcela;
					
					if($dados->banco == 0) $banco = "BRADESCO"; 
					elseif($dados->banco == 1) $banco = "SANTANDER"; 
					elseif($dados->banco == 2) $banco = "ITAÚ"; 
					elseif($dados->banco == 3) $banco = "SICREDI"; 
					elseif($dados->banco == 4) $banco = "CAIXA"; 
					
					
					// data vencimento
					$data_vencimento = $dados->data_vencto_situacao;
					// data inicial
					$inicio = date("m/d/Y"); 
					// calcula atraso
					$atraso = round((strtotime($inicio) - strtotime($data_vencimento)) / (24 * 60 * 60), 0); 
					
					// banco e pagina de impressão
					$pagina = 'geraBoleto.php';
					
					$valor= $dados->valor_parcela-$dados->desconto_vencto1;
					
					if($dados->baixa == 0){
						if($atraso <= 0){
							$atraso_dias = '-';
							$juros = '-';
							$multa = '-';
							$valor_atual = '-';
						} else {
							$atraso_dias = $atraso;
							$juros = $atraso*0.16;
							$multa = ($dados->total_parcela*2)/100;
							$valor_atual = $valor+ $multa + $juros;
							$multa = number_format($multa, 2, "," , ".");
							$juros = number_format($juros, 2, "," , ".");
							$valor_atual = number_format($valor_atual, 2, "," , ".");
						}
					} else {
						$atraso_dias = '-';
						$juros = '-';
						$multa = '-';
						$valor_atual = '-';
					}
					$meses = [
						'janeiro',
						'fevereiro',
						'marco',
						'abril',
						'maio',
						'junho',
						'julho',
						'agosto',
						'setembro',
						'outubro',
						'novembro',
						'dezembro'
					];
					$mesDesconto = $meses[((int) explode('/', $data_vencimento)[0])-1];
					$dados->desconto_adesivo = $dados->$mesDesconto;
					$valor_titulo = ($dados->valor_parcela + $dados->valor_avulsas + $dados->valor_integral - $dados->desconto_adesivo);

					$serie = $dados->curso;
					$turma = $dados->turma;
					if($dados->curso == '') $serie = $this->session->userdata('serie');
					if($dados->turma == '') $turma = $this->session->userdata('turma');					
					$valor_ate_vencto = $valor_titulo - $dados->desconto_mensalidade;
					$datalimite = explode('-', $dados->data_vencto1);
					//$dialimite = $datalimite[2];
					
					/*$vencimento = explode('/', $dados->data_vencimento);
					$mes_venc = $vencimento[1];
					
					switch ($mes_venc) {
							case "01":    $mes = 'Janeiro';     break;
							case "02":    $mes = 'Fevereiro';   break;
							case "03":    $mes = 'Março';       break;
							case "04":    $mes = 'Abril';       break;
							case "05":    $mes = 'Maio';        break;
							case "06":    $mes = 'Junho';       break;
							case "07":    $mes = 'Julho';       break;
							case "08":    $mes = 'Agosto';      break;
							case "09":    $mes = 'Setembro';    break;
							case "10":    $mes = 'Outubro';     break;
							case "11":    $mes = 'Novembro';    break;
							case "12":    $mes = 'Dezembro';    break; 
					 }
					$venc = $mes." de ".$vencimento[2];*/
	 								
					
					?>
                     <tr>
						<td align='center'><?php echo $i ?></td>
						<td align='center'><?php echo $banco ?></td>
						<td align='center'><?php echo number_format($valor_titulo, 2, "," , "."); ?></td>
						<td align='center'><?php echo number_format($valor_ate_vencto, 2, "," , "."); ?></td>
						<td align="center"><?php echo $dados->data_vencimento; ?></td>
                        <td align='center'><?php echo $atraso_dias; ?></td>
                        <td align='center'><?php echo $juros; ?></td>
                        <td align='center'><?php echo $multa; ?></td>
                        <td align='center'><?php echo $valor_atual; ?></td>                                                                     
                        <td align='center'>
							<p class="d-flex actions txt-white">
                        <?php 
							$trava=0;
							if($dados->baixa == 0){ 
						
								if($atraso_dias > 30) $trava=1;
								if($trava == 0){ 
									echo "<a href='".$site."boletophp/".$pagina."?parcela=".$dados->num_parcela."&matricula=".$dados->matricula."&anoletivo=".$dados->anoletivo."&curso=".$serie."&turma=".$turma."&turno=".$turno."&banco=".$dados->banco."&id_parcela=".$idParcela."' target='_blank'><i class='fa-solid fa-print txt-green txt-small'></i></a>";
									// Span oculto para armazenar o código de barras
									echo "<span id='codigoBarras' style='display:none;'>" . $dados->codigo_barras . "</span>";
									
									// Botão para copiar a linha digitável
									echo "<button onclick='copiarLinhaDigitavel()' style='background:none; border:none; cursor:pointer;'>
											<i class='fa-solid fa-copy txt-green txt-small'></i>
										</button>";
									
								} else {
									if($atraso_dias > 30 && $atraso_dias != '-')
										echo "<span class='label label-rounded label-warning' style='font-size:9px;'>Mora acima de 30 dias. Procurar Secretaria.</span>";
									else
										echo "<a href='".$site."/boletophp/".$pagina."?parcela=".$dados->num_parcela."&matricula=".$dados->matricula."&anoletivo=".$dados->anoletivo."&curso=".$serie."&turma=".$turma."&turno=".$turno."&banco=".$dados->banco."&id_parcela=".$idParcela."' target='_blank'><span class='glyphicons glyphicons glyphicons-print'></span></a>";
								}
                          } else {
							  echo "<span class='glyphicons glyphicons-circle_ok'></span></p></td>"; 
                             }
									
						if($dados->baixa == 0){		
							if($atraso > 0){
								echo "<td align='center'><span class='tag txt-medium warning'>Parcela Vencida à $atraso dias</span></td>";
							} elseif($atraso < 0) {
								echo "<td align='center'><span class='tag txt-medium alert'>Em Aberto - À vencer em ".abs($atraso)." dias</span></td>";
							} else {
								echo "<td align='center'><span class='tag txt-medium warning'>Vence Hoje<br>".date('d/m/Y')."</span></td>"; 							
							}
						} else {
							echo "<td align='center'><span class='tag txt-medium success'>Pagamento Efetuado. Obrigado!</span></td>"; 
						}
						?>
                        
						</tr>
						<?php						
				} // fim foreach
				
				/*echo "<tr><td colspan='11'><h6>** NÃO NOS RESPONSABILIZAREMOS POR PAGAMENTOS EFETUADOS FORA DO VALOR ESTABELECIDO.</h6></td></tr>";	
				echo "<tr><td colspan='11'><h6>** NÃO RECEBEREMOS PAGAMENTOS NA SECRETARIA, PAGAMENTOS SOMENTE NO BANCO.</h6></td></tr>";					
				echo "<tr><td colspan='11'><h6>** APÓS 90 DIAS DO VENCIMENTO OS TÍTULOS VENCIDOS SERÃO INCLUÍDOS AUTOMATICAMENTE NO SPC/SERASA.</h6></td></tr>";					*/
		
				
				echo "</tbody></table>";
				?>
            </div>
          </div>
        </div>
        
        
      </div>
      <?php } ?>
                 
            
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
<!-- Toast Notification -->
<div id="toast">Código copiado</div>
<!-- Start Include: Core -->
<?php include('core.php'); ?>
<!-- End Include: Core --> 
<script>
    function copiarLinhaDigitavel() {
        // Obtém o texto do código de barras
        var linhaDigitavel = document.getElementById("codigoBarras").innerText;

        // Remove pontos e espaços
        linhaDigitavel = linhaDigitavel.replace(/\./g, '').replace(/\s/g, '');

        // Copia o texto para a área de transferência
        navigator.clipboard.writeText(linhaDigitavel).then(function() {
            // Exibe o toast de sucesso
            var toast = document.getElementById("toast");
            toast.className = "show";
            toast.style.visibility = "visible";
            toast.style.opacity = 1;
            setTimeout(function() {
                toast.className = toast.className.replace("show", "");
                toast.style.visibility = "hidden";
                toast.style.opacity = 0;
            }, 3000); // O toast desaparece após 3 segundos
        }).catch(function(err) {
            console.error('Erro ao copiar a linha digitável: ', err);
        });
    }
</script>

</body>
</html>
