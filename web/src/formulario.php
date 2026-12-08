<?php
// Formulario común para crear y editar. Espera $p (datos) y $accion (URL destino).
?>
<form method="post" action="<?= e($accion) ?>" class="ficha">
  <?php if (!empty($p['id'])): ?>
    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
  <?php endif; ?>

  <label>Nombre
    <input name="nombre" required maxlength="60" value="<?= e($p['nombre'] ?? '') ?>">
  </label>

  <label>Raza
    <select name="raza">
      <?php foreach (RAZAS as $r): ?>
        <option <?= ($p['raza'] ?? '') === $r ? 'selected' : '' ?>><?= $r ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  <label>Hogar
    <input name="hogar" required maxlength="80" value="<?= e($p['hogar'] ?? '') ?>">
  </label>

  <label>Arma
    <input name="arma" maxlength="60" value="<?= e($p['arma'] ?? '') ?>">
  </label>

  <label class="check">
    <input type="checkbox" name="porta_anillo" value="1" <?= !empty($p['porta_anillo']) ? 'checked' : '' ?>>
    Porta el Anillo Único 💍
  </label>

  <div class="botones">
    <button class="boton">Guardar</button>
    <a href="index.php">Cancelar</a>
  </div>
</form>
