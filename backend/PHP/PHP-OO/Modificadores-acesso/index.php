<?php
/*
public - acessível a qualquer um

protected - acessível para os herdeiros

private - só é acessível para a própria classe
*/

class Veiculo{
    public $cor;
    protected $modelo;

    protected function Andar(){
        echo "Andou <br>";
    }

    public function Parar(){
        echo "Parou <br>";
    }

    
    
    public function setModelo($m){
        $this->modelo = $m;
    }

    public function getModelo(){
        return $this->modelo;
    }
}


class Carro extends Veiculo{

    public function ligarLimpador(){
        echo "Limpando chefia<br>";
    }

    public function MostrarAcao(){
        $this->Andar();
    }

    
}

class Moto extends Veiculo{
    public function darGrau(){
        echo "OLHA O GRAU MLK!<br>";
    }
}

$veiculo = new Veiculo();
//$veiculo->modelo = "Gol"; //erro por estar acessando fora da classe
$veiculo->setModelo("Palio");
echo $veiculo->getModelo();
var_dump($veiculo);

$carro = new Carro();
$carro->MostrarAcao();