<?php


class Autor {
    private $id;
    private $nombre;
    private $apellido;

    /**
     * El constructor crea un nuevo objeto Autor.
     * El ID se asignará cuando se guarde en la "base de datos".
     */
    public function __construct($nombre, $apellido) {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
    }

    // --- Getters (para obtener los valores) ---
    public function getId() { 
        return $this->id; 
    }
    
    public function getNombre() { 
        return $this->nombre; 
    }

    public function getApellido() { 
        return $this->apellido; 
    }

    /**
     * Aunque el ID no se establece en el constructor,
     * necesitamos una forma de asignarlo cuando se añade al MemoriaDB.
     */
    public function setId($id) {
        $this->id = $id;
    }
}