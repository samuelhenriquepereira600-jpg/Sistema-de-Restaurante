<?php

class gp{
    public string $cadGp;
    public string $verProdutos;
    public string $sair;
    
public function __construct(string $cadGp, string $verProdutos, string $sair)
{
    $this->cadGp=$cadGp;
    $this->verProdutos=$verProdutos;
    $this->sair=$sair;
}
    public function acessarconta(string $botaoApertado){
        if($botaoApertado == $this ->cadGp){
            header("Location: cadGP.html");
            exit;
        }
        elseif ($botaoApertado == $this ->verProdutos) {
            header("Location: verprodutos.php");
            exit;
        }
        elseif ($botaoApertado == $this ->sair) {
            header("Location: gerente.html");
            exit;
        }
    }   
    }
$cadGp = $_POST['cadGp'] ?? '';
$verProdutos = $_POST['verProdutos'] ?? '';
$sair = $_POST['sair'] ?? '';
$crm = new gp($cadGp, $verProdutos, $sair);
$crm ->acessarConta($sair);
?>


cadGp