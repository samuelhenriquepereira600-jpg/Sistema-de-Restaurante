<?php

class acContas{
    public string $mga;
    public string $mge;
    public string $sair;
    
public function __construct(string $mga, string $mge, string $sair)
{
    $this->mga=$mga;
    $this->mge=$mge;
    $this->sair=$sair;
}
    public function acessarconta(string $botaoApertado){
        if($botaoApertado == $this ->mga){
            header("Location: garcom.html");
            exit;
        }
        elseif ($botaoApertado == $this ->mge) {
            header("Location: gerente.html");
            exit;
        }
        elseif ($botaoApertado == $this ->sair) {
            header("Location: proprietario.html");
            exit;
        }
    }   
    }
$mga = $_POST['mga'] ?? '';
$mge = $_POST['mge'] ?? '';
$sair = $_POST['sair'] ?? '';
$ac = new acContas($mga, $mge, $sair);
$ac ->acessarConta($sair);
?>


