<?php
require_once 'PersonajeBase.php';

abstract class ArmaDecorator implements Personaje {
    protected $personaje;
    public function __construct(Personaje $personaje) { $this->personaje = $personaje; }
}

class Espada extends ArmaDecorator {
    public function descripcion(): string { return $this->personaje->descripcion() . " con espada"; }
}

class Arco extends ArmaDecorator {
    public function descripcion(): string { return $this->personaje->descripcion() . " con arco"; }
}
?>
