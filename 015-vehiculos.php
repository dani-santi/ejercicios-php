

<?php
/*
6. Gestión de Vehículos

Crea una clase base Vehiculo con propiedades como marca, 
modelo, año y un método mostrarInformacion(). Luego, 
implementa clases hijas Coche, Moto y Camion que extiendan de Vehiculo y 
añadan propiedades específicas como numeroPuertas (en Coche) o capacidadCarga 
(en Camion) o cilindrdad (en motos). .

Implementa un método en cada clase hija que sobreescriba mostrarInformacion() 
para incluir la información específica.

Reglas de esta versión: Este ejemplo usa datos internos válidos. 
mostrarInformacion devuelve texto y el código de presentación 
decide cuándo imprimirlo.
*/

?>

<?php

class Vehiculo {
    public $marca;
    public $modelo;
    public $anio;

    public function __construct($marca, $modelo, $anio) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->anio = $anio;
    }

    public function mostrarInformacion () {
        return "vehiculo: " . $this->marca . " " . $this->modelo . " " .$this->anio . ". ";
    }
}

class Coche extends Vehiculo {
    public $numeroPuertas;

    public function __construct ($marca, $modelo, $anio, $numeroPuertas) {
        parent::__construct($marca, $modelo, $anio);
        $this->numeroPuertas = $numeroPuertas;
    }

    public function mostrarInformacion() {
        return parent::mostrarInformacion() . " - Puertas: " . $this->numeroPuertas;
    }
}

class Moto extends Vehiculo {
    public $cilindrada;

    public function __construct ($marca, $modelo, $anio, $cilindrada) {
        parent::__construct($marca, $modelo, $anio);
        $this->cilindrada = $cilindrada;
    }

    public function mostrarInformacion() {
        return parent::mostrarInformacion() . " - Cilindrada: " . $this->cilindrada . " C.C.";
    }
}

class Camion extends Vehiculo {
    public $capacidadCarga;

    public function __construct ($marca, $modelo, $anio, $capacidadCarga) {
        parent::__construct($marca, $modelo, $anio);
        $this->capacidadCarga = $capacidadCarga;
    }

    public function mostrarInformacion() {
        return parent::mostrarInformacion() . " - Capacidad de carga: " . $this->capacidadCarga . "T ";
    }
}

//Codigo de presentacion (fuera de las clases)
$vehiculos = [
    new Coche("Ford", "Fiesta", 1998, 5),
    new Moto("Puch", "Monza", 1998, 49),
    new Camion("Volvo", "FH16", 2021, 24)
];

echo "<pre>";
foreach ($vehiculos as $vehiculo) {
    echo $vehiculo->mostrarInformacion() . "<br>";
}

?>