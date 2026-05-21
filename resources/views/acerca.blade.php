<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acerca de Nosotros - Mueblería J&J</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --color-primary: #0d6efd; --color-primary-dark: #0b5ed7; --color-background: #f0f2f5;
            --color-surface: #ffffff; --color-text: #212529; --color-text-light: #6c757d;
            --color-dark-surface: #1e1e1e; --color-dark-text: #f8f9fa; --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --border-radius: 8px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: #121212; color: var(--color-dark-text); line-height: 1.7; padding-top: 85px; }
        
        header { background-color: var(--color-dark-surface); padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.2); position: fixed; top: 0; left: 0; width: 100%; z-index: 1000; }
        header .logo a { color: var(--color-primary); font-size: 26px; font-weight: 700; text-decoration: none; }
        header nav ul { list-style: none; display: flex; align-items: center; gap: 25px; }
        header nav ul li a { color: var(--color-dark-text); text-decoration: none; font-weight: 600; padding: 8px 0; position: relative; transition: color 0.3s ease; }
        header nav ul li a::after { content: ''; position: absolute; bottom: 0; left: 0; width: 0; height: 2px; background-color: var(--color-primary); transition: width 0.3s ease; }
        header nav ul li a:hover, header nav ul li a.active { color: var(--color-primary); }
        header nav ul li a:hover::after, header nav ul li a.active::after { width: 100%; }
        
        .main-container { max-width: 900px; margin: 0 auto; padding: 50px 20px; }
        .about-card { background-color: var(--color-dark-surface); padding: 40px; border-radius: var(--border-radius); box-shadow: 0 8px 25px rgba(0,0,0,0.2); }
        .about-card h1 { font-size: 42px; color: var(--color-primary); margin-bottom: 20px; text-align: center; }
        .about-card p { font-size: 17px; color: #adb5bd; margin-bottom: 20px; text-align: justify; }
        .about-card p:last-child { margin-bottom: 0; }
        .footer { background-color: #121212; color: #6c757d; text-align: center; padding: 30px 20px; margin-top: 50px; border-top: 1px solid #333; }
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
                <li><a href="{{ url('/acerca') }}" class="active">Acerca de</a></li>
                @auth
                    <li><span style="color: var(--color-primary); font-weight: 700;">Hola, {{ auth()->user()->nombre_completo }}</span></li>
                @endauth
            </ul>
        </nav>
    </header>
    
    <main class="main-container">
        <div class="about-card">
            <h1>Nuestra Historia</h1>
            <p>Bienvenidos a <strong>Mueblería J&J</strong>. Desde nuestra fundación en 1995, nos hemos dedicado a la creación de muebles que combinan diseño, calidad y funcionalidad. Lo que comenzó como un pequeño taller de carpintería familiar se ha transformado en un referente de confianza y estilo para innumerables hogares.</p>
            <p>Nuestra filosofía es simple: cada pieza de madera tiene una historia y nosotros le damos un propósito. Utilizamos técnicas tradicionales y tecnología moderna para asegurar que cada producto no solo sea estéticamente atractivo, sino también duradero y construido para formar parte de los momentos más importantes de tu vida.</p>
            <p>Este sitio web es nuestro sistema de gestión interna, diseñado para administrar eficientemente nuestro catálogo de productos, inventario de materiales y registro de clientes. Es la herramienta digital que nos permite mantener la calidad y el servicio que nos caracterizan. Gracias por formar parte de nuestra historia.</p>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2026 Mueblería J&J. Todos los derechos reservados.</p>
    </footer>

</body>
</html>