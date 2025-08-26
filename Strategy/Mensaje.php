<?php
require_once 'Salida.php';

class Mensaje {
    private $estrategia;
    public function __construct(Salida $estrategia) { $this->estrategia = $estrategia; }
    public function mostrar(string $texto) { $this->estrategia->mostrar($texto); }
}
?>
