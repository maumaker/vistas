<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    <!-- Compiled and minified CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">

    <!-- Compiled and minified JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <title>@yield('titulo') - Proyecto</title>
    <style>
        body {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
        }

        main {
            flex: 1 0 auto;
        }

        header,
        footer {
            padding-left: 0;
            position: relative;
            z-index: 1002;
        }

        main {
            flex: 1 0 auto;
            padding-left: 300px;
        }

        .sidenav.sidenav-fixed {
            top: 56px !important;
            z-index: 1001 !important;
            height: calc(100% - 56px) !important;
        }

        @media only screen and (max-width : 992px) {
            main {
                padding-left: 0;
            }

            .sidenav.sidenav-fixed {
                top: 0 !important;
                height: 100% !important;
            }
        }
    </style>
</head>

<body @class(['bg-light'])>

    @auth
        <header>
            <ul id="slide-out" class="sidenav sidenav-fixed">
                <li>
                    <div class="user-view" style="margin-bottom: 0;">
                        <div class="background blue darken-2"></div>
                        <a href="#user"><img class="circle"
                                src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff"></a>
                        <a href="#name"><span class="white-text name">{{ Auth::user()->name }}</span></a>
                        <a href="#email"><span class="white-text email">{{ Auth::user()->email }}</span></a>
                    </div>
                </li>
                <li><a href="/panelbienvenida/panel" class="waves-effect"><i
                            class="material-icons text-primary">home</i>Inicio</a></li>
                <li><a href="/alumnos" class="waves-effect"><i class="material-icons text-primary">people</i>Alumnos</a>
                </li>
                <li><a href="{{ route('servicios.index') }}" class="waves-effect"><i class="material-icons text-primary">assignment</i>Servicios</a>
                </li>
                <li><a href="#!" class="waves-effect"><i class="material-icons text-primary">description</i>Reportes</a>
                </li>
                <li><a href="#!" class="waves-effect"><i class="material-icons text-primary">people</i>Usuarios</a></li>
                <li><a href="#!" class="waves-effect"><i class="material-icons text-primary">settings</i>Configuración</a>
                </li>
            </ul>

            <nav @class(['navbar', 'navbar-expand-lg', 'navbar-dark', 'bg-primary', 'shadow-sm']) style="height: 56px;">
                <div @class(['container-fluid', 'px-4'])>
                    <a href="#" data-target="slide-out" class="sidenav-trigger text-white me-3 d-lg-none">
                        <i class="material-icons">menu</i>
                    </a>
                    <a @class(['navbar-brand']) href="/panelbienvenida/panel">Mi Proyecto</a>
                    <button @class(['navbar-toggler']) type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span @class(['navbar-toggler-icon'])></span>
                    </button>
                    <div @class(['collapse', 'navbar-collapse']) id="navbarSupportedContent">
                        <ul @class(['navbar-nav', 'me-auto', 'mb-2', 'mb-lg-0'])>
                            <li @class(['nav-item'])>
                                <a @class(['nav-link', 'active']) aria-current="page"
                                    href="/panelbienvenida/panel">Inicio</a>
                            </li>
                        </ul>
                        <div @class(['d-flex', 'align-items-center'])>
                            <span @class(['text-white', 'me-3'])>Hola, {{ Auth::user()->name }}</span>
                            <form action="/logout" method="POST" @class(['m-0'])>
                                @csrf
                                <button @class(['btn', 'btn-outline-light', 'btn-sm']) type="submit">Cerrar Sesión</button>
                            </form>
                        </div>
                    </div>
            </nav>
        </header>
    @endauth

    <main>
        <div @class(['container', '@guest', 'mt-5', '@endguest'])>
            @yield('contenido')
        </div>
    </main>

    <footer @class(['page-footer', 'blue', 'darken-2'])>
        <div @class(['container'])>
            <div @class(['row'])>
                <div @class(['col', 'l6', 's12'])>
                    <h5 @class(['white-text'])>Proyecto ITST</h5>
                    <p @class(['grey-text', 'text-lighten-4'])>Panel de administración .</p>
                </div>
                <div @class(['col', 'l4', 'offset-l2', 's12'])>
                    <h5 @class(['white-text'])>Enlaces</h5>
                    <ul>
                        <li><a @class(['white-text']) href="#!">Inicio</a></li>
                        <li><a @class(['white-text']) href="#!">Contacto</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div @class(['footer-copyright'])>
            <div @class(['container'])>
                © {{ date('Y') }} Copyright
                <a @class(['grey-text', 'text-lighten-4', 'right']) href="#!">Aviso de Privacidad</a>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var elems = document.querySelectorAll('.sidenav');
            var instances = M.Sidenav.init(elems, {});
        });
    </script>
</body>

</html>