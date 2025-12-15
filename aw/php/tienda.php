<?php

class Tienda {
    public $productos = [];
    public $empleados = [];
    public $nombre;
    public $dinero;

    public function __construct($nombre, $dineroInicial) {
        $this->nombre = $nombre;
        $this->dinero = $dineroInicial;
    }

    // Método para buscar un producto
    public function buscarProducto($producto) {
        for($i = 0; $i < count($this->productos); $i++) {
            if($this->productos[$i] === $producto) {
                return "El producto '$producto' existe";
            }
        }
        return "El producto '$producto' no existe"; // Si no se encontró el producto
    }

    // Método para buscar un empleado
    public function buscarEmpleado($empleado) {
        for($i = 0; $i < count($this->empleados); $i++) {
            if($this->empleados[$i] === $empleado) {
                return "El empleado '$empleado' existe";
            }
        }
        return "El empleado '$empleado' no existe"; // Si no se encontró el empleado
    }

    // Método para añadir o restar dinero
    public function modificarDinero($cantidad) {
        $this->dinero += $cantidad; // Si es positivo, se añade dinero; si es negativo, se resta
        return "El dinero actual de la tienda es: " . $this->dinero;
    }
}

// Ejemplo de uso:
$miTienda = new Tienda("La Tienda de Juan", 1000);
$miTienda->productos = ["leche", "pan", "arroz"];
$miTienda->empleados = ["Juan", "Maria", "Carlos"];

echo $miTienda->buscarProducto("pan");
echo "\n";
echo $miTienda->buscarEmpleado("Maria");
echo "\n";
echo $miTienda->modificarDinero(500);
echo "\n";
echo $miTienda->modificarDinero(-200);
