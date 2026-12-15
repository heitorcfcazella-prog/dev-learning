<?php

class Pessoa{
    public $idade;

    public function __clone() //inicializado quando a palavra chave clone é usada
    {
        echo "Clonagem de objetos<br>";
    }
}

$pessoa = new Pessoa();
$pessoa->idade = 25;

$pessoa2 = clone $pessoa; // sem o clone ele é referencia
$pessoa2->idade = 35;

echo $pessoa->idade;