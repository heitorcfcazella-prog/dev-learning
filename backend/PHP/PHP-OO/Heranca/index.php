<?php

// herança é um recurso que permite que classes 
// compartilhem atributos, métodos, códigos ou 
// comportamentos generalizados

class Veiculo{
    public $modelo, $cor, $ano;

    public function Andar(){
        echo "Andou <br>";
    }

    public function Parar(){
        echo "Parou <br>";
    }
}

// herda as informações de Veiculo
class Carro extends Veiculo{

    public function ligarLimpador(){
        echo "Limpando chefia<br>";
    }
}

class Moto extends Veiculo{
    public function darGrau(){
        echo "OLHA O GRAU MLK!<br>";
    }
}

$carro = new Carro();
$carro->modelo = "Gol";
$carro->cor = "Vermelho";
$carro->ano = 2018;
$carro->Andar();
var_dump($carro);
$carro->ligarLimpador();

$moto = new Moto();
$moto->darGrau();
