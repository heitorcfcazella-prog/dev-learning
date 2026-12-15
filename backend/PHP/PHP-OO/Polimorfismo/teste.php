<?php

class Animal{
    public static $nome = "animal";

    public static function Andar(){
        //static referencia a classe utilizada no chamado
        echo static::$nome . " andou";
    }

    public static function Correr(){
        echo static::$nome . " correu";
    }
}

class Cavalo extends Animal{
    public static $nome = "cavalo";
}

class Pantera extends Animal{
    public static $nome = "pantera";
}

$animal = new Pantera();
$animal->Andar();