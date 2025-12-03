<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KING STORE</title>
    {{-- ICON CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    {{-- BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #3c3c44;
            color: #fff;
        }

        .nav-link {
            color: #8d8d8d !important;
        }

        .nav-link:hover {
            color: #fff !important;
        }

        .admin-nav .nav-link {
            transition: color 0.3s ease;
        }

        .admin-nav .dropdown-menu {
            background-color: #495057;
            border: none;
        }

        .admin-nav .dropdown-item {
            color: #fff;
        }

        .admin-nav .dropdown-item:hover {
            background-color: #6c757d;
        }
    </style>
</head>

    <body>
        <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 bg-light vh-100 p-3 overflow-hidden rounded">
                <h4 class="mb-4 text-center text-secondary">Selamat Datang</h4> <hr>
                <div class="d-flex flex-column">
                    @if (Auth::check() && Auth::user()->role == 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary mb-2">Dashboard</a>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary mb-2">Product</a>
                    <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-outline-secondary mb-2">Pelanggan</a>
                    <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-secondary mb-2">Petugas</a>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary mb-2">Kategori</a>
                    <a href="{{ route('logout') }}" class="btn btn-outline-danger mb-2">Logout</a>
                    @elseif(Auth::check() && Auth::user()->role == 'staff')
                    <a href="" class="btn btn-outline-secondary mb-2">Dashboard</a>
                    <a href="" class="btn btn-outline-secondary mb-2">Profil</a>
                    <a href="{{ route('logout') }}" class="btn btn-outline-danger mb-2">Logout</a>
                    @elseif(Auth::check() && Auth::user()->role == 'user')
                        <div class="dropdown">
                            <button class="btn btn-dark btn-sm dropdown-toggle rounded-circle p-0 me-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu Pengguna">
                                <i class="bi bi-person-circle fs-4"></i>
                            </button>

                            <ul class="dropdown-menu shadow dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center" href="{{ route('UbahPassword.edit', Auth::user()->id) }}">
                                        <i class="bi bi-key-fill me-2"></i>Ganti Password</a>
                                </li>
                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    <a href="{{ route('logout') }}" class="dropdown-item d-flex align-items-center text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>
                                        Logout
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <br>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary mb-2">All</a>
                    <a href="#" class="btn btn-outline-secondary mb-2">Shirt</a>
                    <a href="#" class="btn btn-outline-secondary mb-2">Kategori</a>
                    @else
                    <a href="#" class="btn btn-outline-primary mb-2">Shirt</a>
                    <a href="#" class="btn btn-outline-warning mb-2">Kategori</a>
                    <div class="d-flex gap-2 justify-content-center" style="position: absolute; bottom:10%; left:3%">
                    <a href="{{ route('login') }}" class="btn btn-outline-success mb-2">Login</a>
                    <a href="{{ route('signup') }}" class="btn btn-outline-primary mb-2">Signup</a>
                    </div>
                    @endif
                </div>
            </div>
            <div class="col-md-10">
                    @if (Session::get('failed'))
                        <div class="alert alert-warning">{{ Session::get('failed') }}</div>
                    @endif
                <div class="p-3">
                    @yield('navbar')
                </div>
            </div>
        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous">
    </script>

        {{-- CDN chartsJS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @yield('script')
</body>

</html>
