<?php

require __DIR__ . "/src/Entities/Drone.php";

require __DIR__ . "/src/Units/DisassemblyDrone.php";
require __DIR__ . "/src/Units/WorkerDrone.php";

use MurderDrones\Entities\Drone;
use MurderDrones\Units\WorkerDrone as WorkerDrone;
use MurderDrones\Units\DisassemblyDrone as DisassemblyDrone;

$uzi = new WorkerDrone(1, "Uzi", 18, "Estudante");
$thad = new WorkerDrone(2, "Thad", 19, "Estudante");

$n = new DisassemblyDrone(3, "N", 20, 8);
$v = new DisassemblyDrone(4, "V", 20, 10);

$unidades = [$uzi, $thad, $n, $v];

foreach($unidades as $unidade){
    $unidade->apresentarUnidade();
}

$referencia = &$uzi;
echo "Original: " . $uzi->getNome();

$cloneUzi = clone $uzi;
$cloneUzi->setNome("Uzi Doorman");
echo "<br>Clone: " . $cloneUzi->getNome();

echo "<br>Quantidade de drones: " . Drone::mostrarTotal();