<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\Compra;
use App\Models\DetalleCompra;
use App\Models\Producto;

class CompraController extends Controller
{
    public function verCarrito()
    {
        $carrito = session('carrito', []);
        return view('compras.carrito', compact('carrito'));
    }

    public function agregarAlCarrito(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        $carrito = session('carrito', []);

        if(isset($carrito[$id])) {
            $carrito[$id]['cantidad']++;
        } else {
            $carrito[$id] = [
                'nombre' => $producto->nombre_producto,
                'precio' => $producto->precio_unitario,
                'cantidad' => 1,
                'imagen' => $producto->url_imagen
            ];
        }

        session(['carrito' => $carrito]);

        return redirect('/carrito')->with('mensaje', '¡' . $producto->nombre_producto . ' agregado al carrito!');
    }
    
    public function verificarPago(Request $request)
    {
        $orderID = $request->query('orderID');

        if (!$orderID) {
            return redirect('/')->withErrors(['Error crítico: No se recibió un ID de orden desde PayPal.']);
        }

        $clientID = 'AW68a6SYgavFN73XXLEEq2Tj-0--ZXA0J558lRGG9IbD1phtuMHmiyYHjKoYO8INCJw1E3U10xXPotpx';
        $clientSecret = 'EBTpfIXY4xzwClygUyc9nYmfnX0MnN-xxZ_iltsvtZzT1pu-QYm9FAHas0Br_gm2QQ-S1fv0MdyEZe_p';

        $responseToken = Http::withoutVerifying()->asForm()->withBasicAuth($clientID, $clientSecret)
            ->post('https://api-m.sandbox.paypal.com/v1/oauth2/token', [
                'grant_type' => 'client_credentials'
            ]);

        if ($responseToken->failed()) {
            return redirect('/')->withErrors(['Error de conexión con PayPal al obtener el token.']);
        }

        $accessToken = $responseToken->json('access_token');

        $responseOrder = Http::withoutVerifying()->withToken($accessToken)
            ->get("https://api-m.sandbox.paypal.com/v2/checkout/orders/{$orderID}");
            
        $order = $responseOrder->json();

        if ($responseOrder->successful() && isset($order['status']) && $order['status'] === 'COMPLETED') {

            try {
                DB::transaction(function () use ($order, $orderID) {
                    
                    $id_usuario_logueado = auth()->id(); 
                    $monto_total = $order['purchase_units'][0]['amount']['value'];

                    $compra = Compra::create([
                        'id_usuario' => $id_usuario_logueado,
                        'monto_total' => $monto_total,
                        'estado' => 'Pagado',
                        'paypal_order_id' => $orderID
                    ]);

                    $carrito = session('carrito', []);

                    foreach ($carrito as $id_producto => $item) {
                        DetalleCompra::create([
                            'id_compra' => $compra->id_compra,
                            'id_producto' => $id_producto,
                            'cantidad' => $item['cantidad'],
                            'precio_unitario_compra' => $item['precio']
                        ]);

                        Producto::where('id_producto', $id_producto)->decrement('stock', $item['cantidad']);
                    }
                });

                session()->forget('carrito');

                return redirect('/')->with('mensaje', "¡Gracias por tu compra! Tu pago ha sido procesado con éxito. (Ref: {$orderID})");

            } catch (\Exception $e) {
                return redirect('/')->withErrors(['Error al guardar la compra en la base de datos: ' . $e->getMessage()]);
            }
        }

        return redirect('/')->withErrors(['Lo sentimos, el pago no pudo ser verificado con PayPal.']);
    }

    public function historial()
    {
        $compras = Compra::with(['usuario', 'detalles.producto'])->orderBy('id_compra', 'desc')->get();

        return view('compras.historial', compact('compras'));
    }

    public function actualizarCarrito(Request $request, $id)
    {
        $carrito = session('carrito', []);
        $producto = Producto::find($id);

        if(isset($carrito[$id]) && $producto) {
            $nueva_cantidad = $request->cantidad;
            if($nueva_cantidad > $producto->stock) {
                $nueva_cantidad = $producto->stock;
            }
            if($nueva_cantidad < 1) {
                $nueva_cantidad = 1;
            }

            $carrito[$id]['cantidad'] = $nueva_cantidad;
            session(['carrito' => $carrito]);
        }
        
        return redirect('/carrito');
    }
    public function eliminarDelCarrito($id)
    {
        $carrito = session('carrito', []);
        if(isset($carrito[$id])) {
            unset($carrito[$id]);
            session(['carrito' => $carrito]);
        }
        return redirect('/carrito');
    }
}