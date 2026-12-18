<?php

namespace MurderDrones\Units;

use MurderDrones\Entities\Drone;

class WorkerDrone extends Drone{
    private $funcao;

    public function __construct($id, $nome, $idadeOperacional, $funcao)
    {
        parent::__construct($id, $nome, $idadeOperacional);
        $this->funcao = $funcao;
    }

    public function setFuncao($f){
        if (empty(trim($f))) {
            throw new \InvalidArgumentException("A função não pode estar vazia");
        }

        $this->funcao = $f;
    }

    public function getFuncao() {
        return $this->funcao;
    }

    public function trabalhar() {
        return "<br>O drone está trabalhando";
    }

    public function apresentarUnidade()
    {
        echo "Versão: " . parent::VERSAO_SISTEMA;
        echo "<br>Planeta: " . parent::PLANETA;
        echo "<br>Empresa Fabricante: " . parent::FABRICANTE;
        echo "<br>ID: " . $this->getId();
        echo "<br>Nome da unidade: " . $this->getNome();
        echo "<br>Idade Operacional: " . $this->getIdadeOperacional();
        echo "<br>Função: " . $this->getFuncao();
        echo "<hr>";
    }
}