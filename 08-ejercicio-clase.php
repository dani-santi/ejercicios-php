<?php

// un personaje puede atacar si tiene al menos 20 de energia


class Personaje{
    public $nombre;
    public $tipo;

    private $vida = 100;
    private $energia = 100;
    private $nivel = 1;
    private $experiencia = 0;

    public function recibirDanio($cantidad){
        if($cantidad <= 0){
            echo "Parámetro inválido.<br>";
        }
        else{
            $this->vida = $this->vida - $cantidad;
        }
        if($this->vida < 0){
            $this->vida = 0;
        }
    }

    public function curar($cantidad){
        if($this->estarVivo()){
            if($cantidad < 0){
                echo "Parámetro no válido<br>";
            }
            else{
                $this->vida = $this->vida + $cantidad;
            }
            if($this->vida > 100){
                $this->vida = 100;
            }
        }
        else{
            echo "El personaje está criando malvas<br>";
        }
    }

    public function atacar(){
        if($this->estarVivo() AND $this->energia > 20){
            $this->energia = $this->energia - 20;
        }
        elseif($this->energia <= 20){
            echo "El personaje está debilucho<br>";
        }
        else{
            echo "Está descansando para siempre<br>";
        }
    }

    public function descansar(){
        $this->energia = $this->energia + 30; 
        if($this->energia > 100){
            $this->energia = 100;
        }
    }

    public function ganarExperiencia($cantidad){
        if($cantidad < 0){
            echo "Parámetro no válido<br>";
        }
        else{
            $this->experiencia = $this->experiencia + $cantidad;
        }
        /*if($this->experiencia >= 100){
            $incremento_nivel = floor($this->experiencia / 100);
            $this->nivel = $this->nivel + $incremento_nivel;
            $this->experiencia = $this->experiencia % 100;
        }*/
        while($this->experiencia >= 100){
            $this->nivel++;
            $this->experiencia = $this->experiencia - 100;
        }
    }

    public function estarVivo(){
        if($this->vida > 0){
            return true;
        }
        else{
            return false;
        }
        //return $this->vida > 0 ? true: false;
    }

    public function mostrarInfo(){
        echo "Nombre: " . $this->nombre."<br>";
        echo "Tipo: " . $this->tipo."<br>";
        echo "Vida: " . $this->vida."<br>";
        echo "Energia: " . $this->energia."<br>";
        echo "Nivel: " . $this->nivel."<br>";
        echo "Experiencia: " . $this->experiencia."<br>";
        echo "==============================================<br>";
        

    }

}

$p1 = new Personaje();
$p1->nombre = "Spiderman";
$p1->tipo = "Héroe Marvel";

echo "<h3>Estado inicial</h3>";
$p1->mostrarInfo();

echo "<h3>Tras atacar dos veces y recibir daño</h3>";
$p1->atacar();
$p1->atacar();
$p1->recibirDanio(50);
$p1->mostrarInfo();

echo "<h3>Tras descansar, curarse y ganar experiencia</h3>";
$p1->descansar();
$p1->curar(30);
$p1->ganarExperiencia(150);
$p1->mostrarInfo();