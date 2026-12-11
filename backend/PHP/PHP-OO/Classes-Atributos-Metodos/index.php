<?php

class Pessoa{
    public $nome, $idade; //atributos
    
    //método
    public function Falar(){
        echo $this->nome. " tem ".$this->idade." anos de idade";
    }
}

$heitor = new Pessoa(); //instanciando a classe
$heitor->nome = "Heitor César";
$heitor->idade = 16;
$heitor->Falar(); //utilizar método