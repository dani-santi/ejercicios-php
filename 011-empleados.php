



<?php
/*Crea una clase Empleado con propiedades como 
nombre, salario y departamento. Implementa métodos para:

Aumentar el salario en un porcentaje dado.

Mostrar la información del empleado.*/

// class Empleado con nombre, salario y departamento
// Constructor
// Método aumentarSalario()
// Método mostrarInfo()
class Empleado {
    private $nombre;
    private $salario;
    private $departamento;

    public function __construct($nombre, $salario, $departamento) {
        $this->nombre = $nombre;
        $this->salario = $salario;
        $this->departamento = $departamento;
    }

/*aqui añadimos los GET para que la clase EMPRESA (la segunda parte)
pueda obtenerlos desde esta parte pues son PRIVATES (privados)*/
/*=========================================================================*/

    public function getNombre() {
        return $this->nombre;
    }

    public function getSalario() {
        return $this->salario;
    }
    
    public function getDepartamento() {
        return $this->departamento;
    }

/*=========================================================================*/

    public function aumentarSalario($porcentaje) {
        if ($porcentaje > 0) {
            $aumento = $this->salario * ($porcentaje /100);
            $this->salario = $this->salario + $aumento;
            return "salario aumentado un " . $porcentaje . "%. Nuevo Salario: " . $this->salario;
        }
        else {
            return "El porcentaje debe ser mayor que 0. Salario actual: " . $this->salario;
        }   
    }

    public function mostrarInfo(){
        return "Empleado: " . $this->nombre . "<br>" .
        " - Departamento: " . $this->departamento . "<br>" . 
        " - Salario: " . $this->salario;
    }
}

// COMENZAMOS SEGUNDA PARTE
//==================================================
/* Luego, crea una clase Empresa que contenga un array de empleados. 
Añade métodos para:

Agregar un empleado.

Mostrar los empleados de un departamento específico.

Calcular el salario promedio de los empleados
*/

class Empresa {
    private $empleados = [];

    public function agregarEmpleado($empleado) {
       $this->empleados[] = $empleado;
       return "Empleado " . $empleado->getNombre() . " agregado a la empresa."; 
    }

    public function mostrarPorDepartamento($departamento) {
        $resultado = "Empleado del departamento " . $departamento . "<br>";
        $encontrados = false;

        foreach ($this->empleados as $empleado) {
            if ($empleado->getDepartamento() == $departamento) {
            $resultado = $resultado . "- " . $empleado->getNombre() . " (" . $empleado->getSalario() . ")<br>";
            $encontrados = true;
        }
    }

    if ($encontrados == false) {
        return "No hay empleados en el departamento " . $departamento . ".";
        }

        return $resultado;

    }

    public function calcularSalarioPromedio() {
        $totalEmpleados = count($this->empleados);

        if ($totalEmpleados == 0) {
            return "no hay empleados para calcular el promedio.";
        }

        $sumaSalarios = 0;
        foreach ($this->empleados as $empleado) {
            $sumaSalarios = $sumaSalarios + $empleado->getSalario();
        }

        $promedio = $sumaSalarios / $totalEmpleados;
        return "El salario promedio es: " . $promedio;
    }
/*---------------PARA MOSTRAR TODOS---------------------------------*/

    public function mostrarTodos() {

        if (count($this->empleados) == 0) {
            return "No hay empleados en la empresa.";
        }

        $resultado = "todos los empleados de la empresa";
        foreach ($this->empleados as $empleado) {
            $resultado = $resultado 
            . "<br><b>Nombre</b>: " . $empleado->getNombre() ." - "
            . "<b>Departamento:</b>: " .$empleado->getDepartamento() ." - "
            . "<b>Salario: </b>" . $empleado->getSalario();
        }

        return $resultado;
    } 
/*-------------------------------------------------------------*/

}


// --- Todo lo que se muestra por pantalla va al final ---

$emp1 = new Empleado("Ana", 1500, "Ventas");
$emp2 = new Empleado("Luis", 2000, "Ventas");
$emp3 = new Empleado("Marta", 2500, "IT");
$emp4 = new Empleado("José", 1200, "Atención al cliente");

$empresa = new Empresa();

echo $empresa->agregarEmpleado($emp1) . "<br>";
echo $empresa->agregarEmpleado($emp2) . "<br>";
echo $empresa->agregarEmpleado($emp3) . "<br>";
echo $empresa->agregarEmpleado($emp4) . "<br>";
echo "<br>";

echo $empresa->mostrarTodos() . "<br><br>"; //para MOSTRAR TODOS Método MostrarTodos()

echo $empresa->mostrarPorDepartamento("Ventas") . "<br>";
echo $empresa->mostrarPorDepartamento("IT") . "<br>";
echo $empresa->mostrarPorDepartamento("Atención al cliente") . "<br>";
echo $empresa->calcularSalarioPromedio();

echo "<p>====================</p>";

echo $emp1->mostrarInfo() . "<br>";
echo $emp1->aumentarSalario(15) . "<br><br>";
echo $emp1->mostrarInfo();

