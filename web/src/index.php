<?php
// READ: lista de personajes
require 'db.php';
cabecera('Compañía');

try {
    $filas = conectar()->query('SELECT * FROM personajes ORDER BY id')->fetchAll();
} catch (PDOException $ex) {
    echo '<p class="error">No se puede conectar con la base de datos: ' . e($ex->getMessage()) . '</p>';
    pie();
    exit;
}
?>
<div class="barra">
  <h2>Miembros registrados (<?= count($filas) ?>)</h2>
  <a class="boton" href="crear.php">+ Añadir personaje</a>
</div>

<?php if (isset($_GET['ok'])): ?>
  <p class="aviso"><?= e($_GET['ok']) ?></p>
<?php endif; ?>

<table>
  <tr><th>#</th><th>Nombre</th><th>Raza</th><th>Hogar</th><th>Arma</th><th>Anillo</th><th>Acciones</th></tr>
  <?php foreach ($filas as $p): ?>
  <tr>
    <td><?= $p['id'] ?></td>
    <td><?= e($p['nombre']) ?></td>
    <td><span class="raza <?= strtolower(e($p['raza'])) ?>"><?= e($p['raza']) ?></span></td>
    <td><?= e($p['hogar']) ?></td>
    <td><?= e($p['arma']) ?></td>
    <td><?= $p['porta_anillo'] ? '💍' : '' ?></td>
    <td class="acciones">
      <a href="editar.php?id=<?= $p['id'] ?>">Editar</a>
      <form method="post" action="borrar.php" onsubmit="return confirm('¿Expulsar a <?= e(addslashes($p['nombre'])) ?> de la Compañía?');">
        <input type="hidden" name="id" value="<?= $p['id'] ?>">
        <button class="peligro">Borrar</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<?php pie();
