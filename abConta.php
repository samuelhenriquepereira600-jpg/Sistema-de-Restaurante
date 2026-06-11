<?php
class abConta{
    public array $contas = [
        ["1"],
        ["2"],
        ["3"]
        ];

    public string $nmgarcom;
    public string $data;
    public string $hora;
    public string $nmesa; 
    public string $pedido;

    public function __construct(
        string $nmgarcom, 
        string $data, 
        string $hora, 
        string $nmesa,  
        string $pedido)
    {
        $this->nmgarcom = $nmgarcom;
        $this->data = $data;
        $this->hora = $hora;
        $this->nmesa  = $nmesa; 
        $this->pedido = $pedido;
    }

    public function abrirconta(){
        $contas = $this;
        header("Location: contaaberta.html");
    }
}
$nmgarcom = $_POST['nmgarcom'] ?? '';
$data = $_POST['data'] ?? '';
$hora = $_POST['hora'] ?? '';
$nmesa  = $_POST['nmesa'] ?? '';
$pedido = $_POST['pedido'] ?? '';

$ab = new abConta($nmgarcom, $data, $hora, $nmesa, $pedido);
$ab ->abrirconta();
?>