

<?php
/*
Ejercicio de PHP: Sistema de gestión de empleados

Una empresa necesita desarrollar una aplicación para gestionar distintos 
tipos de empleados y calcular sus salarios mensuales.

1. Clase PADRE: Empleado -------------
Atributos:
    - nombre
    - dni
    - salarioBase

Métodos:
    - calcularSalario(): devuelve el salario base del empleado.
    - mostrarInformacion(): muestra el nombre, el DNI y el salario final.


2. Clase HIJA: Programador -------------

Hereda de Empleado.
Atributos propios:
    - lenguajeProgramacion
    - horasExtra
    - precioHoraExtra

Métodos:
    - Sobrescribir calcularSalario() para sumar al salario base 
      el importe de las horas extraordinarias.
    - Sobreescribir mostrarInformacion()

Salario = SalarioBase + HorasExtra * PrecioHoraExtra


3. Clase HIJA: Comercial -------------

Hereda de Empleado.
Atributos propios:
    - ventasRealizadas
    - porcentajeComision

Métodos:
    - Sobreescribir mostrarInformacion()
    - Sobrescribir calcularSalario() para añadir las comisiones al salario base.

Salario = SalarioBase + (Ventas*Comision)/100
*/

?>

<?php

//creamos clase PADRE -> EMPLEADO
class Empleado {
    public $nombre;
    public $dni;
    public $salarioBase;

    public function __construct ($nombre, $dni, $salarioBase) { //constructor de empleado
        $this->nombre = $nombre;
        $this->dni = $dni;
        $this->salarioBase = $salarioBase;
    }

    public function calcularSalario() {
        return $this->salarioBase;
    }

    public function mostrarInformacion() {
        echo "Nombre: " . $this->nombre . "<br>"
            . "DNI: " . $this->dni . "<br>"
            . "Salario base: " . $this->calcularSalario() . " €<br>";
    }
}

//clase HIJA-> Programador
class Programador extends Empleado {
    public $lenguajeProgramacion;
    public $horasExtra;
    public $precioHoraExtra;

    public function __construct ($nombre, $dni, $salarioBase, //constructor: añadimos atributos
    $lenguajeProgramacion, $horasExtra, $precioHoraExtra) {
    
        parent:: __construct($nombre, $dni, $salarioBase); //parent: añadimos atributos del padre y aportamos los propios
        $this->lenguajeProgramacion = $lenguajeProgramacion;
        $this->horasExtra = $horasExtra;
        $this->precioHoraExtra = $precioHoraExtra;
    }

    public function calcularSalario() { //calculamos salario = salario base (horas extras * precio horas extras)
        $total =  $this->salarioBase + ($this->horasExtra * $this->precioHoraExtra);
        return $total;
    }

    public function mostrarInformacion() {
        echo "Nombre: " . $this->nombre . "<br>"
            . "DNI: " . $this->dni . "<br>"
            . "Lenguaje: " . $this->lenguajeProgramacion . "<br>"
            . "Horas extra: " . $this->horasExtra . " Horas<br>"
            . "Precio hora extra: " . $this->precioHoraExtra . " €<br>"
            . "Salario: " . $this->calcularSalario() . " €<br>";
    }
}

//Clase HIJA: Comercial

class Comercial extends Empleado {
    public $ventasRealizadas;
    public $porcentajeComision;

    public function __construct($nombre, $dni, $salarioBase,$ventasRealizadas, $porcentajeComision) {
        parent:: __construct ($nombre, $dni, $salarioBase);
        $this->ventasRealizadas = $ventasRealizadas;
        $this->porcentajeComision = $porcentajeComision;
    }

    public function calcularSalario() {
        $total = $this->salarioBase + (($this->ventasRealizadas * $this->porcentajeComision) / 100);
        return $total;
    }

    public function mostrarInformacion() {
        echo "Nombre: " . $this->nombre . "<br>"
           .  "DNI: " . $this->dni . "<br>"
           . "Ventas: " . $this->ventasRealizadas . " €<br>"
           . "Comisión: " . $this->porcentajeComision . " % <br>"
           .  "Salario: " . $this->calcularSalario() . " € <br>";
    }
    
}

echo "<h3>Empleado base</h3>";
$empleado = new Empleado("Ana López", "11111111A", 1400);
$empleado->mostrarInformacion();
echo "<hr>";

echo "<h3>Programador</h3>";
$programador = new Programador("Lucía Ruiz", "22222222B", 1800, "PHP", 10, 25);
$programador->mostrarInformacion();
echo "<hr>";

echo "<h3>Comercial</h3>";
$comercial = new Comercial("Marcos Gil", "33333333C", 1500, 12000, 5);
$comercial->mostrarInformacion();
echo "<hr>";
?>
