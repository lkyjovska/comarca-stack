<?php
// UPDATE: carga el personaje (GET) o guarda los cambios (POST)
require 'db.php';
$pdo = conectar();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raza = in_array($_POST['raza'] ?? '', RAZAS, true) ? $_POST['raza'] : 'Hobbit';
    $sql  = 'UPDATE personajes SET nombre=?, raza=?, hogar=?, arma=?, porta_anillo=? WHERE id=?';
    $pdo->prepare($sql)->execute([
        trim($_POST['nombre']), $raza, trim($_POST['hogar']),
        trim($_POST['arma'] ?? ''), isset($_POST['porta_anillo']) ? 1 : 0,
        (int)$_POST['id'],
    ]);
    header('Location: index.php?ok=' . urlencode('Personaje actualizado'));
    exit;
}

$st = $pdo->prepare('SELECT * FROM personajes WHERE id = ?');
$st->execute([(int)($_GET['id'] ?? 0)]);
$p = $st->fetch();
if (!$p) {
    header('Location: index.php?ok=' . urlencode('Ese personaje no existe'));
    exit;
}

cabecera('Editar');
echo '<h2>Editar a ' . e($p['nombre']) . '</h2>';
$accion = 'editar.php';
require 'formulario.php';
pie();
