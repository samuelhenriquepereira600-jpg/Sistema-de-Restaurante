<?php

class gec{
    public string $cg;
    public string $v;
    public string $sair;

public function __construct(string $cg, string $v, string $sair)
{
    $this->cg=$cg;
    $this->v=$v;
    $this->sair=$sair;
}
    public function executar(string $botaoApertado){
        if($botaoApertado == $this ->cg){
            header("Location: cadgerente.html");
            exit;
        }
        elseif ($botaoApertado == $this ->v) {
            header("Location: proprietario.html");
            exit;
        }
        elseif ($botaoApertado == $this ->sair) {
            header("Location: login.html");
            exit;
        }
    }   
    }
$cg = $_POST['cg'] ?? '';
$v = $_POST['v'] ?? '';
$sair = $_POST['sair'] ?? '';
$gec = new gec($cg, $v, $sair);
$gec ->executar($sair);
?>