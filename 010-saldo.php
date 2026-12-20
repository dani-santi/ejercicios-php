<?php
// class Cuenta con saldo privado (inicial 1000 céntimos)
// Constructor
// Métodos ingresar(), retirar() y mostrarSaldo()

class Cuenta {
    private $saldo;

    public function __construct($saldoInicial = 1000){
        $this->saldo = $saldoInicial;
    }

    public function ingresar($cantidad){
        if($cantidad > 0){
            $this->saldo = $this->saldo + $cantidad;
            return "Ingresar " . $cantidad . ": es correcto";
        }
        else{
            return "Ingresar " . $cantidad . ": no se puede";
        }
    }

    public function retirar($cantidad){
        if($cantidad > 0 && $cantidad <= $this->saldo){
            $this->saldo = $this->saldo - $cantidad;
            return "Retirar " . $cantidad . ": es correcto";
        }
        else{
            return "Retirar " . $cantidad . ": no se puede";
        }
    }

    public function mostrarSaldo(){
        return "Saldo final: " . $this->saldo . " céntimos";
    }
}

// --- Todo lo que se muestra por pantalla va al final, sin if/else ---
$cuenta = new Cuenta(1000);

echo $cuenta->retirar(200) . "<br>";
echo $cuenta->retirar(900) . "<br>";
echo $cuenta->ingresar(-100) . "<br>";
echo $cuenta->mostrarSaldo();