@if ($errors->any())
    <div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 5px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Nuevo Usuario - Mueblería J&J</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --color-primary: #0056b3;
            --color-primary-dark: #004494;
            --color-secondary: #6c757d;
            --color-accent: #28a745;
            --color-accent-dark: #218838;
            --color-background: #f8f9fa;
            --color-surface: #ffffff;
            --color-text: #212529;
            --color-text-light: #6c757d;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --border-radius: 8px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--color-background);
            color: var(--color-text);
            line-height: 1.6;
            padding-top: 85px; 
        }
        
        header {
            background-color: var(--color-surface);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        header .logo a {
            color: var(--color-primary);
            font-size: 26px;
            font-weight: 700;
            text-decoration: none;
        }

        header nav ul {
            list-style: none;
            display: flex;
            align-items: center;
            gap: 25px;
        }

        header nav ul li a {
            color: var(--color-text);
            text-decoration: none;
            font-weight: 600;
            padding: 8px 0;
            position: relative;
            transition: color 0.3s ease;
        }

        header nav ul li a:hover {
            color: var(--color-primary);
        }

        header .cta-button {
            background-color: var(--color-primary);
            color: var(--color-surface) !important;
            padding: 10px 20px;
            border-radius: var(--border-radius);
            transition: background-color 0.3s ease;
        }

        header .cta-button:hover {
            background-color: var(--color-primary-dark);
        }

        .container {
            max-width: 500px;
            margin: 40px auto;
            padding: 30px 40px;
            background-color: var(--color-surface);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
        }
        
        .container h2 {
            text-align: center;
            color: var(--color-primary);
            margin-bottom: 25px;
        }
        
        form {
            display: flex;
            flex-direction: column;
        }

        form label {
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--color-text-light);
        }

        form input[type="text"],
        form input[type="email"],
        form input[type="password"] {
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: var(--border-radius);
            font-size: 16px;
            width: 100%;
        }

        form input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 2px rgba(0, 86, 179, 0.2);
        }

        form button {
            padding: 12px 20px;
            background-color: var(--color-accent);
            color: white;
            border: none;
            border-radius: var(--border-radius);
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        form button:hover {
            background-color: var(--color-accent-dark);
        }
    </style>
    </head>
<body>

    <header>
        <div class="logo">
            <a href="../index.php">Mueblería J&J</a>
        </div>
        <nav>
            <ul>
            <li><a href="{{ url('/') }}">Inicio</a></li>
            <li><a href="#">Productos</a></li>
            <li><a href="{{ url('/acerca') }}">Acerca de</a></li>
            <li><a href="{{ url('/registro') }}" class="cta-button">Registro</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="container">
            
            @if ($errors->any())
                <div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 5px;">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h2>Registro de Usuario</h2>
            
            <form action="{{ url('/registro') }}" method="POST">
                @csrf
                
                <label for="nombre">Nombre Completo:</label>
                <input type="text" id="nombre" name="nombre" required>

                <label for="email">Correo Electrónico:</label>
                <input type="email" id="email" name="email" required>

                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>

                <button type="submit">Registrarme</button>
            </form>
        </div>
    </main>

</body>
</html>