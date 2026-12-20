<?php
/*
ENUNCIADO
7. Sistema de Gestión de Cuentas Bancarias

Crea una clase CuentaBancaria con propiedades como
titular, saldo y métodos para:

    Depositar dinero.

    Retirar dinero (solo si hay suficiente saldo).

    Mostrar el saldo.

Implementa una clase Banco que contenga un array de cuentas y métodos para:

    Crear cuentas nuevas.

    Transferir dinero entre cuentas.

    Mostrar todas las cuentas con saldo menor a un monto dado.
*/

class CuentaBancaria {
    public $titular;
    private $saldo; // Privado: solo se lee o modifica desde dentro o vía getters/setters/métodos

    public function __construct($titular, $saldo) {
        // En un constructor no se usa "return false" para cancelar la instancia;
        // si los datos no son válidos, dejamos valores base seguros.
        if (trim($titular) === "" || $saldo < 0) {
            $this->titular = "Sin titular";
            $this->saldo = 0;
            return;
        }

        $this->titular = $titular;
        $this->saldo = $saldo;
    }

    // Getter: permite leer $saldo desde fuera de la clase (ej. en Banco)
    public function getSaldo() {
        return $this->saldo;
    }

    // Setter: permite actualizar $saldo validando que no sea negativo
    public function setSaldo($nuevoSaldo) {
        if ($nuevoSaldo < 0) {
            return false;
        }

        $this->saldo = $nuevoSaldo;
        return true;
    }

    // Depositar dinero (solo cantidades positivas)
    public function ingresar($dinero) {
        if ($dinero <= 0) {
            return false;
        }

        $this->saldo = $this->saldo + $dinero;
        return true;
    }

    // Retirar dinero (solo si hay cantidad positiva y saldo suficiente)
    public function retirar($dinero) {
        if ($dinero <= 0 || $dinero > $this->saldo) {
            return false;
        }

        $this->saldo = $this->saldo - $dinero;
        return true;
    }

    // Muestra el saldo con el mismo texto de referencia de clase
    public function mostrarSaldo() {
        echo "El saldo de la cuenta de titular " . $this->titular . " es " . $this->saldo . "<br>";
    }
}

class Banco {
    public $cuentas = [];

    // Añadir una cuenta al array del banco
    public function addCuenta($cuenta) {
        $this->cuentas[] = $cuenta;
    }

    // Ayudante interno para buscar una cuenta por titular sin depender de índices originales
    private function buscarCuenta($titular) {
        $encontradas = array_values(array_filter(
            $this->cuentas,
            fn($item) => $item->titular === $titular
        ));

        return $encontradas[0] ?? null;
    }

    // Transferir dinero entre dos titulares usando getters/setters
    public function transferir($titular1, $titular2, $cantidad) {
        $cuentaEmisora = $this->buscarCuenta($titular1);
        $cuentaReceptora = $this->buscarCuenta($titular2);

        if ($cuentaEmisora === null || $cuentaReceptora === null) {
            echo "No se ha podido realizar la transferencia: cuenta no encontrada.<br>";
            return false;
        }

        if ($cantidad <= 0 || $cuentaEmisora->getSaldo() < $cantidad) {
            echo "No se ha podido realizar la transferencia: saldo insuficiente o importe no válido.<br>";
            return false;
        }

        echo "ANTES:<br>";
        $cuentaEmisora->mostrarSaldo();
        $cuentaReceptora->mostrarSaldo();

        // Actualizamos saldos
        $cuentaEmisora->setSaldo($cuentaEmisora->getSaldo() - $cantidad . " €");
        $cuentaReceptora->setSaldo($cuentaReceptora->getSaldo() + $cantidad . " €");

        echo "<br>DESPUÉS:<br>";
        echo "La cuenta de " . $titular1 . " ha enviado " . $cantidad . " € a la cuenta de " . $titular2 . "<br>";
        $cuentaEmisora->mostrarSaldo();
        $cuentaReceptora->mostrarSaldo();

        return true;
    }

    // Mostrar cuentas cuyo saldo sea menor que $cantidad
    public function filtrado($cantidad) {
        echo "<br>FILTRO (saldo menor a " . $cantidad . " €):<br>";

        $cuentasFiltradas = array_filter(
            $this->cuentas,
            fn($cuenta) => $cuenta->getSaldo() < $cantidad
        );

        foreach ($cuentasFiltradas as $cuenta) {
            $cuenta->mostrarSaldo();
        }
    }
}

// --- Pruebas ---
$banco = new Banco();

$cuenta1 = new CuentaBancaria("Paco", 1000);
$cuenta2 = new CuentaBancaria("Dani", 500);

$banco->addCuenta($cuenta1);
$banco->addCuenta($cuenta2);

$cuenta1->mostrarSaldo();
$cuenta2->mostrarSaldo();
echo "<br>";
$banco->transferir("Dani", "Paco", 100);
$banco->filtrado(800);