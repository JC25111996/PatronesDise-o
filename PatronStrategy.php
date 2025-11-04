<?php

// Strategy
interface SalidaStrategy {
    public function mostrar($mensaje);
}

// Salidas concretas
class SalidaConsola implements SalidaStrategy {
    public function mostrar($mensaje) {
        echo "Consola: $mensaje" . PHP_EOL;
    }
}

class SalidaJSON implements SalidaStrategy {
    public function mostrar($mensaje) {
        echo "JSON: " . json_encode(["mensaje" => $mensaje]) . PHP_EOL;
    }
}

class SalidaTXT implements SalidaStrategy {
    public function mostrar($mensaje) {
        file_put_contents("mensaje.txt", $mensaje);
        echo "Mensaje guardado en mensaje.txt" . PHP_EOL;
    }
}

// Contexto
class Mensaje {
    private $strategy;

    public function __construct(SalidaStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function setStrategy(SalidaStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function enviar($mensaje) {
        $this->strategy->mostrar($mensaje);
    }
}

// Uso
$mensaje = new Mensaje(new SalidaConsola());
$mensaje->enviar("Hola mundo!");

$mensaje->setStrategy(new SalidaJSON());
$mensaje->enviar("Hola mundo!");

$mensaje->setStrategy(new SalidaTXT());
$mensaje->enviar("Hola mundo!");

?>