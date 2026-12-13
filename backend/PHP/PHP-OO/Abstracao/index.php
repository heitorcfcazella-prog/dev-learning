<?php 

//classe modelo para bancos
abstract class Banco{
    protected $saldo, $limiteSaque, $juros;

    public function setSaldo($s){
        $this->saldo = $s;
    }

    public function getSaldo(){
        return number_format($this->saldo, 2, ',', '.');;
    }

    abstract protected function Sacar($s);
    abstract protected function Depositar($d);
}

class Itau extends Banco{
    public function Sacar($s){
        //echo "Foram sacados R$" . rand(1, 100) . ",00";
        $this->saldo -=  $s;
        echo "<hr> Sacou: R$ " . number_format($s, 2, ',', '.');
    }

    public function Depositar($d){
        //echo "Foram depositados R$" . rand(1, 100) . ",00";
        $this->saldo += $d;
        echo "<hr> Depositou: R$ " . number_format($d, 2, ',', '.');
    }
}

$itau = new Itau();
//$banco = new Banco(); //erro por não poder instanciar uma classe abstrata
$itau->setSaldo(rand(40, 100));
echo "<hr> Saldo: " . $itau->getSaldo();
$itau->Sacar(rand(1,30));
echo "<hr> Saldo: " . $itau->getSaldo();
$itau->Depositar(rand(1,100));
echo "<hr> Saldo: " . $itau->getSaldo();