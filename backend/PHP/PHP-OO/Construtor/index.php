<?php

class Login{
    private $email, $senha, $nome;

    //inicializa automaticamente objetos e deixa o código mais limpo
    //já que não precisa chamar métodos separadores
    public function __construct($email, $senha, $nome){
        $this->nome = $nome;
        $this->setEmail($email);
        $this->setSenha($senha);
    }

    public function getNome(){
        return $this->nome;
    }

    public function getEmail(){
        return $this->email;
    }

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

$logar = new Login("teste@teste.com", "123456", "Heitor César");
$logar->Logar();

echo "<br>";
echo $logar->getNome();

