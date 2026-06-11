<?php

class Proprietario{
    public string $cadGerente;
    public string $aContas;
    public string $sair;

public function __construct(string $cadGerente, string $aContas, string $sair)
{
    $this->cadGerente=$cadGerente;
    $this->aContas=$aContas;
    $this->sair=$sair;
}
    public function acessarconta(string $botaoApertado){
        if($botaoApertado == $this ->cadGerente){
            header("Location: cadgerente.html");
            exit;
        }
        elseif ($botaoApertado == $this ->aContas) {
            header("Location: acContas.html");
            exit;
        }
        elseif ($botaoApertado == $this ->sair) {
            header("Location: login.html");
            exit;
        }
    }   
    }
$cadGerente = $_POST['cadgerente'] ?? '';
$aContas = $_POST['aContas'] ?? '';
$sair = $_POST['sair'] ?? '';
$p = new Proprietario($cadGerente, $aContas, $sair);
$p ->acessarConta($sair);
?>