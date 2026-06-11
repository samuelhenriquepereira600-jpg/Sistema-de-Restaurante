<?php
class CadProdutos{ 
    public array $produtos = [
        ["macarronada"],
        ];

    public string $nomeproduto;
    public string $tamanho;
    public string $opporcao;
    public string $valor;
    public string $categoria;

    public function __construct(
        string $nomeproduto, 
        string $tamanho, 
        string $opporcao, 
        string $valor, 
        string $categoria)
    {
        $this->nomeproduto = $nomeproduto;
        $this->tamanho = $tamanho;
        $this->opporcao = $opporcao;
        $this->valor = $valor;
        $this->categoria = $categoria;
    }

    public function cadastrarprodutos(){
        $produtos = $this;
        header("Location: produtoscd.html");
    }
}
$nomeproduto = $_POST['nomeproduto'] ?? '';
$tamanho = $_POST['tamanho'] ?? '';
$opporcao = $_POST['opporcao'] ?? '';
$valor = $_POST['valor'] ?? '';
$categoria = $_POST['categoria'] ?? '';

$cp = new CadProdutos($nomeproduto, $tamanho, $opporcao, $valor,$categoria);
$cp ->cadastrarprodutos();
?>