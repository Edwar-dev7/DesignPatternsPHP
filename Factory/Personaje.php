<?php
interface Personaje {
    public function atacar(): string;
    public function velocidad(): string;
}

class Esqueleto implements Personaje {
    public function atacar(): string { return "Esqueleto ataca con arco!"; }
    public function velocidad(): string { return "Esqueleto es rápido"; }
}

class Zombi implements Personaje {
    public function atacar(): string { return "Zombi muerde!"; }
    public function velocidad(): string { return "Zombi es lento"; }
}
?>
