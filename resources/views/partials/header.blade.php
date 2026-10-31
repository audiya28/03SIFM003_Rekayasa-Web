<nav class="navbar navbar-dark bg-primary">
    <div class="container d-flex align-items-center">

        <a class="navbar-brand" href="{{ url('/') }}">
            Prodi SI
        </a>

        <ul class="navbar-nav ms-auto d-flex flex-row">
            <li class="nav-item">
                <a href="{{ url('/') }}" class="nav-link px-3 text-white">
                    Home
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ url('/profile') }}" class="nav-link px-3 text-white">
                    Profile
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ url('/project') }}" class="nav-link px-3 text-white">
                    Project
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ url('/about') }}" class="nav-link px-3 text-white">
                    About
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ url('/admin') }}" class="nav-link px-3 text-white">
                    Admin
                </a>
            </li>
        </ul>

    </div>
</nav>