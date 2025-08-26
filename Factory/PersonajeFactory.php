<?php
require_once 'Personaje.php';

class PersonajeFactory {
    public static function crearPersonaje(string $nivel): Personaje {
        if ($nivel === "facil") return new Esqueleto();
        elseif ($nivel === "dificil") return new Zombi();
        else throw new Exception("Nivel no reconocido");
    }
}
?>
