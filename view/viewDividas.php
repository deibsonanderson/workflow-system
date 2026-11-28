<?php

class ViewDividas extends ViewBase {

    //construtor
    public function __construct() {
    }

    //destruidor
    public function __destruct() {
    }
    
    const CONTROLADOR = 'ControladorDividas';
    const TELA_LISTAR = 'telaListarDividas';

    public function telaCadastrarDividas($post) {
		echo $this->montarGrowlUI($post);
    	?>
		<script type="text/javascript" >
   			function validarCampo(elemento){
				if(validateDate($(elemento).val()) == false){
					msgSlide("17");
					$(elemento).val('<?php echo $dataIn; ?>');
				}
			}
		
		    if ($("#datetimepicker1").length) {
		        $('#datetimepicker1').datetimepicker({
		            format: 'L'
		        });
		    }
			if ($("#datetimepicker2").length) {
		        $('#datetimepicker2').datetimepicker({
		            format: 'L'
		        });
		    }
			$('.money').mask('000.000.000.000.000,00', {reverse: true});        
		</script>
		<div class="row">
			<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
				<div class="card">        
		        <form action="#" method="post" id="formCadastro" class="">
					<input type="hidden" name="retorno" id="retorno" value="<?php echo $this::DIV_CENTRAL; ?>"/>
					<input type="hidden" name="controlador" id="controlador" value="<?php echo $this::CONTROLADOR; ?>"/>
					<input type="hidden" name="funcao" id="funcao" value="incluirDividas"/>
					<input type="hidden" name="mensagem" id="mensagem" value="<?php echo $this::MENSAGEM_UM; ?>"/>
		            
					<div class="card-header d-flex">
			            <h4 class="card-header-title">Cadastrar Dívidas</h4>
			            <div class="toolbar ml-auto">
			            	<a href="#" onclick="fncButtonCadastro(this)" funcao="<?php echo $this::TELA_LISTAR; ?>" controlador="<?php echo $this::CONTROLADOR; ?>" retorno="<?php echo $this::DIV_CENTRAL; ?>" class="btn btn-light btn-sm buttonCadastro">Voltar</a>
							<a href="#" onclick="fncFormCadastro(this)" class="btn btn-primary btn-sm formCadastro">Cadastrar</a>			            	
			            </div>
		            </div>
		            <div class="card-body">
						<div class="form-group">
							<label for="descricao" class="col-form-label">Descrição *</label>
							<input id="descricao" name="descricao" type="text" value="" class="form-control mgs_alerta">
						</div>
						
						<div class="form-group">
							<label for="valor" class="col-form-label">Valor R$ *</label>
							<input id="valor" name="valor" type="text" value="" class="form-control money mgs_alerta" >
						</div>
						
						<div class="form-group">
						    <label for="dataInicial">Data Inicial *</label>
							<div class="input-group date" id="datetimepicker1" data-target-input="nearest">
			                    <input type="text" id="dataInicial" onblur="validarCampo(this)" onkeypress="return mascara(event, this, '##/##/####');" maxlength="10" name="dataInicial" value="" class="form-control datetimepicker-input mgs_alerta" data-target="#datetimepicker1">
			                    <div class="input-group-append" id="datepicker1" name="datepicker1" data-target="#datetimepicker1" data-toggle="datetimepicker">
			                  		<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
			                    </div>
			                </div>
		                </div>

						<div class="form-group">
						    <label for="dataFinal">Data Final *</label>
							<div class="input-group date" id="datetimepicker2" data-target-input="nearest">
			                    <input type="text" id="dataFinal" onblur="validarCampo(this)" onkeypress="return mascara(event, this, '##/##/####');" maxlength="10" name="dataFinal" value="" class="form-control datetimepicker-input mgs_alerta" data-target="#datetimepicker2">
			                    <div class="input-group-append" id="datepicker2" name="datepicker2" data-target="#datetimepicker2" data-toggle="datetimepicker">
			                  		<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
			                    </div>
			                </div>
		                </div>
				 	</div>
				</form>
				</div>
			</div>
		</div>
		<?php
    }

