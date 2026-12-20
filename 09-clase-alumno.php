// class Alumno con nombre y nota (privados)

// Constructor

// Método aprobado()

<?php
// class Alumno con nombre y nota (privados)
// Constructor
// Método aprobado()

class Alumno {
    private $nombre;
    private $nota;

    public function __construct($nombre, $nota){
        $this->nombre = $nombre;
        $this->nota = $nota;
    }

    public function aprobado(){
        if($this->nota >= 5){
            echo "El alumno " . $this->nombre . " está aprobado";
        }
        else{
            echo "El alumno " . $this->nombre . " no está aprobado";
        }
    }
}

$a = new Alumno("Paco", 2.6);
$a->aprobado();