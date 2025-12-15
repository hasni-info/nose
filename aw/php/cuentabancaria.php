<?php
//Crear una cuenta bancaria
//Debe tener los siguientes atributos:
//numeroCuenta, nombrePropietario, saldo y entidad
//Debe tener los siguientes métodos:
//retirarSaldo, que disminuya el saldo en una cantidad SIEMPRE QUE HAYA SUFICIENTE SALDO
//y aumentarSaldo, que aumente el saldo en una cantidad

class CuentaBancaria{
    public $numeroCuenta;
    public $nombrePropietario;
    public $saldo;
    public $entidad;

    public function __construct($numeroCuenta, $nombrePropietario, $saldo, $entidad){
        $this->numeroCuenta = $numeroCuenta;
        $this->nombrePropietario = $nombrePropietario;
        $this->saldo = $saldo;
        $this->entidad = $entidad;
    }
    public function retirarSaldo($num){
        if($this->saldo -= $num)
            $this->saldo -= $num;
    } else 
        echo "saldo insuficiente para realizar el retiro.";
        
    public function aumentarSaldo($meter){
        $this->saldo += $meter;
    }
}
$CuentaBancaria = new CuentaBancaria("33", "Hasni", "500", "nose");
    echo $CuentaBancaria->numeroCuenta . " ";
    echo $CuentaBancaria->nombrePropietario . " ";
    echo $CuentaBancaria ->entidad . " ";
    $CuentaBancaria->retirarSaldo(40);
    $CuentaBancaria->aumentarSaldo(40);
    echo $CuentaBancaria->saldo . " ";

