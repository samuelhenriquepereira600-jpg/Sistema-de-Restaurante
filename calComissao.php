<?php

class calComissao {
    private array $garcons = [];
    private float $percentualComissao = 0.10;
    private float $salarioFixo = 2000.00;

    public function __construct() {
        $this->inicializarGarcons();
    }

    private function inicializarGarcons() {
        $this->garcons = [
            ['id' => 1, 'nome' => 'Taki Tachibana', 'salarioFixo' => $this->salarioFixo, 'contas' => [150.00, 200.50, 175.75, 225.00, 189.99], 'dataInicio' => '2026-06-01', 'dataFim' => '2026-06-30'],
            ['id' => 2, 'nome' => 'Jubileu', 'salarioFixo' => $this->salarioFixo, 'contas' => [180.00, 210.00, 195.50, 240.00, 210.75], 'dataInicio' => '2026-06-01', 'dataFim' => '2026-06-30'],
            ['id' => 3, 'nome' => 'Cristiano Ronaldo', 'salarioFixo' => $this->salarioFixo, 'contas' => [165.00, 190.00, 205.25, 215.50, 195.00], 'dataInicio' => '2026-06-01', 'dataFim' => '2026-06-30'],
            ['id' => 4, 'nome' => 'Lionel Messi', 'salarioFixo' => $this->salarioFixo, 'contas' => [200.00, 220.00, 185.75, 230.00, 240.50], 'dataInicio' => '2026-06-01', 'dataFim' => '2026-06-30']
        ];
    }

    public function obterTodosGarcons() { return $this->garcons; }

    public function obterGarcomPorId($id) {
        foreach ($this->garcons as $garcom) {
            if ($garcom['id'] == $id) return $garcom;
        }
        return null;
    }

    public function obterGarcomPorNome($nome) {
        $resultados = [];
        foreach ($this->garcons as $garcom) {
            if (stripos($garcom['nome'], $nome) !== false) $resultados[] = $garcom;
        }
        return $resultados;
    }

    public function calcularTotalContas($garcom) {
        $total = 0;
        if (isset($garcom['contas']) && is_array($garcom['contas'])) $total = array_sum($garcom['contas']);
        return $total;
    }

    public function calcularComissao($garcom) {
        return $this->calcularTotalContas($garcom) * $this->percentualComissao;
    }

    public function calcularRemumeracao($garcom) {
        return $garcom['salarioFixo'] + $this->calcularComissao($garcom);
    }

    public function gerarRelatorioComissoes($garconsSelecionados) {
        $relatorio = [];
        $totalComissoes = 0;
        $totalVendas = 0;

        foreach ($garconsSelecionados as $garcom) {
            $totalContas = $this->calcularTotalContas($garcom);
            $comissao = $this->calcularComissao($garcom);
            $remuneracao = $this->calcularRemumeracao($garcom);

            $relatorio[] = [
                'nome' => $garcom['nome'],
                'dataInicio' => $garcom['dataInicio'],
                'dataFim' => $garcom['dataFim'],
                'totalVendas' => $totalContas,
                'comissao' => $comissao,
                'remuneracao' => $remuneracao
            ];

            $totalComissoes += $comissao;
            $totalVendas += $totalContas;
        }

        return [
            'detalhes' => $relatorio,
            'totalComissoes' => $totalComissoes,
            'totalVendas' => $totalVendas,
            'dataRelatorio' => date('d/m/Y H:i:s')
        ];
    }

