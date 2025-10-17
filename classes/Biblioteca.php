<?php


class Biblioteca {
    
    public function __construct() {
      
    }

  
    public function agregarLibro(Libro $libro) {
        // Generamos un nuevo ID autoincremental
        $newId = count(MemoriaDB::$libros) + 1;

        $nuevoLibro = [
            'id' => $newId,
            'titulo' => $libro->getTitulo(),
            'autor_id' => $libro->getAutorId(),
            'categoria_id' => $libro->getCategoriaId(),
            'estado' => $libro->getEstado()
        ];
        
        MemoriaDB::$libros[$newId] = $nuevoLibro;
        
        return true;
    }

    /*Busca libros iterando sobre los arreglos.*/
    public function buscarLibros($termino, $tipo = 'titulo') {
        $resultados = [];
        $termino = strtolower($termino);

        foreach (MemoriaDB::$libros as $libro) {
            $match = false;
            
            switch ($tipo) {
                case 'autor':
                    $autor = MemoriaDB::$autores[$libro['autor_id']];
                    $nombreCompleto = strtolower($autor['nombre'] . ' ' . $autor['apellido']);
                    if (strpos($nombreCompleto, $termino) !== false) {
                        $match = true;
                    }
                    break;
                case 'categoria':
                    $categoria = MemoriaDB::$categorias[$libro['categoria_id']];
                    if (strpos(strtolower($categoria['nombre']), $termino) !== false) {
                        $match = true;
                    }
                    break;
                case 'titulo':
                default:
                    if (strpos(strtolower($libro['titulo']), $termino) !== false) {
                        $match = true;
                    }
                    break;
            }

            if ($match) {
                // Componemos el resultado "uniendo" los datos de los arreglos
                $autor = MemoriaDB::$autores[$libro['autor_id']];
                $categoria = MemoriaDB::$categorias[$libro['categoria_id']];
                
                $resultados[] = [
                    'id' => $libro['id'],
                    'titulo' => $libro['titulo'],
                    'estado' => $libro['estado'],
                    'autor_nombre' => $autor['nombre'],
                    'autor_apellido' => $autor['apellido'],
                    'categoria_nombre' => $categoria['nombre']
                ];
            }
        }
        
        return $resultados;
    }

    /**
     * Gestiona el préstamo de un libro.
     *  int $libro_id El ID del libro a prestar.
     * return bool True si el préstamo fue exitoso, False en caso contrario.
     */
    public function prestarLibro($libro_id) {
        // Verificar si el libro existe y está disponible
        if (!isset(MemoriaDB::$libros[$libro_id])) {
            echo "Error: El libro no existe.";
            return false;
        }

        if (MemoriaDB::$libros[$libro_id]['estado'] !== 'disponible') {
            echo "Error: El libro no está disponible para préstamo.";
            return false;
        }

        // Actualizar el estado del libro a 'prestado'
        MemoriaDB::$libros[$libro_id]['estado'] = 'prestado';

        //  Registrar en el arreglo de préstamos
        $newPrestamoId = count(MemoriaDB::$prestamos) + 1;
        MemoriaDB::$prestamos[$newPrestamoId] = [
            'id' => $newPrestamoId,
            'libro_id' => $libro_id,
            'fecha_prestamo' => date('Y-m-d'), // Fecha actual
            'fecha_devolucion' => null
        ];

        return true;
    }
}