    public function telaListarDividas($objDividas) {
    	$campos = array (
    			$this->criarCampo ( 'Codigo', 'id', $this::CODIGO ),
    			$this->criarCampo ( 'Descricao', 'descricao', $this::TEXT ),
				$this->criarCampo ( 'Data Inicial', 'dataInicial', $this::DATE ),
				$this->criarCampo ( 'Data Final', 'dataFinal', $this::DATE ),
				$this->criarCampo ( 'Valor', 'valor', $this::MONEY ));
    	
    	$botoesListar = array($this->criarBotaoListarAcao($this::CONTROLADOR, 'telaAlterarDividas',$this::ALTERAR),
    			$this->criarBotaoListarAcao($this::CONTROLADOR, 'excluirDividas', $this::EXCLUIR),
    			$this->criarBotaoListarAcao($this::CONTROLADOR, 'telaVisualizarDividas', $this::VISUALIZAR));
    	
    	$tela = $this->criarTela (
    			$this::CONTROLADOR,
    			'incluirDividas',
    			$this::DIV_CENTRAL,
    			$this::MENSAGEM_UM,
    			$this->montarBtnNovo($this::CONTROLADOR, 'telaCadastrarDividas'),
    			$this->montarBotaoAcao($this::CADASTRAR),
    			'Dívidas',
    			$campos,
    			$botoesListar);
    	
    	return $this->criarTelaListar( $tela, $objDividas, ViewBase::VERDADEIRO, ViewBase::VERDADEIRO, 'XPTO' );
    }

    public function telaAlterarDividas($objDividas) {
		$divida = $objDividas[0];
    	?>
		<script type="text/javascript" >
   			function validarCampo(elemento){
				if(validateDate($(elemento).val()) == false){
					msgSlide("17");
					$(elemento).val('<?php echo $dataIn; ?>');
				}
			}
		
		    if ($("#datetimepicker1").length) {
		        $('#datetimepicker1').datetimepicker({
		            format: 'L'
		        });
		    }
			if ($("#datetimepicker2").length) {
		        $('#datetimepicker2').datetimepicker({
		            format: 'L'
		        });
		    }
			$('.money').mask('000.000.000.000.000,00', {reverse: true});       
		</script>		
		<div class="row">
			<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
				<div class="card">        
		        <form action="#" method="post" id="formCadastro" class="">
					<input type="hidden" name="retorno" id="retorno" value="<?php echo $this::DIV_CENTRAL; ?>"/>
					<input type="hidden" name="controlador" id="controlador" value="<?php echo $this::CONTROLADOR; ?>"/>
					<input type="hidden" name="funcao" id="funcao" value="alterarDividas"/>
					<input type="hidden" name="mensagem" id="mensagem" value="<?php echo $this::MENSAGEM_DOIS; ?>"/>
					<input type="hidden" name="id" id="id" value="<?php echo $divida->getId(); ?>"/>
		            
					<div class="card-header d-flex">
			            <h4 class="card-header-title">Alterar Dívida</h4>
			            <div class="toolbar ml-auto">
			            	<a href="#" onclick="fncButtonCadastro(this)" funcao="<?php echo $this::TELA_LISTAR; ?>" controlador="<?php echo $this::CONTROLADOR; ?>" retorno="<?php echo $this::DIV_CENTRAL; ?>" class="btn btn-light btn-sm buttonCadastro">Voltar</a>
							<a href="#" onclick="fncFormCadastro(this)" class="btn btn-primary btn-sm formCadastro">Alterar</a>			            	
			            </div>
		            </div>
		            <div class="card-body">
						<div class="form-group">
							<label for="descricao" class="col-form-label">Descrição *</label>
							<input id="descricao" name="descricao" type="text" value="<?php echo $divida->getDescricao(); ?>" class="form-control mgs_alerta">
						</div>
						
						<div class="form-group">
							<label for="valor" class="col-form-label">Valor R$ *</label>
							<input id="valor" name="valor" type="text" value="<?php echo $divida->getValor(); ?>" class="form-control money mgs_alerta" >
						</div>
						
						<div class="form-group">
						    <label for="dataInicial">Data Inicial *</label>
							<div class="input-group date" id="datetimepicker1" data-target-input="nearest">
			                    <input type="text" id="dataInicial" onblur="validarCampo(this)" onkeypress="return mascara(event, this, '##/##/####');" maxlength="10" name="dataInicial" value="<?php echo recuperaData($divida->getDataInicial()); ?>" class="form-control datetimepicker-input mgs_alerta" data-target="#datetimepicker1">
			                    <div class="input-group-append" id="datepicker1" name="datepicker1" data-target="#datetimepicker1" data-toggle="datetimepicker">
			                  		<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
			                    </div>
			                </div>
		                </div>

						<div class="form-group">
						    <label for="dataFinal">Data Final *</label>
							<div class="input-group date" id="datetimepicker2" data-target-input="nearest">
			                    <input type="text" id="dataFinal" onblur="validarCampo(this)" onkeypress="return mascara(event, this, '##/##/####');" maxlength="10" name="dataFinal" value="<?php echo recuperaData($divida->getDataFinal()); ?>" class="form-control datetimepicker-input mgs_alerta" data-target="#datetimepicker2">
			                    <div class="input-group-append" id="datepicker2" name="datepicker2" data-target="#datetimepicker2" data-toggle="datetimepicker">
			                  		<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
			                    </div>
			                </div>
		                </div>
				 	</div>
				</form>
				</div>
			</div>
		</div>
		<?php
    }