    public function salvarHistorico($relatorio) {
        $arquivo = 'historico_comissoes_' . date('Y-m-d_H-i-s') . '.txt';
        
        $conteudo = "RELATÓRIO DE COMISSÕES\n";
        $conteudo .= "Data do Relatório: " . $relatorio['dataRelatorio'] . "\n";
        $conteudo .= "===============================================\n\n";
        
        foreach ($relatorio['detalhes'] as $garcom) {
            $conteudo .= "Garçom: " . $garcom['nome'] . "\n";
            $conteudo .= "Período: " . $garcom['dataInicio'] . " até " . $garcom['dataFim'] . "\n";
            $conteudo .= "Total de Vendas: R$ " . number_format($garcom['totalVendas'], 2, ',', '.') . "\n";
            $conteudo .= "Comissão (10%): R$ " . number_format($garcom['comissao'], 2, ',', '.') . "\n";
            $conteudo .= "Remuneração Total: R$ " . number_format($garcom['remuneracao'], 2, ',', '.') . "\n";
            $conteudo .= "-----------------------------------------------\n\n";
        }
        
        $conteudo .= "RESUMO TOTAL\n";
        $conteudo .= "Total de Vendas (Todos): R$ " . number_format($relatorio['totalVendas'], 2, ',', '.') . "\n";
        $conteudo .= "Total de Comissões: R$ " . number_format($relatorio['totalComissoes'], 2, ',', '.') . "\n";
        
        return ['arquivo' => $arquivo, 'conteudo' => $conteudo];
    }

    public function formatarMoeda($valor) { return 'R$ ' . number_format($valor, 2, ',', '.'); }
    public function formatarData($data) { $p = explode('-', $data); return $p[2] . '/' . $p[1] . '/' . $p[0]; }
    public function mesParaTexto($mes) {
        $meses = ['01' => 'Janeiro', '02' => 'Fevereiro', '03' => 'Março', '04' => 'Abril', '05' => 'Maio', '06' => 'Junho',
                  '07' => 'Julho', '08' => 'Agosto', '09' => 'Setembro', '10' => 'Outubro', '11' => 'Novembro', '12' => 'Dezembro'];
        $p = explode('-', $mes);
        return $meses[$p[1]] . ' de ' . $p[0];
    }
}

$calcomissao = new calComissao();
$acao = $_POST['acao'] ?? '';
$relatorio = null;
$mes = $_POST['mes'] ?? '2026-06';
$tipo_busca = $_POST['tipo_busca'] ?? 'todos';
$historico = null;
$mensagem = '';

