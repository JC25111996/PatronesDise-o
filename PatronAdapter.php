<?php

// Sistemas operativos
class Windows7 {
    public function abrirArchivoAntiguo($archivo) {
        return "Abriendo '$archivo' en Windows 7";
    }
}

interface Windows10Interface {
    public function abrirArchivo($archivo);
}

// Adapter
class Windows10Adapter implements Windows10Interface {
    private $win7;

    public function __construct(Windows7 $win7) {
        $this->win7 = $win7;
    }

    public function abrirArchivo($archivo) {
        // Adaptamos la llamada para que Windows 10 pueda abrir archivos antiguos
        return $this->win7->abrirArchivoAntiguo($archivo) . " (adaptado a Windows 10)";
    }
}

// Uso
$win7 = new Windows7();
$win10 = new Windows10Adapter($win7);

echo $win10->abrirArchivo("documento.docx") . PHP_EOL;

?>
