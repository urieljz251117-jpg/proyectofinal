<nav style="background:#166534;padding:18px;">
    <div style="max-width:1200px;margin:auto;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px;">

        <a href="{{ route('inicio') }}"
           style="color:white;font-size:23px;font-weight:bold;">
            🌳 Reforestación
        </a>

        <div style="display:flex;gap:18px;flex-wrap:wrap;align-items:center;">

            <a href="{{ route('inicio') }}" style="color:white;">Inicio</a>

            <a href="{{ route('importancia') }}" style="color:white;">Importancia</a>

            <a href="{{ route('beneficios') }}" style="color:white;">Beneficios</a>

            <a href="{{ route('plantas') }}" style="color:white;">Plantas</a>

            <a href="{{ route('equipo') }}" style="color:white;">Equipo</a>

            @if(session()->has('nombre'))

                <span style="color:white;">
                    Hola, {{ session('nombre') }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        style="background:white;color:#166534;border:0;padding:8px 12px;border-radius:5px;">
                        Cerrar sesión
                    </button>
                </form>

            @else

                <a href="{{ route('login') }}" style="color:white;">
                    Iniciar sesión
                </a>

            @endif

        </div>
    </div>
</nav>
