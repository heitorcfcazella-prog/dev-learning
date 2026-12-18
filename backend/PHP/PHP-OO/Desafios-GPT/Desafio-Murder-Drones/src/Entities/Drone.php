<?php

namespace MurderDrones\Entities;

abstract class Drone{
    private $id, $nome, $idadeOperacional;
    public static $totalUnidades = 0;
    const PLANETA = "Copper 9", FABRICANTE = "JCJenson", VERSAO_SISTEMA = "MD-1.0";

    public function __construct($id, $nome, $idadeOperacional)
    {
        $this->setId($id);
        $this->setNome($nome);
        $this->setIdadeOperacional($idadeOperacional);
        self::registrarUnidade();
    }

    public function setId($i){
        if ($i < 0) {
            throw new \InvalidArgumentException("ID não pode ser negativo");
        }
        
        $this->id = $i;
    }
    public function setNome($n){
        if (empty(trim($n))) {
            throw new \InvalidArgumentException("O nome não pode estar vazio");
        }

        $this->nome = $n;
    }
    public function setIdadeOperacional($io){
        if ($io < 0) {
            throw new \InvalidArgumentException("A idade operacional não pode ser negativa");
        }

        $this->idadeOperacional = $io;
    }

    public function getId(){
        return $this->id;
    }

    public function getNome(){
        return $this->nome;
    }

    public function getIdadeOperacional(){
        return $this->idadeOperacional;
    }

    public static function registrarUnidade(){
        self::$totalUnidades++;
    }

    public static function mostrarTotal(){
        return self::$totalUnidades;
    }

    abstract protected function apresentarUnidade();
}