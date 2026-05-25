<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title><?= isset($vehiculo) ? 'Editar' : 'Nuevo' ?> Vehículo</title>
</head>

<body>
    <div class="container mt-4">
        <h2><?= isset($vehiculo) ? 'Editar' : 'Nuevo' ?> Vehículo</h2>

        <?php
        $accion = isset($vehiculo)
            ? site_url('vehiculos/actualizar/' . $vehiculo['id'])
            : site_url('vehiculos/guardar');
        ?>

        <?= form_open($accion) ?>
        <div>
            <label for="marca">Marca</label>
            <input type="text" name="marca" class="form-control" 
                value="<?= isset($vehiculo) ? $vehiculo['marca'] : set_value('marca') ?>"
                required> <br>

            <label for="modelo">Modelo</label>
            <input type="text" name="modelo" class="form-control"
                value="<?= isset($vehiculo) ? $vehiculo['modelo'] : set_value('modelo') ?>"
                required> <br>

            <label for="placa">Placa</label>
            <input type="text" name="placa" class="form-control"
                value="<?= isset($vehiculo) ? $vehiculo['placa'] : set_value('placa') ?>"
                required> <br>

            <label for="anio_fabricacion">Año de Fabricación</label>
            <input type="number" name="anio_fabricacion" class="form-control"
                value="<?= isset($vehiculo) ? $vehiculo['anio_fabricacion'] : set_value('anio_fabricacion') ?>"
                required> <br>

            <button type="submit" class="btn btn-outline-info">Guardar</button>
            <a href="<?= site_url('vehiculos') ?>" class="btn btn-outline-secondary">Cancelar</a>
        </div>
        <?= form_close() ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
