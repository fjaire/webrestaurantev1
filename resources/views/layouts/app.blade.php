<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema CRUD en Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* ============ DASHBOARD LTE: SIDEBAR VERTICAL ============ */
        :root {
            --sidebar-ancho: 250px;
            --sidebar-ancho-colapsado: 68px;
            --sidebar-bg: #212529;
            --sidebar-hover: rgba(255, 255, 255, 0.08);
            --sidebar-activo: #0d6efd;
        }

        /* ----- Sidebar ----- */
        .lte-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-ancho);
            height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            z-index: 1030;
            transition: width 0.25s ease;
            overflow-x: hidden;
        }

        .lte-sidebar .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            white-space: nowrap;
            height: 64px;
        }

        .lte-sidebar .sidebar-brand i {
            font-size: 1.5rem;
            color: #0d6efd;
            flex-shrink: 0;
        }

        .lte-sidebar .sidebar-nav {
            flex: 1;
            padding: 12px 10px;
            overflow-y: auto;
        }

        .lte-sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, 0.75);
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 4px;
            white-space: nowrap;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .lte-sidebar .nav-link i {
            font-size: 1.15rem;
            flex-shrink: 0;
            width: 22px;
            text-align: center;
        }

        .lte-sidebar .nav-link:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }

        .lte-sidebar .nav-link.active {
            background: var(--sidebar-activo);
            color: #fff;
        }

        .lte-sidebar .nav-label {
            color: rgba(255, 255, 255, 0.45);
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 12px 14px 6px;
        }

        .lte-sidebar .sidebar-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 10px;
        }

        /* ----- Textos que se ocultan con sidebar colapsado ----- */
        .lte-sidebar .texto-nav {
            transition: opacity 0.2s ease;
        }

        .lte-sidebar.colapsado {
            width: var(--sidebar-ancho-colapsado);
        }

        .lte-sidebar.colapsado .texto-nav,
        .lte-sidebar.colapsado .nav-label,
        .lte-sidebar.colapsado .brand-texto {
            opacity: 0;
            pointer-events: none;
            display: none;
        }

        .lte-sidebar.colapsado .sidebar-brand {
            justify-content: center;
            padding: 16px 8px;
        }

        .lte-sidebar.colapsado .nav-link {
            justify-content: center;
            padding: 10px 8px;
        }

        /* ----- Botón toggle ----- */
        .lte-toggle {
            background: none;
            border: none;
            color: #fff;
            font-size: 1.3rem;
            padding: 0;
            flex-shrink: 0;
        }

        /* ----- Contenido principal ----- */
        .lte-contenido {
            margin-left: var(--sidebar-ancho);
            transition: margin-left 0.25s ease;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .lte-contenido.colapsado {
            margin-left: var(--sidebar-ancho-colapsado);
        }

        /* ----- Topbar superior ----- */
        .lte-topbar {
            height: 64px;
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .lte-topbar .titulo-pagina {
            font-weight: 600;
            color: #212529;
            margin: 0;
        }

        /* ----- Responsive: móvil = overlay ----- */
        @media (max-width: 767.98px) {
            .lte-sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-ancho) !important;
                transition: transform 0.25s ease;
            }

            .lte-sidebar.movil-abierto {
                transform: translateX(0);
            }

            .lte-sidebar .texto-nav,
            .lte-sidebar .nav-label,
            .lte-sidebar .brand-texto {
                opacity: 1 !important;
                display: block !important;
            }

            .lte-sidebar .sidebar-brand {
                justify-content: flex-start !important;
                padding: 16px 20px !important;
            }

            .lte-sidebar .nav-link {
                justify-content: flex-start !important;
                padding: 10px 14px !important;
            }

            .lte-contenido {
                margin-left: 0 !important;
            }

            .lte-backdrop {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 1025;
            }

            .lte-backdrop.visible {
                display: block;
            }
        }
    </style>
</head>

