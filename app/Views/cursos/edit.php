<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container">
  <h5>Editar Curso</h5>

  <form action="<?= base_url('cursos/update/' . $curso['curso']) ?>" method="post">
    <div class="input-field">
      <input type="text" name="nombre" value="<?= esc($curso['nombre']) ?>" required>
      <label class="active">Nombre del Curso</label>
    </div>

    <div class="input-field">
      <input type="text" name="profesor" value="<?= esc($curso['profesor']) ?>" required>
      <label class="active">Profesor</label>
    </div>

    <div class="input-field">
      <select name="inactivo">
        <option value="0" <?= $curso['inactivo'] == 0 ? 'selected' : '' ?>>Activo</option>
        <option value="1" <?= $curso['inactivo'] == 1 ? 'selected' : '' ?>>Inactivo</option>
      </select>
      <label>Estado</label>
    </div>

    <button class="btn green">Actualizar</button>
    <a href="<?= base_url('cursos') ?>" class="btn grey">Cancelar</a>
  </form>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    var elems = document.querySelectorAll('select');
    M.FormSelect.init(elems);
  });
</script>

<?= $this->endSection() ?>