    public function telaVisualizarDividas($objDividas) {
		$divida = $objDividas[0];
    	?>
		<div class="row">
			<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
				<div class="card">        
		        <form action="#" method="post" id="formCadastro" class="">
					<div class="card-header d-flex">
			            <h4 class="card-header-title">Visualizar Dívida</h4>
			            <div class="toolbar ml-auto">
			            	<a href="#" onclick="fncButtonCadastro(this)" funcao="<?php echo $this::TELA_LISTAR; ?>" controlador="<?php echo $this::CONTROLADOR; ?>" retorno="<?php echo $this::DIV_CENTRAL; ?>" class="btn btn-light btn-sm buttonCadastro">Voltar</a>
			            </div>
		            </div>
		            <div class="card-body">
						<div class="form-group">
							<label for="descricao" class="col-form-label">Descrição *</label>
							<input disabled="disabled" id="descricao" name="descricao" type="text" value="<?php echo $divida->getDescricao(); ?>" class="form-control mgs_alerta">
						</div>
						
						<div class="form-group">
							<label for="valor" class="col-form-label">Valor R$ *</label>
							<input disabled="disabled" id="valor" name="valor" type="text" value="<?php echo moneyFormat($divida->getValor()); ?>" class="form-control money mgs_alerta" >
						</div>
						
						<div class="form-group">
						    <label for="dataInicial">Data Inicial *</label>
							<div class="input-group date" id="datetimepicker1" data-target-input="nearest">
			                    <input disabled="disabled" type="text" id="dataInicial" onblur="validarCampo(this)" onkeypress="return mascara(event, this, '##/##/####');" maxlength="10" name="dataInicial" value="<?php echo recuperaData($divida->getDataInicial()); ?>" class="form-control datetimepicker-input mgs_alerta" data-target="#datetimepicker1">
			                    <div class="input-group-append" id="datepicker1" name="datepicker1" data-target="#datetimepicker1" data-toggle="datetimepicker">
			                  		<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
			                    </div>
			                </div>
		                </div>

						<div class="form-group">
						    <label for="dataFinal">Data Final *</label>
							<div class="input-group date" id="datetimepicker2" data-target-input="nearest">
			                    <input disabled="disabled" type="text" id="dataFinal" onblur="validarCampo(this)" onkeypress="return mascara(event, this, '##/##/####');" maxlength="10" name="dataFinal" value="<?php echo recuperaData($divida->getDataFinal()); ?>" class="form-control datetimepicker-input mgs_alerta" data-target="#datetimepicker2">
			                    <div class="input-group-append" id="datepicker2" name="datepicker2" data-target="#datetimepicker2" data-toggle="datetimepicker">
			                  		<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
			                    </div>
			                </div>
		                </div>
				 	</div>
				</form>
				</div>
			</div>
		</div>
		<?php
    }

