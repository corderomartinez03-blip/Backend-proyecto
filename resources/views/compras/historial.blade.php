<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Compras - Mueblería J&J</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary: #0056b3; --color-background: #f8f9fa; --color-surface: #ffffff;
            --color-text: #212529; --shadow: 0 4px 12px rgba(0, 0, 0, 0.08); --border-radius: 8px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--color-background); color: var(--color-text); line-height: 1.6; padding-top: 85px; }
        main.container { max-width: 1100px; margin: 0 auto; padding: 20px; }
        
        header { background-color: var(--color-surface); padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: var(--shadow); position: fixed; top: 0; left: 0; width: 100%; z-index: 1000; }
        header .logo a { color: var(--color-primary); font-size: 26px; font-weight: 700; text-decoration: none; }
        header nav ul { list-style: none; display: flex; align-items: center; gap: 25px; }
        header nav ul li a { color: var(--color-text); text-decoration: none; font-weight: 600; }
        
        h2 { text-align: center; color: var(--color-primary); margin-bottom: 25px; font-size: 32px; }
        
        table { width: 100%; border-collapse: collapse; background-color: var(--color-surface); box-shadow: var(--shadow); border-radius: var(--border-radius); overflow: hidden; }
        th, td { padding: 15px; border-bottom: 1px solid #dee2e6; text-align: left; vertical-align: middle; }
        thead th { background-color: var(--color-primary); color: white; font-size: 14px; text-transform: uppercase; }
        tbody tr:hover { background-color: #f1f3f5; }
        
        .badge-pago { background-color: #d4edda; color: #155724; padding: 4px 10px; border-radius: 20px; font-weight: 600; font-size: 14px; }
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
                @endauth
            </ul>
        </nav>
    </header>

    <main class="container">
        <h2>Historial de Transacciones (PayPal)</h2>

        <table>
            <thead>
                <tr>
                    <th>ID Compra</th>
                    <th>Cliente</th>
                    <th>Productos Solicitados</th>
                    <th>Total Pagado</th>
                    <th>Estado</th>
                    <th>ID Orden PayPal</th>
                </tr>
            </thead>
            <tbody>
                @if(count($compras) > 0)
                    @foreach($compras as $compra)
                        <tr>
                            <td><strong>#{{ $compra->id_compra }}</strong></td>
                            <td>{{ $compra->usuario->nombre_completo ?? 'Usuario Eliminado' }}</td>
                            <td>
                                <ul style="padding-left: 15px; font-size: 14px;">
                                    @foreach($compra->detalles as $detalle)
                                        <li>
                                            {{ $detalle->producto->nombre_producto ?? 'Mueble no disponible' }} 
                                            <strong>(x{{ $detalle->cantidad }})</strong>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td style="color: #28a745; font-weight: 600;">${{ number_format($compra->monto_total, 2) }} USD</td>
                            <td><span class="badge-pago">{{ $compra->estado }}</span></td>
                            <td style="font-family: monospace; font-size: 12px; color: #555;">{{ $compra->paypal_order_id }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 20px; color: #666;">No se han registrado transacciones aún.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </main>

</body>
</html>