<?php

// Personaje base
interface Personaje {
    public function descripcion();
}

// Personajes concretos
class Guerrero implements Personaje {
    public function descripcion() {
        return "Guerrero";
    }
}

class Mago implements Personaje {
    public function descripcion() {
        return "Mago";
    }
}

// Decorator
abstract class ArmaDecorator implements Personaje {
    protected $personaje;

    public function __construct(Personaje $personaje) {
        $this->personaje = $personaje;
    }

    abstract public function descripcion();
}

// Armas concretas
class Espada extends ArmaDecorator {
    public function descripcion() {
        return $this->personaje->descripcion() . " con Espada";
    }
}

class BastonMagico extends ArmaDecorator {
    public function descripcion() {
        return $this->personaje->descripcion() . " con Bastón Mágico";
    }
}

// Uso
$guerrero = new Guerrero();
$guerreroConEspada = new Espada($guerrero);

$mago = new Mago();
$magoConBaston = new BastonMagico($mago);

echo $guerreroConEspada->descripcion() . PHP_EOL;
echo $magoConBaston->descripcion() . PHP_EOL;

?>