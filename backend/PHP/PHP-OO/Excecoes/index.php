<?php

class Newsletter{
    public function cadastrarEmail($email){
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Email inválido", 1);
        } else {
            echo "Email cadastrado com sucesso";
        }
    }
}

$newsletter = new Newsletter();

try {
    $newsletter->cadastrarEmail("contato@"); //dá erro
} catch (Exception $e) {
    echo "Mensagem: " . $e->getMessage() . "<br>";   
    echo "Código: " . $e->getCode() . "<br>";  
    echo "Linha: " . $e->getLine() . "<br>";   
    echo "Arquivo: " . $e->getFile() . "<br>";    
}