<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Gestión de Flota - Vehículos</title>
    <style>
        body {
            background-color: #f4f6f9;
            font-size: 1.1rem;
        }
        .container {
            max-width: 1000px;
            background: #ffffff;
            padding: 30px;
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
        .btn-custom-lg {
            font-size: 1.1rem;
            padding: 10px 20px;
        }
        .table th, .table td {
            padding: 15px; 
            vertical-align: middle;
        }
        .btn-action {
            padding: 8px 16px;
            font-size: 1rem;
            margin-right: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>🚗 Control de Flota de Vehículos</h2>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <p class="text-muted m-0">Vehículos registrados en el sistema</p>
            <a href="<?= site_url('vehiculos/crear') ?>" class="btn btn-success btn-custom-lg">+ Registrar Nuevo Vehículo</a>
        </div>

        <table border="1" class="table table-striped table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Placa</th>
                    <th>Año Fab.</th>
                    <th style="width: 320px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($vehiculos)): ?>
                    <?php foreach ($vehiculos as $v): ?>
                        <tr>
                            <td><strong><?= $v['id'] ?></strong></td>
                            <td><?= $v['marca'] ?></td>
                            <td><?= $v['modelo'] ?></td>
                            <td><span class="badge bg-secondary fs-6"><?= $v['placa'] ?></span></td>
                            <td><?= $v['anio_fabricacion'] ?></td>
                            <td>
                                <a href="<?= site_url('vehiculos/ver/' . $v['id']) ?>" class="btn btn-info btn-action text-white">Ver</a>
                                <a href="<?= site_url('vehiculos/editar/' . $v['id']) ?>" class="btn btn-warning btn-action">Editar</a>
                                <a href="<?= site_url('vehiculos/eliminar/' . $v['id']) ?>"
                                    onclick="return confirm('¿De verdad quieres eliminar este vehículo?')"
                                    class="btn btn-danger btn-action">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">No hay vehículos registrados aún.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
