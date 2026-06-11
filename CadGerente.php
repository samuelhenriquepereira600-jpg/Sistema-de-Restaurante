<?php
class CadGerente{
    public array $gerentes = [
        ["linguini"],
        ["andrey"],
        ["evellyn"],
        ["isabelly"]
        ];

    public string $nomecompleto;
    public string $datanascimento;
    public string $endereco;
    public string $telefone;
    public string $email;
    public string $rg;
    public string $cpf;
    public string $usuario;
    public string $senha;
    public string $cfsenha;

    public function __construct(
        string $nomecompleto, 
        string $datanascimento, 
        string $endereco, 
        string $telefone, 
        string $email, 
        string $rg, 
        string $cpf, 
        string $usuario, 
        string $senha, 
        string $cfsenha)
    {
        $this->nomecompleto = $nomecompleto;
        $this->datanascimento = $datanascimento;
        $this->endereco = $endereco;
        $this->telefone = $telefone;
        $this->email = $email;
        $this->rg = $rg;
        $this->cpf = $cpf;
        $this->usuario = $usuario;
        $this->senha = $senha;
        $this->cfsenha = $cfsenha;
    }

    public function cadastrargerente(){
        $gerentes = $this;
        header("Location: gec.html");
    }
}
$nomecompleto = $_POST['nomecompleto'] ?? '';
$datanascimento = $_POST['datanascimento'] ?? '';
$endereco = $_POST['endereco'] ?? '';
$telefone = $_POST['telefone'] ?? '';
$email = $_POST['email'] ?? '';
$rg = $_POST['rg'] ?? '';
$cpf = $_POST['cpf'] ?? '';
$usuario = $_POST['usuario'] ?? '';
$senha = $_POST['senha'] ?? '';
$cfsenha = $_POST['cfsenha'] ?? '';

$cd = new CadGerente($nomecompleto, $datanascimento, $endereco, $telefone,$email, $rg, $cpf, $usuario, $senha, $cfsenha);
$cd ->cadastrargerente();
?>