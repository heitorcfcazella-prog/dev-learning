<?php

class Login{
    public static $user;

    public static function verificaLogin(){
        if (self::$user === "admin") {
            echo "O usuário " . self::$user . " está logado";
        } elseif (empty(trim(self::$user))) {
            echo "Nome de usuário não pode ser vazio!";
        } else {
            echo "O usuário visitante está logado";
        }
        
    }
}

//$login = new Login();
Login::$user = "admin";
Login::verificaLogin();