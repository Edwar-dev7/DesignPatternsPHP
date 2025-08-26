<?php
require_once 'ArchivosAntiguos.php';

interface Archivo {
    public function abrir(): string;
}

class WordAdapter implements Archivo {
    private $word7;
    public function __construct(Word7 $word7) { $this->word7 = $word7; }
    public function abrir(): string { return $this->word7->abrirWord7(); }
}

class ExcelAdapter implements Archivo {
    private $excel7;
    public function __construct(Excel7 $excel7) { $this->excel7 = $excel7; }
    public function abrir(): string { return $this->excel7->abrirExcel7(); }
}
?>
