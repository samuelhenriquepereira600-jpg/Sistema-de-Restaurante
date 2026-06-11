<?php

class Mesa
{
    public string $numero;
    public string $garcom;
    public string $status;
    public float $consumoAtual;
    public string $abertura;
    public ?string $fechamento;
    public array $historico;

    public function __construct(string $numero, string $garcom, string $status, float $consumoAtual, string $abertura, ?string $fechamento, array $historico)
    {
        $this->numero = $numero;
        $this->garcom = $garcom;
        $this->status = $status;
        $this->consumoAtual = $consumoAtual;
        $this->abertura = $abertura;
        $this->fechamento = $fechamento;
        $this->historico = $historico;
    }

    public function totalPeriodo(?\DateTime $inicio, ?\DateTime $fim): float
    {
        $total = 0.0;

        foreach ($this->historico as $registro) {
            $registroData = new \DateTime($registro['data']);

            if ($inicio !== null && $registroData < $inicio) {
                continue;
            }

            if ($fim !== null && $registroData > $fim) {
                continue;
            }

            $total += $registro['total'];
        }

        return $total;
    }
}

class rMesas
{
    /** @var Mesa[] */
    private array $mesas = [];

    public function __construct()
    {
        $this->mesas[] = new Mesa('01', 'Taki Tachibana', 'Aberta', 268.50, '2026-06-10 18:10', null, [
            ['data' => '2026-06-10', 'total' => 120.50],
            ['data' => '2026-06-10', 'total' => 148.00],
        ]);

        $this->mesas[] = new Mesa('02', 'Jubileu', 'Fechada', 0.00, '2026-06-09 13:50', '2026-06-09 15:05', [
            ['data' => '2026-06-09', 'total' => 97.20],
            ['data' => '2026-06-09', 'total' => 42.80],
        ]);

        $this->mesas[] = new Mesa('03', 'Cristiano Ronaldo', 'Aberta', 315.00, '2026-06-10 19:20', null, [
            ['data' => '2026-06-10', 'total' => 125.00],
            ['data' => '2026-06-10', 'total' => 190.00],
        ]);

        $this->mesas[] = new Mesa('04', 'Lionel Messi', 'Fechada', 0.00, '2026-06-08 12:05', '2026-06-08 14:40', [
            ['data' => '2026-06-08', 'total' => 80.20],
            ['data' => '2026-06-08', 'total' => 56.30],
        ]);
    }

    public function getMesasAbertas(): array
    {
        $abertas = [];

        foreach ($this->mesas as $mesa) {
            if ($mesa->status === 'Aberta') {
                $abertas[] = $mesa;
            }
        }

        return $abertas;
    }

    public function getTodasMesas(): array
    {
        return $this->mesas;
    }

    public function validarData(string $valor): ?\DateTime
    {
        $valor = trim($valor);

        if ($valor === '') {
            return null;
        }

        $data = \DateTime::createFromFormat('Y-m-d', $valor);

        if ($data === false) {
            return null;
        }

        return $data;
    }
}

$relatorio = new rMesas();
$inicio = isset($_POST['data_inicio']) ? $relatorio->validarData($_POST['data_inicio']) : null;
$fim = isset($_POST['data_fim']) ? $relatorio->validarData($_POST['data_fim']) : null;
$acao = isset($_POST['acao']) ? $_POST['acao'] : '';
$modoImpressao = $acao === 'imprimir';
$gerar = $acao === 'gerar' || $modoImpressao;
$mesasAbertas = $relatorio->getMesasAbertas();
$mesas = $relatorio->getTodasMesas();

$totalGeral = 0.0;
$relatorioPorMesa = [];

if ($gerar) {
    foreach ($mesas as $mesa) {
        $total = $mesa->totalPeriodo($inicio, $fim);
        $relatorioPorMesa[] = [
            'mesa' => $mesa,
            'total' => $total,
        ];
        $totalGeral += $total;
    }
}

function formatarValor(float $valor): string
{
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

function formatarData(string $valor): string
{
    $data = \DateTime::createFromFormat('Y-m-d H:i:s', $valor);

    if ($data === false) {
        return $valor;
    }

    return $data->format('d/m/Y H:i');
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Relatório de Mesas - Ratatouille Restaurant</title>
  <link rel="stylesheet" href="stylermesas.css">
</head>
<body>
  <div class="container">
    <div class="pagina<?php echo $modoImpressao ? ' imprimir' : ''; ?>">
      <h1>Relatório de Mesas</h1>

      <div class="topo">
        <a class="voltar" href="rmesas.html">Voltar</a>
        <button onclick="window.print()" class="btn btn-imprimir">Imprimir Relatório</button>
      </div>

      <div class="painel-abertas">
        <h2>Mesas Abertas</h2>
        <table>
          <thead>
            <tr>
              <th>Mesa</th>
              <th>Garçom</th>
              <th>Consumo Atual</th>
              <th>Abertura</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($mesasAbertas as $mesaAberta): ?>
              <tr>
                <td><?php echo htmlspecialchars($mesaAberta->numero, ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($mesaAberta->garcom, ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo formatarValor($mesaAberta->consumoAtual); ?></td>
                <td><?php echo formatarData($mesaAberta->abertura); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if ($gerar): ?>
        <div class="resultado">
          <h2>Resultado do Relatório</h2>

          <p>Período selecionado:
            <?php
              echo $inicio !== null ? $inicio->format('d/m/Y') : 'não informado';
              echo ' até ';
              echo $fim !== null ? $fim->format('d/m/Y') : 'não informado';
            ?>
          </p>

          <table>
            <thead>
              <tr>
                <th>Mesa</th>
                <th>Garçom</th>
                <th>Status</th>
                <th>Total no Período</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($relatorioPorMesa as $registro): ?>
                <tr>
                  <td><?php echo htmlspecialchars($registro['mesa']->numero, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars($registro['mesa']->garcom, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars($registro['mesa']->status, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo formatarValor($registro['total']); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr>
                <td colspan="3"><strong>Total geral</strong></td>
                <td><strong><?php echo formatarValor($totalGeral); ?></strong></td>
              </tr>
            </tfoot>
          </table>

          <?php if ($modoImpressao): ?>
            <div class="impressao">
              <p>Ratatouille Restaurant - Relatório de Mesas</p>
              <p>Gerado em <?php echo (new \DateTime())->format('d/m/Y H:i'); ?></p>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

    </div>
  </div>
</body>
</html>
