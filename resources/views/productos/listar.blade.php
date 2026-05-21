<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario de Productos - Mueblería J&J</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --blue-primary: #1a6fc4; --blue-dark: #155aa0; --blue-header: #1e7bd4;
            --green: #28a745; --green-hover: #218838;
            --yellow: #ffc107; --yellow-hover: #e0a800;
            --red: #dc3545; --red-hover: #c82333;
            --gray-bg: #f4f6f9; --white: #ffffff;
            --text-dark: #2c3e50; --text-muted: #6c757d;
            --border: #dee2e6; --shadow: 0 2px 12px rgba(0,0,0,0.08); --radius: 8px;
        }
        body { font-family: 'Poppins', sans-serif; background-color: var(--gray-bg); color: var(--text-dark); min-height: 100vh; }

        nav { background: var(--white); box-shadow: 0 2px 8px rgba(0,0,0,0.08); position: sticky; top: 0; z-index: 100; padding: 0 2rem; display: flex; align-items: center; justify-content: space-between; height: 64px; }
        .nav-brand { font-size: 1.4rem; font-weight: 700; color: var(--blue-primary); text-decoration: none; }
        .nav-links { display: flex; align-items: center; gap: 2rem; }
        .nav-links a { text-decoration: none; font-size: 0.9rem; font-weight: 500; color: var(--text-dark); transition: color .2s; }
        .nav-links a:hover { color: var(--blue-primary); }
        .nav-greeting { font-size: 0.9rem; font-weight: 600; color: var(--blue-primary); }

        main { max-width: 1200px; margin: 2.5rem auto; padding: 0 1.5rem; }
        h1 { text-align: center; font-size: 2rem; font-weight: 700; color: var(--blue-primary); margin-bottom: 2rem; }

        /* TOOLBAR */
        .toolbar { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.2rem; }
        .btn-add { display: inline-flex; align-items: center; gap: 6px; background: var(--green); color: var(--white); font-family: inherit; font-size: 0.9rem; font-weight: 600; padding: 10px 20px; border: none; border-radius: var(--radius); cursor: pointer; text-decoration: none; transition: background .2s; }
        .btn-add:hover { background: var(--green-hover); }
        .search-form { display: flex; gap: 8px; align-items: center; margin-left: auto; }
        .search-form input[type="text"] { font-family: inherit; font-size: 0.88rem; padding: 9px 14px; border: 1px solid var(--border); border-radius: var(--radius); outline: none; width: 220px; transition: border-color .2s; }
        .search-form input[type="text"]:focus { border-color: var(--blue-primary); }
        .btn-search { font-family: inherit; font-size: 0.88rem; font-weight: 600; padding: 9px 16px; background: var(--blue-primary); color: var(--white); border: none; border-radius: var(--radius); cursor: pointer; transition: background .2s; }
        .btn-search:hover { background: var(--blue-dark); }
        .btn-clear { font-family: inherit; font-size: 0.88rem; font-weight: 500; padding: 9px 14px; background: var(--text-muted); color: var(--white); border: none; border-radius: var(--radius); cursor: pointer; text-decoration: none; transition: background .2s; }
        .btn-clear:hover { background: #5a6268; }

        /* FILTROS DE CATEGORÍA */
        .categorias { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 1.5rem; }
        .cat-btn { font-family: inherit; font-size: 0.82rem; font-weight: 600; padding: 6px 16px; border: 2px solid var(--blue-primary); border-radius: 20px; background: transparent; color: var(--blue-primary); cursor: pointer; text-decoration: none; transition: all .2s; }
        .cat-btn:hover { background: var(--blue-primary); color: var(--white); }
        .cat-btn.active { background: var(--blue-primary); color: var(--white); }

        /* TABLE */
        .table-wrapper { background: var(--white); border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        thead tr { background: var(--blue-header); }
        thead th { color: var(--white); font-size: 0.82rem; font-weight: 600; text-transform: uppercase; letter-spacing: .6px; padding: 14px 16px; text-align: left; }
        tbody tr { border-bottom: 1px solid var(--border); transition: background .15s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #f0f7ff; }
        td { padding: 12px 16px; font-size: 0.88rem; vertical-align: middle; overflow: hidden; }

        .product-img { width: 54px; height: 54px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border); }
        .product-img-placeholder { width: 54px; height: 54px; border-radius: 6px; background: #e9ecef; display: flex; align-items: center; justify-content: center; }
        .product-img-placeholder svg { width: 24px; height: 24px; opacity: .35; }
        .product-info { display: flex; flex-direction: column; gap: 2px; }
        .product-name { font-weight: 600; font-size: 0.9rem; }
        .product-desc { font-size: 0.78rem; color: var(--text-muted); }

        .price { font-weight: 600; }
        .badge-stock { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 0.78rem; font-weight: 600; background: #d4edda; color: #155724; }
        .badge-stock.low  { background: #fff3cd; color: #856404; }
        .badge-stock.zero { background: #f8d7da; color: #721c24; }
        .badge-cat { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; background: #e3f0ff; color: #1a6fc4; }

        .actions { display: flex; gap: 6px; flex-wrap: wrap; }
        .btn { display: inline-flex; align-items: center; gap: 4px; padding: 6px 12px; border: none; border-radius: 6px; font-family: inherit; font-size: 0.8rem; font-weight: 600; cursor: pointer; transition: background .18s; text-decoration: none; }
        .btn-cart  { background: var(--green); color: #fff; }
        .btn-cart:hover { background: var(--green-hover); }
        .btn-edit  { background: var(--yellow); color: #212529; }
        .btn-edit:hover { background: var(--yellow-hover); }
        .btn-del   { background: var(--red); color: #fff; }
        .btn-del:hover { background: var(--red-hover); }
        .btn-disabled { background: #ced4da; color: #6c757d; cursor: not-allowed; }

        .empty { text-align: center; padding: 3rem; color: var(--text-muted); font-size: .9rem; }
        .alert { padding: 12px 18px; border-radius: var(--radius); background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; margin-bottom: 1.5rem; font-size: .88rem; }
    </style>
</head>
<body>

<nav>
    <a href="{{ url('/') }}" class="nav-brand">Mueblería J&amp;J</a>
    <div class="nav-links">
        <a href="{{ url('/') }}">Inicio</a>
        <a href="{{ url('/productos') }}">Productos</a>
        @auth
            @if(auth()->user()->rol === 'Administrador' || auth()->user()->rol === 'admin')
                <a href="{{ url('/usuarios') }}">Usuarios</a>
            @endif
            <span class="nav-greeting">Hola, {{ auth()->user()->nombre_completo }}</span>
        @endauth
    </div>
</nav>

<main>

    @if(session('mensaje'))
        <div class="alert">{{ session('mensaje') }}</div>
    @endif

    <h1>Inventario de Productos</h1>

    <div class="toolbar">
        @auth
            @if(auth()->user()->rol === 'Administrador' || auth()->user()->rol === 'admin')
                <a href="{{ url('/productos/agregar') }}" class="btn-add">＋ Agregar Nuevo Producto</a>
            @endif
        @endauth

        <form action="{{ url('/productos') }}" method="GET" class="search-form">
            @if(request('categoria'))
                <input type="hidden" name="categoria" value="{{ request('categoria') }}">
            @endif
            <input type="text" name="buscar" value="{{ $busqueda_actual ?? '' }}" placeholder="Buscar producto…">
            <button type="submit" class="btn-search">Buscar</button>
            <a href="{{ url('/productos') }}" class="btn-clear">Limpiar</a>
        </form>
    </div>

    @if(isset($categorias) && count($categorias) > 0)
        <div class="categorias">
            <a href="{{ url('/productos') }}"
               class="cat-btn {{ !$categoria_actual ? 'active' : '' }}">
                Todos
            </a>
            @foreach($categorias as $cat)
                <a href="{{ url('/productos') }}?categoria={{ urlencode($cat) }}{{ $busqueda_actual ? '&buscar='.urlencode($busqueda_actual) : '' }}"
                   class="cat-btn {{ $categoria_actual == $cat ? 'active' : '' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    @endif

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width:55px">ID</th>
                    <th style="width:80px">Imagen</th>
                    <th>Producto</th>
                    <th style="width:110px">Precio</th>
                    <th style="width:90px">Stock</th>
                    <th style="width:120px">Categoría</th>
                    <th style="width:230px">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($productos) && count($productos) > 0)
                    @foreach($productos as $producto)
                    <tr>
                        <td>{{ $producto->id_producto }}</td>

                        <td>
                            @if($producto->url_imagen)
                                <img src="{{ asset($producto->url_imagen) }}" alt="{{ $producto->nombre_producto }}" class="product-img">
                            @else
                                <div class="product-img-placeholder">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <path d="M21 15l-5-5L5 21"/>
                                    </svg>
                                </div>
                            @endif
                        </td>

                        <td>
                            <div class="product-info">
                                <span class="product-name">{{ $producto->nombre_producto }}</span>
                                @if($producto->descripcion)
                                    <span class="product-desc">{{ Str::limit($producto->descripcion, 50) }}</span>
                                @endif
                            </div>
                        </td>

                        <td><span class="price">${{ number_format($producto->precio_unitario, 2) }}</span></td>

                        <td>
                            @php $stockClass = $producto->stock <= 0 ? 'zero' : ($producto->stock <= 10 ? 'low' : ''); @endphp
                            <span class="badge-stock {{ $stockClass }}">{{ $producto->stock }} u.</span>
                        </td>

                        <td>
                            @if($producto->categoria)
                                <span class="badge-cat">{{ $producto->categoria }}</span>
                            @else
                                <span style="color:var(--text-muted);font-size:.8rem">—</span>
                            @endif
                        </td>

                        <td class="actions">
                            
                            @if($producto->stock > 0)
                                <form action="{{ url('/carrito/agregar/' . $producto->id_producto) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-cart">🛒 Añadir</button>
                                </form>
                            @else
                                <button disabled class="btn btn-disabled">Agotado</button>
                            @endif

                            @auth
                                @if(auth()->user()->rol === 'Administrador' || auth()->user()->rol === 'admin')
                                    <a href="{{ url('/productos/' . $producto->id_producto . '/editar') }}" class="btn btn-edit">Editar</a>
                                    
                                    <form action="{{ url('/productos/' . $producto->id_producto) }}" method="POST" style="display:inline;">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-del" onclick="return confirm('¿Seguro que deseas eliminar este producto?');">Eliminar</button>
                                    </form>
                                @endif
                            @endauth

                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr><td colspan="7" class="empty">No se encontraron productos con esos filtros.</td></tr>
                @endif
            </tbody>
        </table>
    </div>

</main>
</body>
</html>