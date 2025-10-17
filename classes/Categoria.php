<?php


class Categoria {
    private $id;
    private $nombre;

    public function __construct($nombre) {
        $this->nombre = $nombre;
    }

    // --- Getters ---
    public function getId() { 
        return $this->id; 
    }
    
    public function getNombre() { 
        return $this->nombre; 
    }
    
    public function setId($id) {
        $this->id = $id;
    }
}