if ($acao === 'calcular' || $acao === 'salvar') {
    $garconsSelecionados = [];
    if ($tipo_busca === 'todos') {
        $garconsSelecionados = $calcomissao->obterTodosGarcons();
    } elseif ($tipo_busca === 'id') {
        $id = $_POST['id_garcom'] ?? '';
        $garcom = $calcomissao->obterGarcomPorId($id);
        if ($garcom) $garconsSelecionados[] = $garcom;
    } elseif ($tipo_busca === 'nome') {
        $nome = $_POST['nome_garcom'] ?? '';
        $garconsSelecionados = $calcomissao->obterGarcomPorNome($nome);
    }

    if (count($garconsSelecionados) > 0) {
        $relatorio = $calcomissao->gerarRelatorioComissoes($garconsSelecionados);
        $mensagem = 'Relatório gerado com sucesso!';
        
        if ($acao === 'salvar') {
            $historico = $calcomissao->salvarHistorico($relatorio);
            $mensagem = 'Histórico salvo com sucesso como: ' . $historico['arquivo'];
        }
    } else {
        $mensagem = 'Nenhum garçom encontrado para os critérios selecionados.';
    }
} elseif ($acao === 'imprimir') {
    $garconsSelecionados = [];
    if ($tipo_busca === 'todos') {
        $garconsSelecionados = $calcomissao->obterTodosGarcons();
    } elseif ($tipo_busca === 'id') {
        $id = $_POST['id_garcom'] ?? '';
        $garcom = $calcomissao->obterGarcomPorId($id);
        if ($garcom) $garconsSelecionados[] = $garcom;
    } elseif ($tipo_busca === 'nome') {
        $nome = $_POST['nome_garcom'] ?? '';
        $garconsSelecionados = $calcomissao->obterGarcomPorNome($nome);
    }

    if (count($garconsSelecionados) > 0) {
        $relatorio = $calcomissao->gerarRelatorioComissoes($garconsSelecionados);
        $periodo = $calcomissao->mesParaTexto($mes);
        
        echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><title>Relatório de Comissões</title><style>body{font-family:"Trebuchet MS",Arial,sans-serif;margin:20px;background-color:#f5f5f5}.cabecalho{text-align:center;margin-bottom:20px;border-bottom:3px solid #333;padding-bottom:15px}.cabecalho h1{margin:0;color:#333;font-size:24px}.cabecalho p{margin:5px 0;color:#666}table{width:100%;border-collapse:collapse;margin:20px 0;background-color:white;box-shadow:0 2px 4px rgba(0,0,0,0.1)}th{background-color:#34495e;color:white;padding:12px;text-align:left;font-weight:bold;border:1px solid #2c3e50}td{border:1px solid #ddd;padding:10px;color:#333}tr:nth-child(even){background-color:#f9f9f9}tr:hover{background-color:#f0f0f0}.resumo-totais{margin-top:20px;text-align:right;border-top:2px solid #333;padding-top:15px}.resumo-totais p{margin:8px 0;font-size:14px;color:#333}.item-total{font-weight:bold;font-size:16px;color:#27ae60}@media print{body{margin:0}table{box-shadow:none}}</style></head><body><div class="cabecalho"><h1>RELATÓRIO DE COMISSÕES DOS GARÇONS</h1><p><strong>Período:</strong> '.$periodo.'</p><p><strong>Data do Relatório:</strong> '.$relatorio['dataRelatorio'].'</p></div><table><thead><tr><th>Nome Completo</th><th>Data Início</th><th>Data Fim</th><th>Total Vendido</th><th>Comissão (10%)</th><th>Remuneração Total</th></tr></thead><tbody>';
        
        foreach ($relatorio['detalhes'] as $garcom) {
            echo '<tr><td>'.htmlspecialchars($garcom['nome']).'</td><td>'.$calcomissao->formatarData($garcom['dataInicio']).'</td><td>'.$calcomissao->formatarData($garcom['dataFim']).'</td><td>'.$calcomissao->formatarMoeda($garcom['totalVendas']).'</td><td>'.$calcomissao->formatarMoeda($garcom['comissao']).'</td><td>'.$calcomissao->formatarMoeda($garcom['remuneracao']).'</td></tr>';
        }
        
        echo '</tbody></table><div class="resumo-totais"><p>Total de Vendas: <span class="item-total">'.$calcomissao->formatarMoeda($relatorio['totalVendas']).'</span></p><p>Total de Comissões: <span class="item-total">'.$calcomissao->formatarMoeda($relatorio['totalComissoes']).'</span></p></div><script>window.print();</script></body></html>';
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cálculo de Comissões - Ratatouille Restaurant</title>
    <link rel="stylesheet" href="calcomissao.css">
</head>
<body>
    <div class="container">
        <div class="pagina-principal">
            <h1>Cálculo de Comissões dos Garçons</h1>

            <div class="formulario-container">
                <form method="POST" action="">
                    
                    <div class="secao-selecao">
                        <div class="campo-grupo">
                            <label for="mes">Mês Base:</label>
                            <input type="month" id="mes" name="mes" value="<?php echo htmlspecialchars($mes); ?>" required>
                        </div>

                        <div class="campo-grupo">
                            <label for="tipo_busca">Selecionar:</label>
                            <div class="radio-grupo">
                                <input type="radio" id="todos" name="tipo_busca" value="todos" <?php echo $tipo_busca === 'todos' ? 'checked' : ''; ?>>
                                <label for="todos" class="label-radio">Todos os Garçons</label>
                                
                                <input type="radio" id="por_id" name="tipo_busca" value="id" <?php echo $tipo_busca === 'id' ? 'checked' : ''; ?>>
                                <label for="por_id" class="label-radio">Por ID</label>
                                
                                <input type="radio" id="por_nome" name="tipo_busca" value="nome" <?php echo $tipo_busca === 'nome' ? 'checked' : ''; ?>>
                                <label for="por_nome" class="label-radio">Por Nome</label>
                            </div>
                        </div>
                    </div>

                    <div id="campo-id" class="campo-grupo">
                        <label for="id_garcom">ID do Garçom:</label>
                        <select id="id_garcom" name="id_garcom">
                            <option value="">Selecione um ID</option>
                            <option value="1" <?php echo ($_POST['id_garcom'] ?? '') === '1' ? 'selected' : ''; ?>>1 - Taki Tachibana</option>
                            <option value="2" <?php echo ($_POST['id_garcom'] ?? '') === '2' ? 'selected' : ''; ?>>2 - Jubileu</option>
                            <option value="3" <?php echo ($_POST['id_garcom'] ?? '') === '3' ? 'selected' : ''; ?>>3 - Cristiano Ronaldo</option>
                            <option value="4" <?php echo ($_POST['id_garcom'] ?? '') === '4' ? 'selected' : ''; ?>>4 - Lionel Messi</option>
                        </select>
                    </div>

                    <div id="campo-nome" class="campo-grupo">
                        <label for="nome_garcom">Nome do Garçom:</label>
                        <input type="text" id="nome_garcom" name="nome_garcom" placeholder="Digite o nome do garçom" value="<?php echo htmlspecialchars($_POST['nome_garcom'] ?? ''); ?>">
                    </div>

                    <div class="botoes-acao">
                        <button type="submit" name="acao" value="calcular" class="btn btn-calcular">
                            Gerar Comissões
                        </button>
                        <button type="submit" name="acao" value="salvar" class="btn btn-salvar">
                            Salvar Histórico
                        </button>
                        <button type="submit" name="acao" value="imprimir" class="btn btn-imprimir">
                            Imprimir Relatório
                        </button>
                    </div>

                </form>
            </div>

            <?php if ($mensagem): ?>
            <div class="mensagem-info">
                <p><?php echo htmlspecialchars($mensagem); ?></p>
            </div>
            <?php endif; ?>

            <?php if ($relatorio): ?>
            <div class="relatorio-container">
                <h2>Relatório de Comissões</h2>
                
                <div class="resumo-info">
                    <p><strong>Período:</strong> <span><?php echo htmlspecialchars($calcomissao->mesParaTexto($mes)); ?></span></p>
                    <p><strong>Data do Relatório:</strong> <span><?php echo htmlspecialchars($relatorio['dataRelatorio']); ?></span></p>
                </div>

                <div class="tabela-responsiva">
                    <table class="tabela-comissoes">
                        <thead>
                            <tr>
                                <th>Nome Completo</th>
                                <th>Data Início</th>
                                <th>Data Fim</th>
                                <th>Total Vendido</th>
                                <th>Comissão (10%)</th>
                                <th>Remuneração Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($relatorio['detalhes'] as $garcom): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($garcom['nome']); ?></td>
                                <td><?php echo htmlspecialchars($calcomissao->formatarData($garcom['dataInicio'])); ?></td>
                                <td><?php echo htmlspecialchars($calcomissao->formatarData($garcom['dataFim'])); ?></td>
                                <td><?php echo htmlspecialchars($calcomissao->formatarMoeda($garcom['totalVendas'])); ?></td>
                                <td><?php echo htmlspecialchars($calcomissao->formatarMoeda($garcom['comissao'])); ?></td>
                                <td><?php echo htmlspecialchars($calcomissao->formatarMoeda($garcom['remuneracao'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="resumo-totais">
                    <div class="item-total">
                        <label>Total de Vendas:</label>
                        <span class="valor"><?php echo htmlspecialchars($calcomissao->formatarMoeda($relatorio['totalVendas'])); ?></span>
                    </div>
                    <div class="item-total">
                        <label>Total de Comissões:</label>
                        <span class="valor"><?php echo htmlspecialchars($calcomissao->formatarMoeda($relatorio['totalComissoes'])); ?></span>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="botoes-navegacao">
                <a href="proprietario.html" class="btn btn-voltar" style="text-decoration: none; display: inline-block;">
                    Voltar
                </a>
            </div>
        </div>
    </div>
</body>
</html>
