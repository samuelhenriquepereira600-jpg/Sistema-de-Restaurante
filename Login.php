<?php

class Login{
    public array $usuarios = [
        ["samuel", "791"],
        ["taki", "2016"],
        ["linguini", "1234"]
        ];
    
    public function login(string $usuarioDigitado, string $senhaDigitada){
        if($usuarioDigitado == $this ->usuarios[0][0] && $senhaDigitada == $this->usuarios[0][1]){
            header("Location: proprietario.html");
            exit;
        }
        elseif ($usuarioDigitado == $this ->usuarios[1][0] && $senhaDigitada == $this->usuarios[1][1]) {
            header("Location: garcom.html");
            exit;
        }
        elseif ($usuarioDigitado == $this ->usuarios[2][0] && $senhaDigitada == $this->usuarios[2][1]) {
            header("Location: gerente.html");
            exit;
        }
       else{
            header("Location: login.html");
            exit;
       }
    }   
}
$usuario = $_POST['usuario'] ?? '';
$senha = $_POST['senha'] ?? '';
$l = new Login();
$l->login($usuario, $senha);
?>



