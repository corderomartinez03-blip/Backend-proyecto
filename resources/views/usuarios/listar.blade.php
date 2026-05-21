<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración de Usuarios - Mueblería J&J</title>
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
            --color-edit: #ffc107;
            --color-edit-dark: #e0a800;
            --color-delete: #dc3545;
            --color-delete-dark: #c82333;
            --color-background: #f8f9fa;
            --color-surface: #ffffff;
            --color-text: #212529;
            --color-text-light: #6c757d;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --border-radius: 8px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--color-background);
            color: var(--color-text);
            line-height: 1.6;
            padding-top: 85px; 
        }
        main.container { max-width: 1200px; margin: 0 auto; padding: 20px; }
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
        header .logo a { color: var(--color-primary); font-size: 26px; font-weight: 700; text-decoration: none; }
        header nav ul { list-style: none; display: flex; align-items: center; gap: 25px; }
        header nav ul li a { color: var(--color-text); text-decoration: none; font-weight: 600; }
        header .cta-button { background-color: var(--color-primary); color: var(--color-surface) !important; padding: 10px 20px; border-radius: var(--border-radius); }
        h2 { text-align: center; color: var(--color-primary); margin-bottom: 25px; font-size: 32px; }
        .page-actions { margin-bottom: 20px; }
        .button { display: inline-block; padding: 10px 20px; text-decoration: none; font-weight: 600; border-radius: var(--border-radius); transition: all 0.3s ease; color: white; background-color: var(--color-accent); border: none; cursor: pointer; text-align: center; }
        .button:hover { transform: translateY(-2px); }
        .button.edit { background-color: var(--color-edit); }
        .button.edit:hover { background-color: var(--color-edit-dark); }
        .button.delete { background-color: var(--color-delete); }
        .button.delete:hover { background-color: var(--color-delete-dark); }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: var(--color-surface);
            box-shadow: var(--shadow);
            border-radius: var(--border-radius);
            overflow: hidden;
        }
        th, td { padding: 15px; border-bottom: 1px solid #dee2e6; text-align: left; vertical-align: middle; }
        thead th { background-color: var(--color-primary); color: white; font-size: 14px; text-transform: uppercase; }
        tbody tr:nth-of-type(even) { background-color: #f8f9fa; }
        tbody tr:hover { background-color: #e9ecef; }
        td.actions { display: flex; gap: 10px; }
        td.actions .button { padding: 8px 12px; font-size: 14px; }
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
                    <li><span style="color: #0056b3; font-weight: 700;">Hola, {{ auth()->user()->nombre_completo }}</span></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="display:inline; margin: 0;">
                            @csrf
                            <button type="submit" style="background-color: #dc3545; color: white; padding: 10px 20px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer;">Cerrar Sesión</button>
                        </form>
                    </li>
                @endauth
                
                @guest
                    <li><a href="{{ url('/registro') }}" class="cta-button">Registro</a></li>
                @endguest
            </ul>
        </nav>
    </header>

    <main class="container">
        <h2>Panel de Administración de Usuarios</h2>
        <div class="page-actions">
            <a href="{{ url('/registro') }}" class="button">Agregar Nuevo Usuario</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre Completo</th>
                    <th>Correo Electrónico</th>
                    <th>Rol</th>
                    <th>Fecha de Registro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @if(count($usuarios) > 0)
                    @foreach($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario->id_usuario }}</td>
                            <td>{{ $usuario->nombre_completo }}</td>
                            <td>{{ $usuario->correo_electronico }}</td>
                            <td>{{ ucfirst($usuario->rol) }}</td>
                            <td>{{ date("d/m/Y H:i", strtotime($usuario->fecha_registro)) }}</td>
                            <td class="actions">
                                <a href="{{ url('/usuarios/' . $usuario->id_usuario . '/editar') }}" class="button edit">Editar</a>
                                <form action="{{ url('/usuarios/' . $usuario->id_usuario) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE') <button type="submit" class="button delete" onclick="return confirm('¿Estás seguro de que quieres eliminar a este usuario?');">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr><td colspan="6" style="text-align: center; padding: 20px;">No hay usuarios registrados.</td></tr>
                @endif
                </tbody>
        </table>
    </main>

</body>
</html>