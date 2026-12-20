@extends('layouts.app')

@section('sesion')
    <main class="carrito-pagina">
        <section class="carrito-contenedor">
            @if (session('cart_success'))
                <div class="carrito-alerta carrito-alerta-exito">
                    {{ session('cart_success') }}
                </div>
            @endif

            @if ($errors->has('cart'))
                <div class="carrito-alerta carrito-alerta-error">
                    {{ $errors->first('cart') }}
                </div>
            @endif

            <div class="carrito-panel">
                @forelse ($items as $item)
                    <article class="carrito-item">
                        <div class="carrito-item-imagen">
                            <img src="{{ $item->imagen }}" alt="{{ $item->titulo }}">
                        </div>

                        <div class="carrito-item-info">
                            <h2>{{ $item->titulo }}</h2>
                            <p>Precio de referencia: ${{ number_format((float) $item->precio_unitario, 2, '.', ',') }}</p>
                            <span>Cantidad: {{ $item->cantidad }} unidad{{ $item->cantidad === 1 ? '' : 'es' }}. Existencia por confirmar con el vendedor.</span>
                        </div>

                        <div class="carrito-item-controles">
                            <form action="{{ route('carrito.update', $item) }}" method="POST" class="carrito-cantidad">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="quantity" value="{{ max(0, $item->cantidad - 1) }}">
                                <button type="submit" aria-label="Disminuir cantidad">-</button>
                            </form>

                            <span class="carrito-cantidad-numero">{{ $item->cantidad }}</span>

                            <form action="{{ route('carrito.update', $item) }}" method="POST" class="carrito-cantidad">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="quantity" value="{{ $item->cantidad + 1 }}">
                                <button type="submit" aria-label="Aumentar cantidad" @if ($item->available_stock <= 0) disabled @endif>+</button>
                            </form>
                        </div>

                        <strong class="carrito-item-total">
                            ${{ number_format($item->subtotal_cents / 100, 2, '.', ',') }}
                        </strong>

                        <form action="{{ route('carrito.destroy', $item) }}" method="POST" class="carrito-eliminar">
                            @csrf
                            @method('DELETE')
                            <button type="submit" aria-label="Eliminar producto">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </article>
                @empty
                    <div class="carrito-vacio">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <h1>Tu carrito esta vacio</h1>
                        <p>Agrega impresoras, consumibles o productos de oficina para verlos aqui.</p>
                        <a href="{{ route('impresoras') }}">Ver productos</a>
                    </div>
                @endforelse

                @if ($items->count())
                    @php
                        $detallePedido = $items
                            ->values()
                            ->map(function ($item, $index) {
                                return ($index + 1) . '. *' . $item->titulo . "*\n" .
                                    '   Cantidad: ' . $item->cantidad;
                            })
                            ->implode("\n\n");

                        $mensajeWhatsApp = "Hola, quisiera cotizar los siguientes productos:\n\n" .
                            $detallePedido .
                            "\n\n¿Me podrían confirmar el precio vigente y si hay existencia de cada uno? Entiendo que ambos datos están sujetos a confirmación.";
                    @endphp

                    <div class="carrito-resumen">
                        <div class="carrito-total">
                            <span>Precios de referencia; el importe final se confirma con el vendedor.</span>
                            <strong>${{ number_format($totalCents / 100, 2, '.', ',') }}</strong>
                        </div>

                        <a href="https://wa.me/527581036078?text={{ rawurlencode($mensajeWhatsApp) }}"
                            target="_blank" rel="noopener" class="carrito-pedido">
                            Solicitar cotización por WhatsApp
                        </a>
                    </div>
                @endif
            </div>
        </section>
    </main>
@endsection
