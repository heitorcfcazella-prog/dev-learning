<?php

class Login{
    private $email, $senha;

    //retorna valor de um atributo
    public function getEmail(){
        return $this->email;
    }

    //defini novo valor
    public function setEmail($e){
        $emailFiltrado = filter_var($e, FILTER_SANITIZE_EMAIL); //permite a adição de filtros
        $this->email = $emailFiltrado;
    }

    public function getSenha(){
        return $this->senha;
    }

    public function setSenha($s){
        $this->senha = $s;
    }

    public function Logar(){
        if ($this->email == "teste@teste.com" and $this->senha == "123456") {
            echo "Logado com sucesso!";
        } else {
            echo "Dados inválidos";
        }
    }
}

$logar = new Login();
$logar->setEmail("teste()@teste.com");
$logar->setSenha("123456");
$logar->Logar();

echo "<br>";
echo $logar->getEmail(); //pega a informação

