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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
        }
        /* Sidebar */
        #sidebar {
            width: 280px;
            background-color: #0d6efd;
            color: white;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 1.5rem;
            transition: all 0.3s;
            z-index: 1030;
            overflow-y: auto;
        }
        #sidebar .nav-link {
            color: white;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
        }
        #sidebar .nav-link:hover, #sidebar .nav-link.active {
            background-color: #0b5ed7;
            color: white;
        }
        #sidebar .sidebar-header {
            font-size: 1.5rem;
            font-weight: 700;
            padding: 0 1.5rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        #sidebar .sidebar-header i {
            font-size: 1.8rem;
        }
        /* Submenu */
        .submenu {
            padding-left: 2rem;
            font-size: 0.9rem;
            background-color: rgba(255, 255, 255, 0.1);
            border-left: 3px solid transparent;
            transition: border-color 0.3s ease;
        }
        .submenu .nav-link {
            padding: 0.4rem 1.5rem;
            font-weight: 400;
        }
        .submenu .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        /* Content */
        #content {
            margin-left: 280px;
            padding: 2rem 3rem;
            flex-grow: 1;
        }

        /* Cards */
        .card {
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            text-align: center;
            padding: 2rem;
        }
        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 30px rgba(0,0,0,0.15);
        }
        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-top: 0.5rem;
            color: #0d6efd;
        }
        .card-text {
            font-size: 1rem;
            color: #555;
            margin-top: 0.5rem;
            min-height: 60px;
        }
        .btn-primary-custom {
            background-color: #0d6efd;
            border: none;
            font-weight: 600;
            margin-top: 1rem;
        }
        .btn-primary-custom:hover {
            background-color: #0b5ed7;
        }
        .icon-large {
            font-size: 3.5rem;
            color: #0d6efd;
        }

        /* Responsive - Sidebar collapse */
        @media (max-width: 768px) {
            #sidebar {
                position: fixed;
                left: -280px;
                top: 0;
                transition: left 0.3s;
            }
            #sidebar.active {
                left: 0;
            }
            #content {
                margin-left: 0;
                padding: 1.5rem;
            }
            #sidebarCollapseBtn {
                display: inline-block;
                position: fixed;
                top: 1rem;
                left: 1rem;
                z-index: 1100;
                background-color: #0d6efd;
                border: none;
                color: white;
                padding: 0.5rem 0.8rem;
                border-radius: 4px;
                font-size: 1.25rem;
                cursor: pointer;
                box-shadow: 0 4px 8px rgba(13,110,253,0.3);
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <i class="bi bi-printer-fill"></i>
            Inventario
        </div>
        <ul class="nav flex-column">
            

            <!-- Repuestos -->
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#submenuRepuestos" role="button" aria-expanded="false" aria-controls="submenuRepuestos">
                    <i class="bi bi-gear-fill me-2"></i>Repuestos <i class="bi bi-caret-down-fill float-end"></i>
                </a>
                <div class="collapse submenu" id="submenuRepuestos">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link" href="{{ route('repuestos.index') }}">Ver Repuestos</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('repuestos.create') }}">Agregar Repuesto</a></li>
                        <!-- Los links para editar y eliminar suelen ser por ítem, pero puedes agregar si quieres una página para gestión -->
                        <li class="nav-item"><a class="nav-link" href="{{ route('repuestos.manage') }}">Editar / Eliminar</a></li>
                    </ul>
                </div>
            </li>

            <!-- Insumos -->
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#submenuInsumos" role="button" aria-expanded="false" aria-controls="submenuInsumos">
                    <i class="bi bi-box-seam me-2"></i>Insumos <i class="bi bi-caret-down-fill float-end"></i>
                </a>
                <div class="collapse submenu" id="submenuInsumos">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link" href="{{ route('insumos.index') }}">Ver Insumos</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('insumos.create') }}">Agregar Insumo</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('insumos.manage') }}">Editar / Eliminar</a></li>
                    </ul>
                </div>
            </li>

            <!-- Categorías -->
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#submenuCategorias" role="button" aria-expanded="false" aria-controls="submenuCategorias">
                    <i class="bi bi-tags-fill me-2"></i>Categorías <i class="bi bi-caret-down-fill float-end"></i>
                </a>
                <div class="collapse submenu" id="submenuCategorias">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link" href="{{ route('categorias.index') }}">Ver Categorías</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('categorias.create') }}">Agregar Categoría</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('categorias.manage') }}">Editar / Eliminar</a></li>
                    </ul>
                </div>
            </li>

            <!-- Movimientos -->
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#submenuMovimientos" role="button" aria-expanded="false" aria-controls="submenuMovimientos">
                    <i class="bi bi-arrow-left-right me-2"></i>Movimientos <i class="bi bi-caret-down-fill float-end"></i>
                </a>
                <div class="collapse submenu" id="submenuMovimientos">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link" href="{{ route('movimientos.index') }}">Ver Movimientos</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('movimientos.create') }}">Agregar Movimiento</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('movimientos.manage') }}">Editar / Eliminar</a></li>
                    </ul>
                </div>
            </li>
        </ul>
    </nav>

    <!-- Sidebar toggle button for small screens -->
    <button id="sidebarCollapseBtn" aria-label="Toggle sidebar" title="Menú">&#9776;</button>

    <!-- Main content -->
    <div id="content">
        <header class="mb-5">
            <h1 class="display-4">Sistema de Inventario - Fotocopiadoras</h1>
            <p class="lead text-secondary">Gestión profesional de repuestos, insumos y movimientos de stock</p>
        </header>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <i class="bi bi-gear-fill icon-large"></i>
                    <h5 class="card-title">Repuestos</h5>
                    <p class="card-text">Gestiona los repuestos disponibles para tus fotocopiadoras</p>
                    <a href="{{ route('repuestos.index') }}" class="btn btn-primary-custom">Ver Repuestos</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <i class="bi bi-box-seam icon-large"></i>
                    <h5 class="card-title">Insumos</h5>
                    <p class="card-text">Controla los insumos y consumibles con eficiencia</p>
                    <a href="{{ route('insumos.index') }}" class="btn btn-primary-custom">Ver Insumos</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <i class="bi bi-tags-fill icon-large"></i>
                    <h5 class="card-title">Categorías</h5>
                    <p class="card-text">Organiza tus productos agrupándolos en categorías claras</p>
                    <a href="{{ route('categorias.index') }}" class="btn btn-primary-custom">Ver Categorías</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <i class="bi bi-arrow-left-right icon-large"></i>
                    <h5 class="card-title">Movimientos</h5>
                    <p class="card-text">Registra entradas y salidas de stock de forma precisa</p>
                    <a href="{{ route('movimientos.index') }}" class="btn btn-primary-custom">Ver Movimientos</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarCollapseBtn');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });

        // Optional: Close sidebar on clicking outside (for mobile)
        document.addEventListener('click', function(event) {
            if(window.innerWidth <= 768) {
                if(!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });
    </script>

</body>
</html>
