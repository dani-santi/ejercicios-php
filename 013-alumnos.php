
<?php
/*
### 4. **Sistema de Calificaciones**



Crea una clase `Alumno` con propiedades como `nombre`, `calificaciones` (un array) y métodos para:

- Agregar calificaciones.

- Calcular el promedio de las calificaciones.

- Mostrar si el alumno ha aprobado (promedio >= 6).



Crea una clase `Curso` que contenga un array de alumnos y métodos para:

- Agregar alumnos.

- Mostrar el número de alumnos aprobados.

*/
?>

<?php
class Alumno {
    public $nombre;
    public $calificaciones = [];

    public function __construct($nombre, $calificaciones = []) {
        $this->nombre = $nombre;
        $this->calificaciones = $calificaciones;
    }

    public function agregarCalificacion($nota) {
        $this->calificaciones[] = $nota;
        return "Calificación: " .$nota . "agregada a: " . $this->nombre;
    }

// Aquí irán los otros dos métodos de Alumno:
// - calcularPromedio()
    public function calcularPromedio () {
        if (count($this->calificaciones) === 0) {
        return 0;
    }

    $suma = 0;
        foreach ($this->calificaciones as $nota) {
        $suma = $suma + $nota;
    }

        return $suma / count($this->calificaciones);
}

 // - estaAprobado() (o mostrar si ha aprobado)
    public function estarAprobado () {
        return $this->calcularPromedio() >= 6; //reutilizamos metodo calcularPromedio ()
    }

} // <-- Aquí se cierra la clase Alumno

class Curso {
    public $alumnos = [];

    public function agregarAlumno($alumno) {
        $this->alumnos[] = $alumno;
        return "Alumno: " . $alumno->nombre . " " . "añadido al curso";
    }

    public function contarAprobados() {
        $aprobados = 0;
        foreach ($this->alumnos as $alumno) {
            if ($alumno->estarAprobado()) { //reutilizamos metodo estarAprobado ()
                $aprobados++;
            }
        }

        return $aprobados;
    }

}

// Pruebas con echo fuera de las clases
$alumno = new Alumno("Lucía", [8, 7]);
$alumno2 = new Alumno("Marcos", [4, 5]);

$curso = new Curso();

echo "<pre>";
echo $alumno->agregarCalificacion(8) . "\n";
echo $alumno->agregarCalificacion(5) . "\n";
print_r($alumno->calificaciones);

$promedioLucia = $alumno->calcularPromedio();
echo "Promedio de: " . $alumno->nombre . ": " . $promedioLucia . "\n";
echo "Estado de: " . $alumno->nombre . ": " . ($alumno->estarAprobado() ? "Aprobado" : "Suspenso") . "\n\n";

echo "Promedio de: " . $alumno2->nombre . ": " . $alumno2->calcularPromedio() . "\n";
echo "Estado de: " . $alumno2->nombre . ": " . ($alumno2->estarAprobado() ? "Aprobado" : "Suspenso") . "\n\n";

echo $curso->agregarAlumno($alumno) . "\n";
echo $curso->agregarAlumno($alumno2) . "\n";
echo "Total de alumnos aprobados: " . $curso->contarAprobados() . "\n";
echo "</pre>"

?>;