<body>

    <!-- ============ SIDEBAR VERTICAL ============ -->
    <aside class="lte-sidebar" id="lteSidebar">
        <a class="sidebar-brand" href="{{ url('/') }}">
            <i class="bi bi-speedometer2"></i>
            <span class="brand-texto">Sistema</span>
        </a>

        <nav class="sidebar-nav">
            <div class="nav-label">Inventario</div>
            <a class="nav-link {{ request()->routeIs('catalogo.*') ? 'active' : '' }}"
                href="{{ route('catalogo.index') }}" title="Inventario de comidas">
                <i class="bi bi-egg-fried"></i>
                <span class="texto-nav">Inventario de comidas</span>
            </a>

            <div class="nav-label">Carrito</div>
            @php
                $unidadesCarrito = array_sum(array_column(session('carrito', []), 'cantidad'));
            @endphp
            <a class="nav-link {{ request()->routeIs('carrito.*') ? 'active' : '' }}" href="{{ route('carrito.index') }}"
                title="Carrito de compras">
                <i class="bi bi-cart3 position-relative">
                    @if ($unidadesCarrito > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-danger"
                            style="font-size:.55rem;">{{ $unidadesCarrito }}</span>
                    @endif
                </i>
                <span class="texto-nav">Carrito de compras</span>
                @if ($unidadesCarrito > 0)
                    <span class="badge rounded-pill text-bg-danger ms-auto">{{ $unidadesCarrito }}</span>
                @endif
            </a>

            <div class="nav-label">Productos</div>
            <a class="nav-link {{ request()->routeIs('productos.leer') ? 'active' : '' }}"
                href="{{ route('productos.leer') }}" title="Listar productos">
                <i class="bi bi-list-ul"></i>
                <span class="texto-nav">Listar productos</span>
            </a>
            <a class="nav-link {{ request()->routeIs('productos.eliminar') ? 'active' : '' }}"
                href="{{ route('productos.eliminar') }}" title="Eliminar productos">
                <i class="bi bi-trash3"></i>
                <span class="texto-nav">Eliminar productos</span>
            </a>

            <div class="nav-label">Sesión</div>
            <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}"
                title="Iniciar sesión">
                <i class="bi bi-box-arrow-in-right"></i>
                <span class="texto-nav">Iniciar sesión</span>
            </a>
            <a class="nav-link" href="#" title="Registrarse">
                <i class="bi bi-person-plus"></i>
                <span class="texto-nav">Registrarse</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link w-100 border-0 text-start" title="Cerrar sesión"
                    style="background:none;">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="texto-nav">Cerrar sesión</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Backdrop móvil -->
    <div class="lte-backdrop" id="lteBackdrop"></div>

    <!-- ============ CONTENIDO ============ -->
    <div class="lte-contenido" id="lteContenido">
        <!-- Topbar -->
        <header class="lte-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="lte-toggle text-dark" id="lteToggle" title="Contraer/expandir menú">
                    <i class="bi bi-list"></i>
                </button>
                <h6 class="titulo-pagina">@yield('titulo', 'Dashboard')</h6>
            </div>

            <form class="d-flex" role="search" method="GET" action="{{ url('/productos/leer') }}">
                <input class="form-control form-control-sm me-2" type="search" name="buscar"
                    value="{{ request('buscar') }}" placeholder="Buscar producto..." aria-label="Buscar"
                    style="width: 200px;" />
                <button class="btn btn-sm btn-outline-dark" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </header>

        <!-- Contenido de la página -->
        <main class="container-fluid p-4">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            var sidebar = document.getElementById('lteSidebar');
            var contenido = document.getElementById('lteContenido');
            var backdrop = document.getElementById('lteBackdrop');

            // Colapsar / expandir en escritorio (persistente en localStorage)
            document.getElementById('lteToggle').addEventListener('click', function() {
                if (window.innerWidth < 768) {
                    sidebar.classList.toggle('movil-abierto');
                    backdrop.classList.toggle('visible');
                } else {
                    sidebar.classList.toggle('colapsado');
                    contenido.classList.toggle('colapsado');
                    localStorage.setItem('lteSidebarColapsado', sidebar.classList.contains('colapsado'));
                }
            });

            backdrop.addEventListener('click', function() {
                sidebar.classList.remove('movil-abierto');
                backdrop.classList.remove('visible');
            });

            // Restaurar estado de colapso guardado
            if (window.innerWidth >= 768 && localStorage.getItem('lteSidebarColapsado') === 'true') {
                sidebar.classList.add('colapsado');
                contenido.classList.add('colapsado');
            }
        })();
    </script>

    @stack('scripts')
</body>

</html>
