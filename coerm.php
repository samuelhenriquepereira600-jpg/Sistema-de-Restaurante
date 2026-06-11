<?php

class coerm{
    public string $ccom;
    public string $rm;
    public string $sair;
    
public function __construct(string $ccom, string $rm, string $sair)
{
    $this->ccom=$ccom;
    $this->rm=$rm;
    $this->sair=$sair;
}
    public function acessarconta(string $botaoApertado){
        if($botaoApertado == $this ->ccom){
            header("Location: calcomissao.html");
            exit;
        }
        elseif ($botaoApertado == $this ->rm) {
            header("Location: rmesas.html");
            exit;
        }
        elseif ($botaoApertado == $this ->sair) {
            header("Location: gerente.html");
            exit;
        }
    }   
    }
$ccom = $_POST['ccom'] ?? '';
$rm = $_POST['rm'] ?? '';
$sair = $_POST['sair'] ?? '';
$crm = new coerm($ccom, $rm, $sair);
$crm ->acessarConta($sair);
?>


