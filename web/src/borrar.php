<?php
// DELETE: solo por POST (un enlace GET podría borrar sin querer)
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    conectar()->prepare('DELETE FROM personajes WHERE id = ?')->execute([(int)$_POST['id']]);
    header('Location: index.php?ok=' . urlencode('Personaje expulsado de la Compañía'));
} else {
    header('Location: index.php');
}
exit;
