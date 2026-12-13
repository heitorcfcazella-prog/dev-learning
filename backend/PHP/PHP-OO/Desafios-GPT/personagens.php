<?php 

abstract class Personagem{
    const JOGO = "<b>Reinos Perdidos</b><br>";

    private $nome, $nivel, $vida;

    public function __construct($nome, $nivel, $vida) {
        $this->setNome($nome);
        $this->setNivel($nivel);
        $this->setVida($vida);
    }

    public function setNome($nome){
        $this->nome = $nome;
    }

    public function setNivel($nivel){
        $this->nivel = $nivel;
    }

    public function setVida($vida){
        $this->vida = $vida;
    }

    public function getNome(){
        return "Nome: " . $this->nome;
    }

    public function getNivel(){
        return "<br>Nível: " . $this->nivel;
    }

    public function getVida(){
        return "<br>Vida: " . $this->vida;
    }

    public function Apresentar(){
        echo self::JOGO . $this->getNome() . $this->getNivel() . $this->getVida();
    }
}

class Guerreiro extends Personagem{
    protected $arma;

    public function __construct($nome, $nivel, $vida, $arma)
    {
        parent::__construct($nome, $nivel, $vida);
        $this->setArma($arma);
        
    }

    public function setArma($arma){
        $this->arma = $arma;
    }

    public function getArma(){
        return "<br>Arma: " . $this->arma;
    }

    public function Apresentar()
    {
        parent::Apresentar();
        echo $this->getArma();
        echo "<hr>";
    }
}

class Mago extends Personagem{
    protected $magia;

    public function __construct($nome, $nivel, $vida, $magia)
    {
        parent::__construct($nome, $nivel, $vida);
        $this->setMagia($magia);
        
    }

    public function setMagia($magia){
        $this->magia = $magia;
    }

    public function getMagia(){
        return "<br>Magia: " . $this->magia;
    }

    public function Apresentar()
    {
        parent::Apresentar();
        echo $this->getMagia();
        echo "<hr>";
    }
}

$arthur = new Guerreiro("Arthur", 15, 100, "Espada Longa");
$arthur->Apresentar();

$merlin = new Mago("Merlin", 20, 80, "Bola de Fogo");
$merlin->Apresentar();

$arthur->setNivel(16);
$arthur->Apresentar();