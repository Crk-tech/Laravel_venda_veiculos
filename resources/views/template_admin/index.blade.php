<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Administrativo - @yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f8f9fa;
        }

        .sidebar {
            width: 220px;
            transition: width 0.3s;
            background-color: #33393eff;
            color: #fff;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .sidebar.minimized {
            width: 70px;
        }

        .sidebar .menu-item {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
        }

        .sidebar.minimized .menu-text {
            display: none;
        }

        .sidebar a {
            color: #fff;
            text-decoration: none !important;
        }

        .sidebar a:hover {
            background-color: #4b5258;
        }

        .sidebar i {
            color: #fff;
        }

        .toggle-btn {
            background: none;
            border: none;
            color: #fff;
            font-size: 22px;
            padding: 12px;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }

        .logout-area {
            margin-top: auto;
            padding: 15px;
        }

        .content {
            flex-grow: 1;
            padding: 2rem;
        }
    </style>
</head>
<body>

    <div class="sidebar" id="sidebar">
        
        <div class="text-center py-3" style="font-family:'Montserrat', sans-serif; font-size:22px; letter-spacing:-1.5px;">
            <strong> CarHub </strong>
        </div>

        <button class="toggle-btn" id="toggleSidebar">
            <i class="bi bi-list"></i>
        </button>

        <a href="{{ route('admin.veiculos.index') }}" class="menu-item">
            <i class="bi bi-car-front-fill"></i>
            <span class="menu-text">Veículos</span>
        </a>

        <a href="{{ route('admin.marcas.index') }}" class="menu-item">
            <i class="bi bi-tags-fill"></i>
            <span class="menu-text">Marcas</span>
        </a>

        <a href="{{ route('admin.modelos.index') }}" class="menu-item">
            <i class="bi bi-grid-3x3-gap-fill"></i>
            <span class="menu-text">Modelos</span>
        </a>

        <a href="{{ route('admin.cores.index') }}" class="menu-item">
            <i class="bi bi-palette-fill"></i>
            <span class="menu-text">Cores</span>
        </a>

        <div class="logout-area">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-danger w-100">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="menu-text">Sair</span>
                </button>
            </form>
        </div>

    </div>

    <div class="content">
        @yield('content')
        <footer class="mt-4 text-center text-muted">
            © {{ date('Y') }} - Milkshakespeare Motors
        </footer>
    </div>

<script>
    const sidebar = document.getElementById('sidebar');
    const btn = document.getElementById('toggleSidebar');

    btn.addEventListener('click', () => {
        sidebar.classList.toggle('minimized');
    });
</script>

</body>
</html>
