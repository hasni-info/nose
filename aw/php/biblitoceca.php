<?php
//crear clase Libro con:
//Titulo, Autor, Año y un boolean llamado "Disponible" 
//Constructor
//Métodos llamados "prestar", "devolver", estaDisponible, getTitulo y mostrarInfo

class Libro{
    public $titulo;
    public $autor;
    public $año;
    public $disponible;

    public function __construct($titulo, $autor, $año, $disponible) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->año = $año;
        $this->disponible = $disponible;
    }

    //metodo de prestacion
    public function prestar(){
    if ($this->disponible){
        echo "Es disponible el libro";
    }else{
        echo "El libro no es disponible";
    }
    }

    //metodo de devolver
    public function devolver(){
        if (!$this->disponible){
            $this->disponible = true;
            echo "Devuelto";
        }else{
            echo "";
        }
        }

    //metodo estaDisponible
    public function estaDisponible(){
        if ($this->disponible){
            echo "si";
        }else{
            echo "no";
        }
        }
        
}


 
