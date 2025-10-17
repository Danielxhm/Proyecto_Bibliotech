<?php
// public/index.php

// Autocarga de clases
spl_autoload_register(function ($class_name) {
    include '../classes/' . $class_name . '.php';
});

header('Content-Type: text/html; charset=utf-8');

echo "<h1> Sistema de Gestión de Biblioteca</h1>";

//"base de datos" en MemoriaDB con datos de ejemplo
MemoriaDB::init();

$biblioteca = new Biblioteca();


echo "<h2>Búsqueda de Libros por autor 'garcía'</h2>";
$librosEncontrados = $biblioteca->buscarLibros('garcía', 'autor');

if ($librosEncontrados) {
    echo "<ul>";
    foreach ($librosEncontrados as $libro) {
        echo "<li>" . htmlspecialchars($libro['titulo']) .
             " por " . htmlspecialchars($libro['autor_nombre'] . ' ' . $libro['autor_apellido']) .
             " - <strong>Estado: " . htmlspecialchars($libro['estado']) . "</strong></li>";
    }
    echo "</ul>";
} else {
    echo "<p>No se encontraron libros con ese criterio.</p>";
}

echo "<hr>";

// --- EJEMPLO DE PRESTAMO ---
$idLibroAPrestar = 4; // Intentemos prestar 'La ciudad y los perros' (ID 4)
echo "<h2>Intentando prestar el libro con ID: $idLibroAPrestar</h2>";

// Verificar el nuevo estado del libro
echo "<h3>Verificando estado:</h3>";
echo "<pre>";
print_r(MemoriaDB::$libros[$idLibroAPrestar]);
echo "</pre>";
if ($biblioteca->prestarLibro($idLibroAPrestar)) {
    echo "<p style='color:green;'>Préstamo realizado con éxito para el libro ID $idLibroAPrestar.</p>";
} else {
    echo "<p style='color:red;'>No se pudo realizar el préstamo para el libro ID $idLibroAPrestar.</p>";
}

echo "<h2>Intentando prestar el libro nuevamente con ID: $idLibroAPrestar</h2>";

if ($biblioteca->prestarLibro($idLibroAPrestar)) {
    echo "<p style='color:green;'>Préstamo realizado con éxito para el libro ID $idLibroAPrestar.</p>";
} else {
    echo "<p style='color:red;'>No se pudo realizar el préstamo para el libro ID $idLibroAPrestar.</p>";
}

// Verificar el nuevo estado del libro
echo "<h3>Verificando nuevo estado:</h3>";
echo "<pre>";
print_r(MemoriaDB::$libros[$idLibroAPrestar]);
echo "</pre>";

echo "<hr>";

echo "<h2>DUMP de todos los libros en memoria:</h2>";
echo "<h3>Libros:</h3><pre>";
print_r(MemoriaDB::$libros);
echo "</pre>";

echo "<h3>Préstamos:</h3><pre>";
print_r(MemoriaDB::$prestamos);
echo "</pre>";