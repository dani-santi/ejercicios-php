<?php
class Producto {
    public string $nombre = 'Cuaderno';
    public int $precioCentimos = 500;

    public function descripcion(): string {
        return $this->nombre . ': ' . $this->precioCentimos . ' céntimos';
    }
}
$cuaderno = new Producto();
echo $cuaderno->descripcion() . PHP_EOL ."<br>";
$cuaderno->precioCentimos = -100;
echo $cuaderno->descripcion() . PHP_EOL;
?>