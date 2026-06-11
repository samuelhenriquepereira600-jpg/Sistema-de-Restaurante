<?php

class Gerente{
    public string $gp;
    public string $coerm;
    public string $sair;

public function __construct(
    string $gp, 
    string $coerm,
    string $sair)
{
    $this->gp=$gp;
    $this->coerm=$coerm;
    $this->sair=$sair;
}
    public function acessarconta(string $botaoApertado){
        if($botaoApertado == $this ->gp){
            header("Location: gp.html");
            exit;
        }
        elseif ($botaoApertado == $this ->coerm) {
            header("Location: coerm.html");
            exit;
        }
        elseif ($botaoApertado == $this ->sair) {
            header("Location: login.html");
            exit;
        }
    }   
    }
$gp = $_POST['gp'] ?? '';
$coerm = $_POST['coerm'] ?? '';
$sair = $_POST['sair'] ?? '';

$g = new Gerente($gp, $coerm, $sair);
$g ->acessarConta($sair);
?>


