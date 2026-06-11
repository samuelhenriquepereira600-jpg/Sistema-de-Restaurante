<?php

class cadGP{
    public string $cadG;
    public string $cadP;
    public string $sair;
    
public function __construct(string $cadG, string $cadP, string $sair)
{
    $this->cadG=$cadG;
    $this->cadP=$cadP;
    $this->sair=$sair;
}
    public function acessarconta(string $botaoApertado){
        if($botaoApertado == $this ->cadG){
            header("Location: cdgarcom.html");
            exit;
        }
        elseif ($botaoApertado == $this ->cadP) {
            header("Location: cadprodutos.html");
            exit;
        }
        elseif ($botaoApertado == $this ->sair) {
            header("Location: gp.html");
            exit;
        }
    }   
    }
$cadG = $_POST['cadG'] ?? '';
$cadP = $_POST['cadP'] ?? '';
$sair = $_POST['sair'] ?? '';
$cdgp = new cadGP($cadG, $cadP, $sair);
$cdgp ->acessarConta($sair);
?>


cadGp