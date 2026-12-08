<?php
// CREATE: muestra el formulario (GET) o inserta el personaje (POST)
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raza = in_array($_POST['raza'] ?? '', RAZAS, true) ? $_POST['raza'] : 'Hobbit';
    $sql  = 'INSERT INTO personajes (nombre, raza, hogar, arma, porta_anillo) VALUES (?, ?, ?, ?, ?)';
    conectar()->prepare($sql)->execute([
        trim($_POST['nombre']), $raza, trim($_POST['hogar']),
        trim($_POST['arma'] ?? ''), isset($_POST['porta_anillo']) ? 1 : 0,
    ]);
    header('Location: index.php?ok=' . urlencode('Personaje añadido a la Compañía'));
    exit;
}

cabecera('Nuevo personaje');
echo '<h2>Nuevo miembro de la Compañía</h2>';
$p = [];
$accion = 'crear.php';
require 'formulario.php';
pie();
