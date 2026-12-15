<?php

// um contrato que define quais métodos a classe tem que ter
// deve ser publico
interface Crud {
    public function create($data);
    public function read();
    public function update();
    public function delete();
}

//implements = extends
class Noticias implements Crud{
    public function create($data)
    {
        //
    }

    public function read()
    {
        //
    }

    public function update()
    {
        //
    }

    public function delete()
    {
        //
    }
}