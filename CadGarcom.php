<?php
class CadGarcom{
    public array $garcons = [
        ["taki"],
        ["jubileu"],
        ["ronaldo"],
        ["messi"]
        ];

    public string $nomecompleto;
    public string $datanascimento;
    public string $telefone;
    public string $endereco;
    public string $cpf;
    public string $graudeescolaridade;

    public function __construct(
        string $nomecompleto, 
        string $datanascimento,
        string $telefone, 
        string $endereco, 
        string $cpf,  
        string $graudeescolaridade)
    {
        $this->nomecompleto = $nomecompleto;
        $this->datanascimento = $datanascimento;
        $this->endereco = $endereco;
        $this->telefone = $telefone;
        $this->cpf = $cpf;
        $this->graudeescolaridade = $graudeescolaridade;
    }

    public function cadastrargarcom(){
        $gerentes = $this;
        header("Location: gac.html");
    }
}
$nomecompleto = $_POST['nomecompleto'] ?? '';
$datanascimento = $_POST['datanascimento'] ?? '';
$telefone = $_POST['telefone'] ?? '';
$endereco = $_POST['endereco'] ?? '';
$cpf = $_POST['cpf'] ?? '';
$graudeescolaridade = $_POST['graudeescolaridade'] ?? '';

$cd = new CadGarcom($nomecompleto, $datanascimento, $endereco, $telefone, $cpf, $graudeescolaridade);
$cd ->cadastrargarcom();
?>