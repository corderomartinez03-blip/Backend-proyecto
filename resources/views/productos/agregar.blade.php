<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Nuevo Producto - Mueblería J&J</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --color-primary: #0056b3; --color-primary-dark: #004494; --color-text: #212529; --color-text-light: #6c757d; --color-accent: #28a745; --color-accent-dark: #218838; --color-background: #f8f9fa; --color-surface: #ffffff; --shadow: 0 4px 12px rgba(0,0,0,0.08); --border-radius: 8px; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--color-background); color: var(--color-text); line-height: 1.6; padding-top: 85px; }
        header { background-color: var(--color-surface); padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: var(--shadow); position: fixed; top: 0; left: 0; width: 100%; z-index: 1000; }
        header .logo a { color: var(--color-primary); font-size: 26px; font-weight: 700; text-decoration: none; }
        header nav ul { list-style: none; display: flex; align-items: center; gap: 25px; }
        header nav ul li a { color: var(--color-text); text-decoration: none; font-weight: 600; }
        header .cta-button { background-color: var(--color-primary); color: var(--color-surface) !important; padding: 10px 20px; border-radius: var(--border-radius); transition: 0.3s; }
        .container { max-width: 700px; margin: 40px auto; padding: 30px 40px; background-color: var(--color-surface); border-radius: var(--border-radius); box-shadow: var(--shadow); }
        .container h2 { text-align: center; color: var(--color-primary); margin-bottom: 25px; }
        form { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .full { grid-column: 1 / span 2; }
        form label { font-weight: 600; color: var(--color-text-light); display: block; margin-bottom: 5px; }
        form input, form textarea, form select { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: var(--border-radius); font-size: 15px; font-family: 'Poppins', sans-serif; }
        form input:focus, form textarea:focus, form select:focus { outline: none; border-color: var(--color-primary); box-shadow: 0 0 0 2px rgba(0,86,179,0.2); }
        form button[type="submit"] { grid-column: 1 / span 2; padding: 12px 20px; background-color: var(--color-accent); color: white; border: none; border-radius: var(--border-radius); font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        form button[type="submit"]:hover { background-color: var(--color-accent-dark); }
        .error-box { background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
    </style>
</head>
<body>
    <header>
        <div class="logo"><a href="{{ url('/') }}">Mueblería J&J</a></div>
        <nav>
            <ul>
                <li><a href="{{ url('/') }}">Inicio</a></li>
                <li><a href="{{ url('/productos') }}">Productos</a></li>
                @auth
                    <li><a href="{{ url('/usuarios') }}">Usuarios</a></li>
                    <li><span style="color: var(--color-primary); font-weight: 700;">Hola, {{ auth()->user()->nombre_completo }}</span></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="margin:0;display:inline;">
                            @csrf
                            <button type="submit" class="cta-button" style="background-color:#dc3545;border:none;font-family:inherit;font-size:14px;padding:8px 15px;">Cerrar Sesión</button>
                        </form>
                    </li>
                @endauth
            </ul>
        </nav>
    </header>

    <main>
        <div class="container">
            <h2>Agregar Nuevo Producto</h2>

            @if ($errors->any())
                <div class="error-box">
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <form action="{{ url('/productos/agregar') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div>
                    <label for="nombre_producto">Nombre del Producto</label>
                    <input type="text" id="nombre_producto" name="nombre_producto" value="{{ old('nombre_producto') }}" required>
                </div>

                <div>
                    <label for="categoria">Categoría</label>
                    <select id="categoria" name="categoria">
                        <option value="">-- Sin categoría --</option>
                        <option value="Sillas" {{ old('categoria') == 'Sillas' ? 'selected' : '' }}>Sillas</option>
                        <option value="Mesas" {{ old('categoria') == 'Mesas' ? 'selected' : '' }}>Mesas</option>
                        <option value="Camas" {{ old('categoria') == 'Camas' ? 'selected' : '' }}>Camas</option>
                        <option value="Sofás" {{ old('categoria') == 'Sofás' ? 'selected' : '' }}>Sofás</option>
                        <option value="Closets" {{ old('categoria') == 'Closets' ? 'selected' : '' }}>Closets</option>
                        <option value="Escritorios" {{ old('categoria') == 'Escritorios' ? 'selected' : '' }}>Escritorios</option>
                        <option value="Madera" {{ old('categoria') == 'Madera' ? 'selected' : '' }}>Madera</option>
                        <option value="Otros" {{ old('categoria') == 'Otros' ? 'selected' : '' }}>Otros</option>
                    </select>
                </div>

                <div>
                    <label for="precio_unitario">Precio Unitario</label>
                    <input type="number" id="precio_unitario" name="precio_unitario" value="{{ old('precio_unitario') }}" step="0.01" required>
                </div>

                <div>
                    <label for="stock">Stock (Cantidad)</label>
                    <input type="number" id="stock" name="stock" value="{{ old('stock') }}" required>
                </div>

                <div>
                    <label for="dimensiones">Dimensiones (Ej: 180x90x85)</label>
                    <input type="text" id="dimensiones" name="dimensiones" value="{{ old('dimensiones') }}">
                </div>

                <div>
                    <label for="imagen">Imagen del Producto</label>
                    <input type="file" id="imagen" name="imagen" accept="image/*">
                </div>

                <div class="full">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="4">{{ old('descripcion') }}</textarea>
                </div>

                <button type="submit">Guardar Producto</button>
            </form>
        </div>
    </main>
</body>
</html>