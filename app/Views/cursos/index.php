<!DOCTYPE html>
<html>
<head>
    <title>Lista de Alumnos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">

</head>
<body>
    <div class="container">
    <h4><?php echo $titulo ?></h4>
	<a href="<?= base_url('cursos/delete/' . $curso['curso']) ?>" 
   onclick="return confirm('¿Estás seguro de que deseas eliminar este curso?')" 
   class="btn red btn-small">
   🗑 Eliminar
	</a>
	<a class="btn waves-effect" href="<?= site_url('cursos/create') ?>">➕ Nuevo Curso</a>
	
	
	<?php if (session()->getFlashdata('success')): ?>
		<div class="card-panel green lighten-4 green-text text-darken-4">
			<?= session()->getFlashdata('success') ?>
		</div>
	<?php endif; ?>

	<?php if (session()->getFlashdata('error')): ?>
		<div class="card-panel red lighten-4 red-text text-darken-4">
			<?= session()->getFlashdata('error') ?>
		</div>
	<?php endif; ?>

	
	
    <table class="striped highlight responsive-table">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Profesor</th>
            <th>Inactivo</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($cursos as $row): ?>
        <tr>
            <td><?= $row['curso'] ?></td>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['profesor'] ?></td>
            <td><?= $row['inactivo'] ? 'Sí' : 'No' ?></td>	
			<td>
				<a class="btn-small blue" href="<?= site_url('cursos/edit/' . $row['curso']) ?>">✏️ Editar</a>
				<a class="btn-small red" href="<?= site_url('cursos/delete/' . $row['curso']) ?>" onclick="return confirm('¿Seguro que quieres eliminar el curso <?= $row['nombre'] ?>?')">🗑️ Eliminar</a>
			</td>

        </tr>
        <?php endforeach; ?>
    </table>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>
