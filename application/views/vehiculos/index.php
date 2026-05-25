<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Gestión de Flota - Vehículos</title>
</head>

<body>
    <div class="container mt-4">
        <h2>Lista de Vehículos</h2>
        <a href="<?= site_url('vehiculos/crear') ?>" class="btn btn-outline-success mb-3">+ Nuevo Vehículo</a>

        <table border="1" class="table table-striped-columns">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Placa</th>
                    <th>Año de Fabricación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vehiculos as $v): ?>
                    <tr>
                        <td><?= $v['id'] ?></td>
                        <td><?= $v['marca'] ?></td>
                        <td><?= $v['modelo'] ?></td>
                        <td><?= $v['placa'] ?></td>
                        <td><?= $v['anio_fabricacion'] ?></td>
                        <td>
                            <a href="<?= site_url('vehiculos/editar/' . $v['id']) ?>" class="btn btn-outline-warning">Editar</a>
                            <a href="<?= site_url('vehiculos/eliminar/' . $v['id']) ?>"
                                onclick="return confirm('¿Quieres eliminar este vehículo?')"
                                class="btn btn-outline-danger">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
