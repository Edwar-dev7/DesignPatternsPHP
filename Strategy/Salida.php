<?php
interface Salida {
    public function mostrar(string $mensaje): void;
}

class Consola implements Salida {
    public function mostrar(string $mensaje): void { echo "Consola: $mensaje<br>"; }
}

class JSONSalida implements Salida {
    public function mostrar(string $mensaje): void { echo json_encode(["mensaje" => $mensaje]) . "<br>"; }
}

class Archivo implements Salida {
    public function mostrar(string $mensaje): void { file_put_contents(__DIR__ . '/../data/salida.txt', $mensaje . PHP_EOL, FILE_APPEND); }
}
?>
