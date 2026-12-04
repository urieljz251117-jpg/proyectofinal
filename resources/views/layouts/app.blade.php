
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo', 'Proyecto de Reforestación')</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f0fdf4;
            color: #333;
        }

        /* MENU */

        nav {
            background: #166534;
            padding: 18px;
        }

        .menu {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            color: white;
            font-size: 23px;
            font-weight: bold;
            text-decoration: none;
        }

        .enlaces {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            align-items: center;
        }

        .enlaces a {
            color: white;
            text-decoration: none;
        }

        .enlaces a:hover {
            color: #bbf7d0;
        }

        .enlaces span {
            color: white;
        }

        .cerrar-sesion {
            background: white;
            color: #166534;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
        }


        /* PORTADA CON FONDO DE BOSQUE */

        .hero {
            background:
                linear-gradient(
                    rgba(0, 35, 15, 0.65),
                    rgba(0, 35, 15, 0.65)
                ),
                url('https://images.unsplash.com/photo-1448375240586-882707db888b?w=1600')
                center/cover no-repeat;

            color: white;
            text-align: center;
            padding: 65px 20px;
            min-height: 470px;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-contenido {
            max-width: 850px;
        }

        .logo-cbta {
            width: 140px;
            height: 140px;
            object-fit: contain;
            background: white;
            padding: 5px;
            border-radius: 50%;
            margin-bottom: 15px;
        }

        .hero h1 {
            font-size: 40px;
            margin-bottom: 12px;
        }

        .hero h2 {
            font-size: 23px;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.6;
        }


        /* CONTENEDORES */

        .contenedor {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        .titulo {
            text-align: center;
            color: #166534;
            margin-bottom: 30px;
        }


        /* TARJETAS */

        .tarjetas {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(220px, 1fr)
            );
            gap: 20px;
        }

        .tarjeta {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 10px #00000015;
            margin-bottom: 20px;
            text-align: center;
        }

        .tarjeta h3 {
            color: #166534;
        }

        .tarjeta p {
            line-height: 1.5;
        }

        .imagen-objetivo {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
        }


        /* BOTONES */

        .boton {
            display: inline-block;
            background: #15803d;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            margin-top: 10px;
        }

        .boton:hover {
            background: #166534;
        }


        /* FORMULARIOS */

        .formulario {
            background: white;
            max-width: 600px;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px #00000015;
        }

        .formulario label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        .formulario input,
        .formulario textarea {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }


        /* MENSAJES */

        .mensaje {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }


        /* REGISTROS */

        .registro {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 10px #00000015;
            margin-bottom: 20px;
        }

        .total-arboles {
            font-size: 45px;
            color: #15803d;
        }

        .foto-registro {
            max-width: 250px;
            margin-top: 10px;
            border-radius: 10px;
        }

        .sin-registros {
            text-align: center;
            margin-top: 20px;
        }


        /* PIE DE PAGINA */

        footer {
            background: #166534;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }


        /* CELULARES */

        @media (max-width: 600px) {

            .hero h1 {
                font-size: 28px;
            }

            .hero h2 {
                font-size: 20px;
            }

            .menu {
                flex-direction: column;
            }

            .enlaces {
                justify-content: center;
            }

            .logo-cbta {
                width: 110px;
                height: 110px;
            }

        }

    </style>

</head>

<body>

    <!-- MENU DE NAVEGACION -->

    <nav>

        <div class="menu">

            <a href="{{ route('inicio') }}" class="logo">
                🌳 Reforestación
            </a>

            <div class="enlaces">

                <a href="{{ route('inicio') }}">Inicio</a>

                <a href="{{ route('importancia') }}">Importancia</a>

                <a href="{{ route('beneficios') }}">Beneficios</a>

                <a href="{{ route('plantas') }}">Plantas</a>

                <a href="{{ route('equipo') }}">Equipo</a>

                @if(session()->has('nombre'))

                    <span>
                        Hola, {{ session('nombre') }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">

                        @csrf

                        <button type="submit" class="cerrar-sesion">
                            Cerrar sesión
                        </button>

                    </form>

                @else

                    <a href="{{ route('login') }}">
                        Iniciar sesión
                    </a>

                @endif

            </div>

        </div>

    </nav>


    <!-- CONTENIDO DE LAS PAGINAS -->

    <main>

        @yield('contenido')

    </main>


    <!-- PIE DE PAGINA -->

    <footer>

        <p>Proyecto de Reforestación CBTA 35 © 2026</p>

        <p>Cuidemos nuestro planeta 🌎</p>

    </footer>

</body>

</html>
