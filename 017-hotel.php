
<?php
/*
9. Sistema de Reservas de Hotel

Implementa una clase Habitacion con propiedades como numero, 
tipo (individual, doble, suite), precio y estado (ocupada o disponible). 
Crea una clase Hotel con un array de habitaciones y métodos para:

Reservar una habitación específica.

Liberar una habitación.

Mostrar las habitaciones disponibles por tipo.

Calcular el importe de una noche de las habitaciones ocupadas; no equivale a cobros realizados.

Presione Mayús + Tabulación para navegar por el historial de chat.
*/

?>

 <?php

 class habitacion {
    public $numero;
    public $tipo; //individual, doble, suite
    public $precio;
    public $estado; //ocupada, disponible

    public function __construct ($numero, $tipo, $precio,$estado = "disponible") {
        $this->numero = $numero;
        $this->tipo = $tipo;
        $this->precio = $precio;
        $this->estado = $estado; 
    }


// funcion ESTABLECER DISPONIBLES
    public function estaDisponible() {
        return $this->estado === "disponible";
    }


// funcion RESERVAR
    public function reservar () {
        if ($this->estado === "disponible" ) {
            $this->estado = "ocupada";
            return true;
        }

        return false;
    }


//Funcion LIBERAR
    public function liberar() {
        if ($this->estado === "ocupada") {
            $this->estado = "disponible";
            return true;
        }

        return false;
    }



//FUncion OBTENER PRECIO
    public function obtenerPrecio() {
        return $this->precio;
    }
 }


 class Hotel {
    public $habitaciones = [];

    private function buscarHabitacion($numero) {
        foreach ($this->habitaciones as $habitacion) {
            if ($habitacion->numero === $numero) {
            return $habitacion;
        }
    }

    return null;
 }


// funcion AGREGAR HABITACIONES
 public function agregarHabitacion($habitacion) {
    if ($this->buscarHabitacion($habitacion->numero) !== null) {
        return "Ya existe la habitación " . $habitacion->numero . ".";
    }

    $this->habitaciones[] =$habitacion;
    return "Habitación " . $habitacion->numero . " " . $habitacion->tipo . " añadida.";
 }

 //Funcion RESERVAR HABITACIONES
 public function reservarHabitacion($numero) {
    $habitacion = $this->buscarHabitacion($numero);

    if ($habitacion === null ) {
        return "No existe la habitación  " . $numero . " .";
    }

    if (!$habitacion->reservar()) {
        return "la habitacion " . $numero . " ya está resevada.";
    }

    return "habitacion " . $numero . " reservada.";
 }

 //funcion LIBERAR HABITACION
 public function liberarHabitacion($numero) {
    $habitacion = $this->buscarHabitacion($numero);

    if ($habitacion === null) {
        return "no existe la habitacion" . $numero . ".";
    }

    if (!$habitacion->liberar()) {
        return "la habitacion " . $numero . " ya está disponible.";
    }

    return "Habitación " . $numero . " liberada.";
 }

 //Funcion HABITACIONES DISPONIBLES POR TIPO
 public function habitacionesDisponiblesPorTipo($tipo) {
    $resultado = [];

    foreach($this->habitaciones as $habitacion) {
        if ($habitacion->tipo === $tipo && $habitacion->estaDisponible()) {
            $resultado[] = $habitacion;
        }
    }

    return $resultado;
 }


 //function CALCULAR INGRESOS UNA NOCHE
 public function calcularPrecioPorNoche () {
    $total = 0;

    foreach ($this->habitaciones as $habitacion) {
        if ($habitacion->estado === "ocupada") {
            $total = $total + ($habitacion->obtenerPrecio());
        }
    }

    return $total;
 }

 }

// Código de presentación (fuera de las clases)
$hotel = new Hotel();

echo $hotel->agregarHabitacion(new Habitacion(101, "individual", 60)) . "<br>";
echo $hotel->agregarHabitacion(new Habitacion(102, "individual", 65)) . "<br>";
echo $hotel->agregarHabitacion(new Habitacion(201, "doble", 100)) . "<br>";
echo $hotel->agregarHabitacion(new Habitacion(301, "suite", 220)) . "<br><br>";

