<?php

class Pessoa{
    const nome = "Pablo";

    public function exibirNome() {
        echo self::nome; //self:: = referencia da própria constante do escopo
        
    }
}

class Pablo extends Pessoa{
    const nome = "Emanuel";

    public function exibirNome() {
        echo parent::nome; //parent:: = referencia da constante do pai
        
    }
}

$pessoa = new Pessoa();
$pessoa->exibirNome();
echo " ";
$rodrigo = new Pablo();
$rodrigo->exibirNome();