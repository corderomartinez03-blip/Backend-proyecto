<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Mueblería J&J</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --color-primary: #0056b3; --color-primary-dark: #004494; --color-secondary: #6c757d; --color-background: #f8f9fa; --color-surface: #ffffff; --color-text: #212529; --shadow: 0 4px 12px rgba(0, 0, 0, 0.08); --border-radius: 8px; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--color-background); color: var(--color-text); line-height: 1.6; padding-top: 85px; }
        
        header { background-color: var(--color-surface); padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: var(--shadow); position: fixed; top: 0; left: 0; width: 100%; z-index: 1000; }
        header .logo a { color: var(--color-primary); font-size: 26px; font-weight: 700; text-decoration: none; }
        header nav ul { list-style: none; display: flex; align-items: center; gap: 25px; }
        header nav ul li a { color: var(--color-text); text-decoration: none; font-weight: 600; }
        header .cta-button { background-color: #dc3545; color: white !important; padding: 10px 20px; border-radius: var(--border-radius); border: none; font-weight: 600; cursor: pointer; }
        
        main.container { max-width: 1100px; margin: 0 auto; padding: 20px; }
        .dashboard { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px; margin-top: 20px; }
        
        .card { background-color: var(--color-surface); padding: 30px; border-radius: var(--border-radius); box-shadow: var(--shadow); text-align: center; }
        .card h2 { color: var(--color-primary); margin-bottom: 15px; font-size: 24px; }
        .card p { color: #666; margin-bottom: 25px; min-height: 50px; }
        .card .button { display: inline-block; background-color: #28a745; color: white; padding: 10px 20px; border-radius: var(--border-radius); text-decoration: none; font-weight: 600; width: 45%; margin: 5px; transition: background 0.3s; }
        .card .button.secondary { background-color: var(--color-secondary); }
    </style>
</head>
<body>

    <header>
        <div class="logo">
            <a href="{{ url('/') }}">Mueblería J&J</a>
        </div>
        <nav>
            <ul>
                <li><a href="{{ url('/') }}">Inicio</a></li>
                <li><a href="{{ url('/productos') }}">Productos</a></li>
                <li><a href="{{ url('/acerca') }}">Acerca de</a></li>
                
                @auth
                    @if(auth()->user()->rol === 'Administrador' || auth()->user()->rol === 'admin')
                        <li><a href="{{ url('/usuarios') }}">Usuarios</a></li>
                    @endif
                    
                    <li><span style="color: var(--color-primary); font-weight: 700;">Hola, {{ auth()->user()->nombre_completo }}</span></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="cta-button">Cerrar Sesión</button>
                        </form>
                    </li>
                @endauth

                @guest
                    <li>
                        <a href="{{ url('/login') }}" style="background-color: var(--color-primary); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold;">Iniciar Sesión</a>
                    </li>
                    <li>
                        <a href="{{ url('/registro') }}" style="background-color: transparent; color: var(--color-primary); border: 2px solid var(--color-primary); padding: 8px 18px; border-radius: 8px; text-decoration: none; font-weight: bold; transition: all 0.3s ease;">Registrarse</a>
                    </li>
                @endguest
            </ul>
        </nav>
    </header>

    <main class="container">
        @if(session('mensaje'))
            <div style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 8px; text-align: center; font-weight: 600;">
                ✅ {{ session('mensaje') }}
            </div>
        @endif
        @if($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 8px; text-align: center; font-weight: 600;">
                ⚠️ {{ $errors->first() }}
            </div>
        @endif

        <div class="dashboard">

            @auth
                @if(auth()->user()->rol === 'Administrador' || auth()->user()->rol === 'admin')
                    <div class="card">
                        <h2>Usuarios</h2>
                        <p>Administra los usuarios existentes y registra nuevos clientes.</p>
                        <a href="{{ url('/usuarios') }}" class="button" style="width: 90%;">Administrar Usuarios</a>
                    </div>

                    <div class="card">
                        <h2>Materiales</h2>
                        <p>Agrega y visualiza los materiales disponibles en el inventario.</p>
                        <a href="{{ url('/materiales/agregar') }}" class="button">Agregar Material</a>
                        <a href="{{ url('/materiales') }}" class="button secondary">Ver Inventario</a>
                    </div>
                @endif
            @endauth

            <div class="card">
                <h2>Compras</h2>
                <p>Realiza nuevas compras y consulta el historial de transacciones.</p>
                <a href="{{ url('/carrito') }}" class="button">Ver Mi Carrito</a>
                <a href="{{ url('/compras/historial') }}" class="button secondary">Ver Historial</a>
            </div>

            <div class="card">
                <h2>Productos</h2>
                <p>Visualiza el catálogo de productos de la mueblería.</p>
                
                @auth
                    @if(auth()->user()->rol === 'Administrador' || auth()->user()->rol === 'admin')
                        <a href="{{ url('/productos/agregar') }}" class="button">Agregar Producto</a>
                        <a href="{{ url('/productos') }}" class="button secondary">Ver Catálogo</a>
                    @else
                        <a href="{{ url('/productos') }}" class="button secondary" style="width: 90%;">Ir al Catálogo</a>
                    @endif
                @endauth
            </div>

        </div>
    </main>

</body>
</html>