<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title><?= isset($vehiculo) ? 'Editar' : 'Nuevo' ?> Vehículo</title>
    <style>
        body {
            background-color: #f4f6f9;
            font-size: 1.15rem; 
        }
        .container {
            max-width: 700px;
            background: #ffffff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            margin-top: 50px !important;
        }
        h2 {
            font-size: 2.2rem;
            margin-bottom: 25px;
            color: #333333;
            font-weight: bold;
        }
        .form-label {
            font-weight: bold;
            color: #444;
            margin-bottom: 8px;
        }
        .form-control {
            padding: 12px; 
            font-size: 1.1rem;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .btn-custom {
            padding: 10px 25px;
            font-size: 1.1rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2><?= isset($vehiculo) ? '📝 Editar' : '➕ Registrar Nuevo' ?> Vehículo</h2>

        <?php
        $accion = isset($vehiculo)
            ? site_url('vehiculos/actualizar/' . $vehiculo['id'])
            : site_url('vehiculos/guardar');
        ?>

        <?= form_open($accion) ?>
        <div>
            <?php if (validation_errors()): ?>
                <div class="alert alert-danger font-monospace fs-6">
                    <?= validation_errors(); ?>
                </div>
            <?php endif; ?>

            <label for="marca" class="form-label">Marca del Vehículo</label>
            <input type="text" name="marca" id="marca" class="form-control" placeholder="Ej. Toyota, Honda..."
                value="<?= isset($vehiculo) ? $vehiculo['marca'] : set_value('marca') ?>"
                required>

            <label for="modelo" class="form-label">Modelo</label>
            <input type="text" name="modelo" id="modelo" class="form-control" placeholder="Ej. Corolla, Civic..."
                value="<?= isset($vehiculo) ? $vehiculo['modelo'] : set_value('modelo') ?>"
                required>

            <label for="placa" class="form-label">Placa</label>
            <input type="text" name="placa" id="placa" class="form-control" placeholder="Ej. ABC-123..."
                value="<?= isset($vehiculo) ? $vehiculo['placa'] : set_value('placa') ?>"
                required>

            <label for="anio_fabricacion" class="form-label">Año de Fabricación</label>
            <input type="number" name="anio_fabricacion" id="anio_fabricacion" class="form-control" placeholder="Ej. 2021..."
                value="<?= isset($vehiculo) ? $vehiculo['anio_fabricacion'] : set_value('anio_fabricacion') ?>"
                required>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-custom">Guardar Cambios</button>
                <a href="<?= site_url('vehiculos') ?>" class="btn btn-outline-secondary btn-custom">Cancelar</a>
            </div>
        </div>
        <?= form_close() ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
