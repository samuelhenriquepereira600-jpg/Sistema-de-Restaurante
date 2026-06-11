<?php

class Garcom{
    public string $abrirconta;
    public string $verprodutos;
    public string $sair;
    
public function __construct(string $abrirconta, string $verprodutos, string $sair)
{
    $this->abrirconta=$abrirconta;
    $this->verprodutos=$verprodutos;
    $this->sair=$sair;
}
    public function acessarconta(string $botaoApertado){
        if($botaoApertado == $this ->abrirconta){
            header("Location: abrirconta.html");
            exit;
        }
        elseif ($botaoApertado == $this ->verprodutos) {
            header("Location: verprodutos.php");
            exit;
        }
        elseif ($botaoApertado == $this ->sair) {
            header("Location: login.html");
            exit;
        }
    }   
    }
$abrirconta = $_POST['abrirconta'] ?? '';
$verprodutos = $_POST['verprodutos'] ?? '';
$sair = $_POST['sair'] ?? '';
$g = new Garcom($abrirconta, $verprodutos, $sair);
$g ->acessarConta($sair);
?>


