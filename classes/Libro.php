<?php

class Libro {
    private $id;
    private $titulo;
    private $autor_id;
    private $categoria_id;
    private $estado; // 'disponible' o 'prestado'

    public function __construct($titulo, $autor_id, $categoria_id) {
        $this->titulo = $titulo;
        $this->autor_id = $autor_id;
        $this->categoria_id = $categoria_id;
        $this->estado = 'disponible'; // Por defecto, un libro nuevo está disponible
    }

    // --- Getters ---
    public function getId() { 
        return $this->id; 
    }

    public function getTitulo() { 
        return $this->titulo; 
    }

    public function getAutorId() { 
        return $this->autor_id; 
    }

    public function getCategoriaId() { 
        return $this->categoria_id; 
    }
    
    public function getEstado() { 
        return $this->estado; 
    }

    // --- Setters (para modificar valores) ---
    public function setEstado($estado) {
        // Validación para asegurar que el estado sea uno de los permitidos
        if ($estado === 'disponible' || $estado === 'prestado') {
            $this->estado = $estado;
        }
    }
    
    public function setId($id) {
        $this->id = $id;
    }
}