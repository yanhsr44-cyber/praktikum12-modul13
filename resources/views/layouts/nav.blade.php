
<nav class="navbar navbar-expand-lg navbar-dark bg-primary rounded mb-4">
    <div class="container-fluid">

        <a class="navbar-brand fw-bold" href="{{ route('employees.index') }}">
            Data Master
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('employees.index') }}">
                        Employee List
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('employees.create') }}">
                        Add Employee
                    </a>
                </li>
            </ul>

            @auth
                <div class="d-flex align-items-center gap-3 text-white">
                    <span>
                        <i class="bi bi-person-circle"></i>
                        {{ Auth::user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-light btn-sm">
                            Logout
                        </button>
                    </form>
                </div>
            @endauth

        </div>
    </div>
</nav>
