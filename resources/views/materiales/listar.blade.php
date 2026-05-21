<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario de Materiales - Mueblería J&J</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary: #0056b3; --color-background: #f8f9fa; --color-surface: #ffffff;
            --color-text: #212529; --shadow: 0 4px 12px rgba(0, 0, 0, 0.08); --border-radius: 8px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--color-background); color: var(--color-text); line-height: 1.6; padding-top: 85px; }
        main.container { max-width: 900px; margin: 0 auto; padding: 20px; }
        
        header { background-color: var(--color-surface); padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: var(--shadow); position: fixed; top: 0; left: 0; width: 100%; z-index: 1000; }
        header .logo a { color: var(--color-primary); font-size: 26px; font-weight: 700; text-decoration: none; }
        header nav ul { list-style: none; display: flex; align-items: center; gap: 25px; }
        header nav ul li a { color: var(--color-text); text-decoration: none; font-weight: 600; }
        
        h2 { text-align: center; color: var(--color-primary); margin-bottom: 25px; font-size: 32px; }
        .btn-green { display: inline-block; background-color: #28a745; color: white; padding: 10px 20px; border-radius: var(--border-radius); text-decoration: none; font-weight: 600; margin-bottom: 20px; transition: background 0.3s; }
        .btn-green:hover { background-color: #218838; }
        
        table { width: 100%; border-collapse: collapse; background-color: var(--color-surface); box-shadow: var(--shadow); border-radius: var(--border-radius); overflow: hidden; }
        th, td { padding: 15px; border-bottom: 1px solid #dee2e6; text-align: left; }
        thead th { background-color: var(--color-primary); color: white; font-size: 14px; text-transform: uppercase; }
        tbody tr:hover { background-color: #f1f3f5; }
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
                @auth
                    <li><a href="{{ url('/usuarios') }}">Usuarios</a></li>
                    <li><span style="color: var(--color-primary); font-weight: 700;">Hola, {{ auth()->user()->nombre_completo }}</span></li>
                @endauth
            </ul>
        </nav>
    </header>

    <main class="container">
        <h2>Inventario de Materiales</h2>
        
        @if(session('mensaje'))
            <div style="background-color: #d4edda; color: #155724; padding: 12px; margin-bottom: 20px; border-radius: var(--border-radius); text-align: center; font-weight: 600;">
                ✅ {{ session('mensaje') }}
            </div>
        @endif

        <a href="{{ url('/materiales/agregar') }}" class="btn-green">Agregar Nuevo Material</a>

        <table>
            <thead>
                <tr>
                    <th style="width: 10%;">ID</th>
                    <th style="width: 25%;">Material</th>
                    <th style="width: 45%;">Descripción</th>
                    <th style="width: 20%; text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @if(count($materiales) > 0)
                    @foreach($materiales as $material)
                        <tr>
                            <td><strong>#{{ $material->id_material }}</strong></td>
                            <td><strong>{{ $material->nombre_material }}</strong></td>
                            <td style="color: #6c757d;">{{ $material->descripcion ?? 'Sin descripción disponible.' }}</td>
                            <td style="text-align: center; white-space: nowrap;">
                                <a href="{{ url('/materiales/' . $material->id_material . '/editar') }}" style="display: inline-block; background-color: #ffc107; color: #212529; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-weight: 600; font-size: 14px; margin-right: 5px;">Editar</a>
                                
                                <form action="{{ url('/materiales/' . $material->id_material) }}" method="POST" style="display: inline-block; margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background-color: #dc3545; color: white; padding: 6px 12px; border: none; border-radius: 4px; font-weight: 600; font-size: 14px; cursor: pointer;" onclick="return confirm('¿Estás seguro de eliminar este material?');">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="4" style="text-align: center; color: #666; padding: 20px;">No hay materiales registrados todavía.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </main>

</body>
</html>