<?php

//polimorfismo = atualizar/alterar um método herdado da classe pai

class Animal{
    public function Andar(){
        echo "O animal andou";
    }

    public function Correr(){
        echo "O animal correu";
    }
}

class Cavalo extends Animal{
    public function Andar(){
        //echo "O cavalo andou";
        $this->Correr();
    }
}

$animal = new Cavalo();
$animal->Andar();