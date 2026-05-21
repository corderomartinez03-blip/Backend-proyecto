<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Material - Mueblería J&J</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary: #0056b3; --color-primary-dark: #004494; --color-accent: #ffc107;
            --color-background: #f8f9fa; --color-surface: #ffffff; --color-text: #212529;
            --color-text-light: #6c757d; --shadow: 0 4px 12px rgba(0, 0, 0, 0.08); --border-radius: 8px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--color-background); color: var(--color-text); line-height: 1.6; padding-top: 85px; }
        
        header { background-color: var(--color-surface); padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: var(--shadow); position: fixed; top: 0; left: 0; width: 100%; z-index: 1000; }
        header .logo a { color: var(--color-primary); font-size: 26px; font-weight: 700; text-decoration: none; }
        header nav ul { list-style: none; display: flex; gap: 25px; }
        header nav ul li a { color: var(--color-text); text-decoration: none; font-weight: 600; }
        
        .container { max-width: 500px; margin: 40px auto; padding: 30px 40px; background-color: var(--color-surface); border-radius: var(--border-radius); box-shadow: var(--shadow); }
        .container h2 { text-align: center; color: var(--color-primary); margin-bottom: 25px; }
        
        form { display: flex; flex-direction: column; }
        form label { margin-bottom: 8px; font-weight: 600; color: var(--color-text-light); }
        form input[type="text"], form textarea { padding: 12px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: var(--border-radius); font-size: 16px; font-family: 'Poppins', sans-serif; }
        form button { padding: 12px 20px; background-color: var(--color-accent); color: #212529; border: none; border-radius: var(--border-radius); font-size: 16px; font-weight: 700; cursor: pointer; transition: background-color 0.3s ease; }
        form button:hover { background-color: #e0a800; }
    </style>
</head>
<body>

    <header>
        <div class="logo"><a href="{{ url('/') }}">Mueblería J&J</a></div>
        <nav>
            <ul>
                <li><a href="{{ url('/') }}">Inicio</a></li>
                <li><a href="{{ url('/productos') }}">Productos</a></li>
                <li><a href="{{ url('/acerca') }}">Acerca de</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="container">
            <h2>Editar Material #{{ $material->id_material }}</h2>
            <form action="{{ url('/materiales/' . $material->id_material) }}" method="POST">
                @csrf
                @method('PUT') <label for="nombre">Nombre del Material:</label>
                <input type="text" id="nombre" name="nombre" value="{{ $material->nombre_material }}" required>

                <label for="descripcion">Descripción:</label>
                <textarea id="descripcion" name="descripcion" rows="4">{{ $material->descripcion }}</textarea>
                
                <button type="submit">Actualizar Material</button>
                <a href="{{ url('/materiales') }}" style="display: block; text-align: center; margin-top: 15px; color: var(--color-text-light); text-decoration: none;">Cancelar</a>
            </form>
        </div>
    </main>

</body>
</html>