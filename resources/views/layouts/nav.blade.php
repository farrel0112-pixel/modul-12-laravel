<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand" href="{{ route('employees.index') }}">
            <i class="bi bi-grid-1x2-fill me-2"></i>
            DATA MASTER
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('employees.index') }}">
                        <i class="bi bi-people-fill me-1"></i>
                        Data Karyawan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('employees.create') }}">
                        <i class="bi bi-person-plus-fill me-1"></i>
                        Tambah Karyawan
                    </a>
                </li>

                <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm px-3">
                            <i class="bi bi-box-arrow-right me-1"></i>
                            Logout
                        </button>
                    </form>
                </li>

            </ul>

        </div>
    </div>
</nav>