	public function telaDiagramaDividas($objDividas, $periodo){
		$mesAtual = date('m');
		$anoAtual = date('Y');

		if($objDividas == null) {
			$cabecalhoAno = '<th rowspan="2" class="gantt-th-divida text-center">Não ha dados encontrados...</th>';
		} else {
			$cabecalhoAno = '<th rowspan="2" class="gantt-th-divida">Dívida</th>';
			foreach ($periodo as $ano => $meses){ 
				$cabecalhoAno .= '<th colspan="'.count($meses).'" class="text-center gantt-th-ano">'.$ano.'</th>';
			}

			$cabecalhoMes = '';
			foreach ($periodo as $ano => $meses){
				foreach ($meses as $mes){
					$classeDestaque = $this->marcarDataAtual($mesAtual, $mes, $anoAtual, $ano);
					$cabecalhoMes .= '<th class="text-center gantt-th-mes gantt-col-header '.$classeDestaque.'" data-ano="'.$ano.'" data-mes="'.$mes.'" data-sigla="'.obterSiglaMes($mes).'" title="Clique para recalcular a partir de '.obterSiglaMes($mes).'/'.$ano.'">'.obterSiglaMes($mes).'</th>';
				}
			}
		}
	?>
		<div class="row">
			<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
				<div class="card">        
					<div class="card-header d-flex">
			            <h4 class="card-header-title">Diagramas das dividias Futuras</h4>
			            <?php
			            if ($perfil !== 'C') {
			            ?>            
			            <div class="toolbar ml-auto">
			            	<a href="#" onclick="fncButtonCadastro(this)" 
							funcao="telaListarDividas" 
							controlador="ControladorDividas" 
							retorno="div_central" 
							class="btn btn-primary btn-sm buttonCadastro">Listar Dividas</a>
			            </div>
			            <?php
			            }
			            ?>            
			        </div>		
					<div class="card-body">
						<div class="rowtable-responsive" >
							<div id="gantt" class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" >								
								<div class="gantt-container">
									<table class="table table-bordered table-sm gantt-table">
										<thead class="thead-light">
											<tr>												
												<?php echo $cabecalhoAno; ?>
											</tr>
											<tr>
												<?php echo $cabecalhoMes; ?>
											</tr>
										</thead>
										<tbody>
											<?php 
											$cores = ['#e6b8af', '#f4cccc', '#d9ead3', '#cfe2f3', '#fce5cd', '#fff2cc'];
											$corIndex = 0;
											$totalGeral = 0;
											$totalParcelaMes = 0;
											
											foreach ($objDividas as $divida){ 
												$dataIni = new DateTime($divida->getDataInicial());
												$dataFim = new DateTime($divida->getDataFinal());
												
												$inicioNormalizado = clone $dataIni;
												$inicioNormalizado->modify('first day of this month 00:00:00');
												
												$fimNormalizado = clone $dataFim;
												$fimNormalizado->modify('last day of this month 23:59:59');
												
												$corAtual = $cores[$corIndex % count($cores)];
												$corIndex++;
											
												$saldoDevedor = $this->saldoDevedorRestante($periodo, $divida->getValor(), $inicioNormalizado, $fimNormalizado);
												$totalGeral += $saldoDevedor;
												$totalParcelaMes += $this->totalParcelaMesAtual($periodo, $divida->getValor(), $inicioNormalizado, $fimNormalizado);
												echo $this->montarCorpoDiagramaDividas($periodo, $divida, $inicioNormalizado, $fimNormalizado, $corAtual, $saldoDevedor);
											} 
											?>
										</tbody>
									</table>								
								</div>	
							</div>							
						</div>
					</div>
					<div class="card-header d-flex">
			            <h4 class="card-header-title" id="gantt-header-totais">Total de Parcela no mês<span id="gantt-rotulo-mes"> (<?php echo obterSiglaMes((int)$mesAtual).'/'.$anoAtual; ?>)</span>: <span id="gantt-total-mes"><?php echo moneyFormat($totalParcelaMes); ?></span> / Saldo Devedor Geral R$ <span id="gantt-saldo-geral"><?php echo moneyFormat($totalGeral); ?></span></h4>
			        </div>
				</div>
			</div>
		</div>	
		<script type="text/javascript">
		$(document).ready(function() {
			function formatarMoeda(valor) {
				var num = parseFloat(valor);
				if (isNaN(num)) num = 0;
				var partes = num.toFixed(2).split('.');
				partes[0] = partes[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
				return partes.join(',');
			}

			function recalcularTotaisGantt(ano, mes, sigla) {
				if (!ano || !mes) return;

				var refAno = parseInt(ano);
				var refMes = parseInt(mes);
				var refVal = (refAno * 12) + refMes;
				var totalMes = 0;
				var totalGeral = 0;

				// Atualiza destaque visual da coluna selecionada
				$('#gantt .gantt-col-header, #gantt .gantt-col-cell').removeClass('gantt-col-selecionada');
				$('#gantt .gantt-col-header[data-ano="' + refAno + '"][data-mes="' + refMes + '"], #gantt .gantt-col-cell[data-ano="' + refAno + '"][data-mes="' + refMes + '"]').addClass('gantt-col-selecionada');

				// Total de parcelas do mês selecionado
				$('#gantt .gantt-col-cell[data-ano="' + refAno + '"][data-mes="' + refMes + '"]').each(function() {
					var valor = parseFloat($(this).attr('data-valor')) || 0;
					totalMes += valor;
				});

				// Saldo Devedor Geral a partir do mês selecionado em diante
				$('#gantt .gantt-col-cell').each(function() {
					var cAno = parseInt($(this).attr('data-ano'));
					var cMes = parseInt($(this).attr('data-mes'));
					if ((cAno * 12 + cMes) >= refVal) {
						var valor = parseFloat($(this).attr('data-valor')) || 0;
						totalGeral += valor;
					}
				});

				// Atualiza o Saldo Devedor individual de cada dívida (na linha) e a Parcela no mês selecionado
				$('#gantt tbody tr').each(function() {
					var $tr = $(this);

					// Atualiza a parcela da dívida correspondente ao mês selecionado
					var $cellSel = $tr.find('.gantt-col-cell[data-ano="' + refAno + '"][data-mes="' + refMes + '"]');
					var numParcela = $cellSel.attr('data-parcela') || '-';
					$tr.find('.gantt-parcela-atual').text(numParcela);

					// Saldo Devedor a partir do mês selecionado em diante
					var rowTotal = 0;
					$tr.find('.gantt-col-cell').each(function() {
						var cAno = parseInt($(this).attr('data-ano'));
						var cMes = parseInt($(this).attr('data-mes'));
						if ((cAno * 12 + cMes) >= refVal) {
							var valor = parseFloat($(this).attr('data-valor')) || 0;
							rowTotal += valor;
						}
					});
					$tr.find('.gantt-saldo-devedor-divida').text(formatarMoeda(rowTotal));
				});

				// Atualiza os títulos no cabeçalho
				var rotulo = sigla ? (sigla + '/' + refAno) : (String(refMes).padStart(2, '0') + '/' + refAno);
				$('#gantt-rotulo-mes').text(' (' + rotulo + ')');
				$('#gantt-total-mes').text(formatarMoeda(totalMes));
				$('#gantt-saldo-geral').text(formatarMoeda(totalGeral));
			}

			// Delegação de evento de clique para os cabeçalhos e células do gantt
			$('#gantt').off('click', '.gantt-col-header, .gantt-col-cell').on('click', '.gantt-col-header, .gantt-col-cell', function(e) {
				var $el = $(this);
				var ano = $el.attr('data-ano');
				var mes = $el.attr('data-mes');
				var sigla = $el.attr('data-sigla') || $('#gantt .gantt-col-header[data-ano="' + ano + '"][data-mes="' + mes + '"]').attr('data-sigla');

				if (ano && mes) {
					recalcularTotaisGantt(ano, mes, sigla);
				}
			});
		});
		</script>
	<?php 			
	}

	private function montarCorpoDiagramaDividas($periodo, $divida, $inicioNormalizado, $fimNormalizado, $corAtual, $saldoDevedor){
		$parcela = 1;
		$anoAtual = (int)date('Y');
		$mesAtual = (int)date('m');

		$totalParcelas = $this->totalParcelas($periodo, $inicioNormalizado, $fimNormalizado);
		$parcelaAtual = '-';
		$cellsHtml = '';

		foreach ($periodo as $ano => $meses) { 
			foreach ($meses as $mes) {
				$isAtivo = $this->checarMesAnoAtivo($ano, $mes, $inicioNormalizado, $fimNormalizado);
				$classeDestaque = $this->marcarDataAtual($mesAtual, $mes, $anoAtual, $ano);
				
				if ($isAtivo) { 
					if ((int)$ano == $anoAtual && (int)$mes == $mesAtual) {
						$parcelaAtual = $parcela;
					}

					$opacidade = ($ano < $anoAtual || ($ano == $anoAtual && $mes < $mesAtual)) ? 'opacity:50%;' : '';

					$cellsHtml .= '<td class="text-center gantt-td-parcela gantt-col-cell '.$classeDestaque.'" data-ano="'.$ano.'" data-mes="'.$mes.'" data-valor="'.$divida->getValor().'" data-parcela="'.$parcela.'">
								<div class="gantt-div-parcela" style="background-color: '.$corAtual.';'.$opacidade.'" title="'.$divida->getDescricao().' - Parcela '.$parcela.'/'.$totalParcelas.'">
									'.moneyFormat($divida->getValor()).'
								</div>
							  </td>';
					$parcela++;

				} else { 
					$cellsHtml .= '<td class="gantt-td-vazio gantt-col-cell '.$classeDestaque.'" data-ano="'.$ano.'" data-mes="'.$mes.'" data-valor="0" data-parcela="-"></td>';
				}
			} 
		}

		$html = '<tr><td class="gantt-td-nome"><b>'.$divida->getDescricao().'</b>
		<br/>Parcela: <b><span class="gantt-parcela-atual">'.$parcelaAtual.'</span>/<span class="gantt-parcela-total">'.$totalParcelas.'</span></b>
		<br/>Saldo Devedor R$ <b class="gantt-saldo-devedor-divida">'.moneyFormat($saldoDevedor).'</b>
		</td>';
		
		$html .= $cellsHtml;
		$html .= '</tr>';
		return $html;	
	}

	private function marcarDataAtual($atual, $momento, $anoAtual = null, $ano = null){
		if ($anoAtual !== null && $ano !== null) {
			return ((int)$atual == (int)$momento && (int)$anoAtual == (int)$ano) ? 'gantt-col-selecionada' : '';
		}
		return ((int)$atual == (int)$momento) ? 'gantt-col-selecionada' : '';
	}

	private function saldoDevedorRestante($periodo, $valor, $inicioNormalizado = null, $fimNormalizado = null){
		$anoAtual = (int)date('Y');
		$mesAtual = (int)date('m');

		$total = 0;
		foreach ($periodo as $ano => $meses) { 
			foreach ($meses as $mes) {
				$validaData = ($ano > $anoAtual || ($ano == $anoAtual && (int)$mes >= $mesAtual));
				$isAtivo = ($inicioNormalizado && $fimNormalizado) 
					? $this->checarMesAnoAtivo($ano, $mes, $inicioNormalizado, $fimNormalizado) 
					: true;

				if ($validaData && $isAtivo) {
					$total += $valor;
				}
			}
		}
		return $total;
	}

	private function totalParcelaMesAtual($periodo, $valor, $inicioNormalizado, $fimNormalizado){
		$anoAtual = date('Y');
		$mesAtual = date('m');

		$total = 0;
		foreach ($periodo as $ano => $meses) { 
			foreach ($meses as $mes) {
				$isAtivo = $this->checarMesAnoAtivo($ano, $mes, $inicioNormalizado, $fimNormalizado);
				if($mes == $mesAtual && $ano == $anoAtual && $isAtivo){
					$total += $valor;
				}
			}
		}
		return $total;
	}

	private function checarMesAnoAtivo($ano, $mes, $inicioNormalizado, $fimNormalizado){
		$dataAtual = new DateTime("$ano-$mes-01 00:00:00");
		$isAtivo = false;
		if ($dataAtual >= $inicioNormalizado && $dataAtual <= $fimNormalizado) {
			$isAtivo = true;
		}
		return $isAtivo;
	}

	private function totalParcelas($periodo, $inicioNormalizado, $fimNormalizado ){
		$total = 0;
		foreach ($periodo as $ano => $meses) { 
			foreach ($meses as $mes) {
				if($this->checarMesAnoAtivo($ano, $mes, $inicioNormalizado, $fimNormalizado)){
					$total++;
				}
			}
		}
		return $total;
	}	

}
?>
