<?php

require 'classes/produto.php';
require 'models/produto.php';

use classes\Produto as produtoClasses;
use models\Produto as produtoModels;

$produto = new produtoClasses();
$produto->mostrarDetalhes();
echo "<br>";
$produto = new produtoModels();
$produto->mostrarDetalhes();