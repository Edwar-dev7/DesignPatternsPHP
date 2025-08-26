<?php
interface Personaje {
    public function descripcion(): string;
}

class Guerrero implements Personaje {
    public function descripcion(): string { return "Guerrero listo"; }
}

class Arquero implements Personaje {
    public function descripcion(): string { return "Arquero listo"; }
}
?>
