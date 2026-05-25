<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Detalles del Vehículo</title>
    <style>
        body {
            background-color: #f4f6f9;
            font-size: 1.15rem; /* Letras un poco más grandes */
        }
        .container {
            max-width: 700px;
            background: #ffffff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            margin-top: 60px !important;
        }
        h2 {
            font-size: 2.2rem;
            margin-bottom: 25px;
            color: #333;
            font-weight: bold;
        }
        .detail-row {
            padding: 15px 0;
            border-bottom: 1px solid #eeeeee;
        }
        .detail-label {
            font-weight: bold;
            color: #555555;
        }
        .btn-custom {
            padding: 10px 25px;
            font-size: 1.1rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>🔎 Detalles del Vehículo</h2>

        <?php if(isset($vehiculo)): ?>
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="row detail-row">
                        <div class="col-sm-4 detail-label">ID del Registro:</div>
                        <div class="col-sm-8"><?= $vehiculo['id'] ?></div>
                    </div>
                    <div class="row detail-row">
                        <div class="col-sm-4 detail-label">Marca:</div>
                        <div class="col-sm-8"><?= $vehiculo['marca'] ?></div>
                    </div>
                    <div class="row detail-row">
                        <div class="col-sm-4 detail-label">Modelo:</div>
                        <div class="col-sm-8"><?= $vehiculo['modelo'] ?></div>
                    </div>
                    <div class="row detail-row">
                        <div class="col-sm-4 detail-label">Placa:</div>
                        <div class="col-sm-8">
                            <span class="badge bg-secondary fs-6 px-3 py-2"><?= $vehiculo['placa'] ?></span>
                        </div>
                    </div>
                    <div class="row detail-row" style="border-bottom: none;">
                        <div class="col-sm-4 detail-label">Año de Fabricación:</div>
                        <div class="col-sm-8"><?= $vehiculo['anio_fabricacion'] ?></div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">¡El vehículo solicitado no existe!</div>
        <?php endif; ?>

        <div class="d-flex gap-2">
            <a href="<?= site_url('vehiculos') ?>" class="btn btn-secondary btn-custom">Volver a la Lista</a>
            <?php if(isset($vehiculo)): ?>
                <a href="<?= site_url('vehiculos/editar/' . $vehiculo['id']) ?>" class="btn btn-warning btn-custom text-dark">Editar Vehículo</a>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
