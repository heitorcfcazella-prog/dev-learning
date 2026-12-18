<?php
namespace MurderDrones\Units;

use MurderDrones\Entities\Drone;

class DisassemblyDrone extends Drone{
    private $nivelAmeaca;

    public function __construct($id, $nome, $idadeOperacional, $nivelAmeaca)
    {
        parent::__construct($id, $nome, $idadeOperacional);
        $this->nivelAmeaca = $nivelAmeaca;

    }

    public function setNivelAmeaca($na){
        if (($na < 1) or ($na > 10)) {
            throw new \InvalidArgumentException("O nível deve ameça deve ser entre 1 e 10");
        }

        $this->nivelAmeaca = $na;

    }

    public function getNivelAmeaca(){
        return $this->nivelAmeaca;
    }

    public function cacar() {
        return "<br>O drone está caçando operários";
    }

    public function apresentarUnidade()
    {
        echo "Versão: " . parent::VERSAO_SISTEMA;
        echo "<br>Planeta: " . parent::PLANETA;
        echo "<br>Empresa Fabricante: " . parent::FABRICANTE;
        echo "<br>ID: " . $this->getId();
        echo "<br>Nome da unidade: " . $this->getNome();
        echo "<br>Idade Operacional: " . $this->getIdadeOperacional();
        echo "<br>Nível de Ameaça: " . $this->getNivelAmeaca();
        echo "<hr>";
    }
}