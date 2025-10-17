<?php


class MemoriaDB {
    public static $autores = [];
    public static $categorias = [];
    public static $libros = [];
    public static $prestamos = [];

   
    public static function init() {
        // Usamos los IDs como claves para facilitar la búsqueda
        self::$autores = [
            1 => ['id' => 1, 'nombre' => 'Gabriel', 'apellido' => 'García Márquez'],
            2 => ['id' => 2, 'nombre' => 'Isabel', 'apellido' => 'Allende'],
            3 => ['id' => 3, 'nombre' => 'Mario', 'apellido' => 'Vargas Llosa'],
        ];

        self::$categorias = [
            1 => ['id' => 1, 'nombre' => 'Novela'],
            2 => ['id' => 2, 'nombre' => 'Fantasía'],
            3 => ['id' => 3, 'nombre' => 'Programación'],
        ];
        
        self::$libros = [
            1 => ['id' => 1, 'titulo' => 'Cien años de soledad', 'autor_id' => 1, 'categoria_id' => 1, 'estado' => 'disponible'],
            2 => ['id' => 2, 'titulo' => 'La casa de los espíritus', 'autor_id' => 2, 'categoria_id' => 1, 'estado' => 'disponible'],
            3 => ['id' => 3, 'titulo' => 'El código limpio', 'autor_id' => 1, 'categoria_id' => 3, 'estado' => 'prestado'],
            4 => ['id' => 4, 'titulo' => 'La ciudad y los perros', 'autor_id' => 3, 'categoria_id' => 1, 'estado' => 'disponible'],
        ];

        self::$prestamos = [
            1 => ['id' => 1, 'libro_id' => 3, 'fecha_prestamo' => '2025-10-01', 'fecha_devolucion' => null],
        ];
    }
}