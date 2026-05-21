<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras - Mueblería J&J</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <script src="https://www.paypal.com/sdk/js?client-id=AW68a6SYgavFN73XXLEEq2Tj-0--ZXA0J558lRGG9IbD1phtuMHmiyYHjKoYO8INCJw1E3U10xXPotpx&currency=USD"></script>

    <style>
        :root {
            --color-primary: #0056b3; --color-primary-dark: #004494; --color-secondary: #6c757d;
            --color-background: #f8f9fa; --color-surface: #ffffff; --color-text: #212529;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.08); --border-radius: 8px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--color-background); color: var(--color-text); line-height: 1.6; padding-top: 85px; }
        main.container { max-width: 1000px; margin: 0 auto; padding: 20px; }
        
        header { background-color: var(--color-surface); padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: var(--shadow); position: fixed; top: 0; left: 0; width: 100%; z-index: 1000; }
        header .logo a { color: var(--color-primary); font-size: 26px; font-weight: 700; text-decoration: none; }
        header nav ul { list-style: none; display: flex; align-items: center; gap: 25px; }
        header nav ul li a { color: var(--color-text); text-decoration: none; font-weight: 600; }
        
        h2 { text-align: center; color: var(--color-primary); margin-bottom: 25px; font-size: 32px; }
        
        table { width: 100%; border-collapse: collapse; background-color: var(--color-surface); box-shadow: var(--shadow); border-radius: var(--border-radius); overflow: hidden; margin-bottom: 30px; }
        th, td { padding: 15px; border-bottom: 1px solid #dee2e6; text-align: left; vertical-align: middle; }
        thead th { background-color: var(--color-primary); color: white; font-size: 14px; text-transform: uppercase; }
        
        .checkout-container { background-color: var(--color-surface); padding: 25px; border-radius: var(--border-radius); box-shadow: var(--shadow); max-width: 450px; margin: 0 flex; margin-left: auto; text-align: right; }
        .total-box { font-size: 22px; font-weight: 700; color: var(--color-text); margin-bottom: 20px; }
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
        <h2>Tu Carrito de Compras</h2>

        @if(count($carrito) > 0)
            <table>
                <thead>
                    <tr>
                        <th>Imagen</th>
                        <th>Mueble</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($carrito as $id => $item)
                        @php 
                            $subtotal = $item['precio'] * $item['cantidad']; 
                            $total += $subtotal;
                        @endphp
                        <tr>
                            <td>
                                @if($item['imagen'])
                                    <img src="{{ asset($item['imagen']) }}" alt="Foto" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                @else
                                    <span style="color: #aaa; font-size: 12px;">Sin foto</span>
                                @endif
                            </td>
                            <td><strong>{{ $item['nombre'] }}</strong></td>
                            <td>${{ number_format($item['precio'], 2) }}</td>
                            
                            <td style="display: flex; gap: 10px; align-items: center;">
                                @php
                                    $productoReal = \App\Models\Producto::find($id);
                                    $stockMaximo = $productoReal ? $productoReal->stock : 1;
                                @endphp

                                <form action="{{ url('/carrito/actualizar/' . $id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" min="1" max="{{ $stockMaximo }}" 
                                           onchange="this.form.submit()" 
                                           style="width: 70px; padding: 5px; border-radius: 4px; border: 1px solid #ccc; text-align: center; font-family: 'Poppins', sans-serif;">
                                </form>

                                <form action="{{ url('/carrito/eliminar/' . $id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    <button type="submit" style="background: none; border: none; color: #dc3545; cursor: pointer; font-size: 18px;" title="Quitar del carrito">
                                        🗑️
                                    </button>
                                </form>
                            </td>
                            <td><strong>${{ number_format($subtotal, 2) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="checkout-container">
                <div class="total-box">
                    Total a pagar: <span style="color: #28a745;">${{ number_format($total, 2) }} USD</span>
                </div>
                
                <div id="paypal-button-container"></div>
            </div>

            <script>
                paypal.Buttons({
                    createOrder: function(data, actions) {
                        return actions.order.create({
                            purchase_units: [{
                                amount: {
                                    value: '{{ $total }}' 
                                }
                            }]
                        });
                    },
                    onApprove: function(data, actions) {
                        return actions.order.capture().then(function(detalles) {
                            window.location.href = "{{ url('/compras/verificar-pago') }}?orderID=" + data.orderID;
                        });
                    }
                }).render('#paypal-button-container');
            </script>

        @else
            <div style="text-align: center; padding: 40px; background: white; border-radius: var(--border-radius); box-shadow: var(--shadow);">
                <p style="font-size: 18px; color: #666; margin-bottom: 20px;">Tu carrito está vacío actualmente.</p>
                <a href="{{ url('/productos') }}" style="display: inline-block; padding: 10px 20px; background: var(--color-primary); color: white; text-decoration: none; border-radius: var(--border-radius); font-weight: 600;">Ver Catálogo de Productos</a>
            </div>
        @endif
    </main>

</body>
</html>