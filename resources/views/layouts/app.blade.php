<!DOCTYPE html>
<html>

<head>
    <title>Sistema Sindicato</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- 🔝 NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">

            <a class="navbar-brand" href="/dashboard">Sistema Sindicato</a>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                ☰
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav me-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="/dashboard">Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/agremiados">Agremiados</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/cuotas">Cuotas</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/dependencias">Dependencias</a>
                    </li>

                    <!-- SOLO ADMIN -->
                    @if(auth()->user()->rol == 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="/users">Usuarios</a>
                        </li>
                    @endif

                </ul>

                <!-- DERECHA -->
                <ul class="navbar-nav">

                    <li class="nav-item">
                        <span class="nav-link text-white">
                            {{ auth()->user()->name }} ({{ auth()->user()->rol }})
                        </span>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-danger btn-sm">Cerrar sesión</button>
                        </form>
                    </li>

                </ul>

            </div>
        </div>
    </nav>

    <!-- CONTENIDO -->
    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>