<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PetCare+</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row min-vh-100">

            <!-- SIDEBAR -->
            <div class="col-md-2 bg-dark text-white p-3">
                <h4 class="text-center mb-4">
                    <a href="{{ route('dashboard') }}" class="text-white text-decoration-none">
                        PetCare+
                    </a>
                </h4>

                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a href="{{ route('dashboard') }}"
                        class="nav-link text-white {{ request()->routeIs('dashboard') ? 'fw-bold' : '' }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item mb-2">
                        <a href="{{ route('owners.index') }}"
                        class="nav-link text-white {{ request()->routeIs('owners.*') ? 'fw-bold' : '' }}">
                            Pemilik
                        </a>
                    </li>

                    <li class="nav-item mb-2">
                        <a href="{{ route('pets.index') }}"
                        class="nav-link text-white {{ request()->routeIs('pets.*') ? 'fw-bold' : '' }}">
                            Hewan
                        </a>
                    </li>

                    <li class="nav-item mb-2">
                        <a href="{{ route('checkups.index') }}"
                        class="nav-link text-white {{ request()->routeIs('checkups.*') ? 'fw-bold' : '' }}">
                            Pemeriksaan
                        </a>
                    </li>
                </ul>
            </div>

            <!-- CONTENT -->
            <div class="col-md-10 p-4">
                @yield('content')
            </div>

        </div>
    </div>
</body>
</html>
