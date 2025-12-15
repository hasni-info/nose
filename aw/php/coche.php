<?php
class Coche{

    public $modelo;
    private $matricula;
    public $marca;
    public $color;
    public $velocidad = 0;

    public function __construct($modelo, $matricula, $marca, $color){
        $this->modelo = $modelo;
        $this->matricula = $matricula;
        $this->marca = $marca;
        $this->color = $color;   
    }

    public function acelerar(){
        $this->velocidad += 10;
    }
    public function frenar(){
        $this->velocidad -= 10;
    }
    public function aumentarVel($vel){
        $this->velocidad += $vel;
    }
    public function reducirVel($vel){
        $this->velocidad -= $vel;
    }
}

    $coche1 = new Coche("Serie 1" , "6578ABC" , "BMW" , "Rojo");
    echo $coche1->modelo;
    echo $coche1->color;
    $coche1->acelerar();
    $coche1->aumentarVel(40);
    echo $coche1->velocidad;
    



