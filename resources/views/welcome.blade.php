<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Inicio - Inventario Fotocopiadoras</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        header {
            background-color: #0d6efd;
            color: white;
            padding: 2rem 0;
            box-shadow: 0 4px 8px rgba(13, 110, 253, 0.3);
            margin-bottom: 2rem;
        }
        header .logo {
            font-weight: 700;
            font-size: 1.75rem;
            letter-spacing: 2px;
        }
        header p {
            font-size: 1.15rem;
            opacity: 0.85;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }
        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 30px rgba(0,0,0,0.15);
        }
        .card-title {
            font-size: 1.4rem;
            font-weight: 600;
        }
        .card-text {
            font-size: 1rem;
            color: #555;
        }
        .btn-primary-custom {
            background-color: #0d6efd;
            border: none;
            font-weight: 600;
        }
        .btn-primary-custom:hover {
            background-color: #0b5ed7;
        }
        .icon-large {
            font-size: 3rem;
            margin-bottom: 0.7rem;
            color: #0d6efd;
        }
    </style>
</head>
<body>

<header class="text-center">
    <div class="container">
        <div class="logo mb-2"><i class="bi bi-printer-fill"></i> Inventario Fotocopiadoras</div>
        <p>Gestión profesional de repuestos, insumos y movimientos de stock</p>
    </div>
</header>

<div class="container">
    <div class="row g-4 justify-content-center">
        <div class="col-md-3">
            <div class="card h-100 text-center p-4">
                <i class="bi bi-gear-fill icon-large"></i>
                <h5 class="card-title">Repuestos</h5>
                <p class="card-text">Gestiona los repuestos disponibles para tus fotocopiadoras</p>
                <a href="{{ route('repuestos.index') }}" class="btn btn-primary-custom mt-3">Ver Repuestos</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100 text-center p-4">
                <i class="bi bi-box-seam icon-large"></i>
                <h5 class="card-title">Insumos</h5>
                <p class="card-text">Controla los insumos y consumibles con eficiencia</p>
                <a href="{{ route('insumos.index') }}" class="btn btn-primary-custom mt-3">Ver Insumos</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100 text-center p-4">
                <i class="bi bi-tags-fill icon-large"></i>
                <h5 class="card-title">Categorías</h5>
                <p class="card-text">Organiza tus productos agrupándolos en categorías claras</p>
                <a href="{{ route('categorias.index') }}" class="btn btn-primary-custom mt-3">Ver Categorías</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100 text-center p-4">
                <i class="bi bi-arrow-left-right icon-large"></i>
                <h5 class="card-title">Movimientos</h5>
                <p class="card-text">Registra entradas y salidas de stock de forma precisa</p>
                <a href="{{ route('movimientos.index') }}" class="btn btn-primary-custom mt-3">Ver Movimientos</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