echo $hotel->reservarHabitacion(101) . "<br>";
echo $hotel->reservarHabitacion(101) . "<br>"; // Ya ocupada
echo $hotel->reservarHabitacion(301) . "<br>";
echo $hotel->reservarHabitacion(999) . "<br><br>"; // No existe

echo "Importe de una noche (ocupadas): " . $hotel->calcularPrecioPorNoche() . " EUR<br><br>";

echo "Disponibles de tipo individual:<br>";
$disponiblesIndividuales = $hotel->habitacionesDisponiblesPorTipo("individual");
foreach ($disponiblesIndividuales as $habitacion) {
    echo "- Habitación " . $habitacion->numero . " (" . $habitacion->precio . " EUR)<br>";
}

echo "<br>" . $hotel->liberarHabitacion(101) . "<br>";
echo "Importe de una noche tras liberar 101: " . $hotel->calcularPrecioPorNoche() . " EUR<br>";
 ?>

 <?php
 /*
 =======================================================================
 9. Sistema de Reservas de Hotel

Implementa una clase `Habitacion` con propiedades como `numero`, `tipo` (individual, doble, suite), `precio` y `estado` (ocupada o disponible). 

Crea una clase `Hotel` con un array de habitaciones y métodos para:


- Meter las habitaciones del Hotel

- Reservar una habitación específica.

- Liberar una habitación.

- Mostrar las habitaciones disponibles por tipo.

- Calcular el importe de una noche de las habitaciones ocupadas.



class Habitacion{

    public $numero;

    public $tipo; // individual, doble, suite

    public $precio;

    public $estado; // Ocupada, disponible



    public function __construct($numero,$tipo,$precio,$estado)

    {

        $this->numero = $numero;

        $this->tipo = $tipo;

        $this->precio = $precio;

        $this->estado = $estado;

    }

}





class Hotel{

    public $habitaciones = array();



    public function crearHabitacion($habitacion){

        $this->habitaciones[] = $habitacion;

    }



    public function reservarHabitacion($numero){



        $habitacion_reserva_array = array_values(array_filter($this->habitaciones, fn($h) => $h->numero === $numero));

        $habitacion_reserva = $habitacion_reserva_array[0];



        if($habitacion_reserva->estado === "Ocupada"){

            echo "Lo sentimos pero esa habitación ya está reservada<br>";

        }

        else{

            $habitacion_reserva->estado = "Ocupada";

        }

    }





    public function liberarHabitacion($numero){

        $habitacion_liberada_array = array_values(array_filter($this->habitaciones, fn($h) => $h->numero === $numero));

        $habitacion_liberada = $habitacion_liberada_array[0];



        if($habitacion_liberada->estado === "Disponible"){

            echo "Lo sentimos pero esa habitación ya está disponible<br>";

        }

        else{

            $habitacion_liberada->estado = "Disponible";

        }

    }



    

    public function mostrarHabitaciones(){

        $habitaciones_individuales = array_filter($this->habitaciones, fn($h) => $h->tipo === "Individual");



        $habitaciones_dobles = array_filter($this->habitaciones, fn($h) => $h->tipo === "Doble");



        $habitaciones_suites = array_filter($this->habitaciones, fn($h) => $h->tipo === "Suite");



        echo "<p>Habitaciones Individuales</p>";

        foreach($habitaciones_individuales as $h){

            echo "<p>Número habitación: " . $h->numero . " Precio: " . $h->precio . " Estado: " . $h->estado . "</p>";

        }



        echo "<p>Habitaciones Dobles</p>";

        foreach($habitaciones_dobles as $h){

            echo "<p>Número habitación: " . $h->numero . " Precio: " . $h->precio . " Estado: " . $h->estado . "</p>";

        }



        echo "<p>Habitaciones Suites</p>";

        foreach($habitaciones_suites as $h){

            echo "<p>Número habitación: " . $h->numero . " Precio: " . $h->precio . " Estado: " . $h->estado . "</p>";

        }

    }





    public function importeTotal(){



        $habitaciones_ocupa

Presione Mayús + Tabulación para navegar por el historial de chat.

 
 */
 ?>